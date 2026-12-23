<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use App\Services\PageContent;
use App\Services\PhotoStorage;
use App\Services\VideoLink;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * One section of a page. Without a section, phones show the list of sections and wider screens the first one.
     */
    public function edit(string $page, ?string $section = null): View
    {
        $this->authorizePage($page);
        $sections = config("pages.{$page}.sections");
        $current = $section ?? array_key_first($sections ?? []);
        abort_unless(isset($sections[$current]), 404);

        return view('admin.pages.edit', [
            'page' => $page,
            'sectionKey' => $current,
            'section' => $sections[$current],
            'isOverview' => $section === null,
            'content' => new PageContent($page),
        ]);
    }

    /**
     * Save one section of a page. The others are left as they are.
     */
    public function update(Request $request, string $page, string $section): RedirectResponse
    {
        abort_unless(config()->has("pages.{$page}.sections.{$section}"), 404);

        $this->authorizePage($page);

        $content = new PageContent($page);
        ['title' => $title, 'fields' => $fields] = config("pages.{$page}.sections.{$section}");
        $files = array_filter($fields, fn (array $field): bool => in_array($field['type'], ['photo', 'pdf'], true));

        foreach (array_keys(array_filter($fields, fn (array $field): bool => $field['type'] === 'map')) as $key) {
            $request->merge([$key => $this->mapAddress($request->input($key))]);
        }

        $request->validate(
            array_map($this->rules(...), $fields),
            [
                ...collect($files)->mapWithKeys(fn (array $field, string $key): array => ["{$key}.*" => sprintf($field['type'] === 'pdf' ? 'Choose a PDF up to %d MB.' : 'Choose a JPG, PNG or WebP photo up to %d MB.', $field['mb'] ?? 5)])->all(),
                'url' => 'Enter a full web address that starts with https://.',
                'email' => 'Enter a full email address, such as info@example.com.',
            ],
            array_map(fn (array $field): string => mb_strtolower($field['label']), $fields),
        );

        foreach ($fields as $key => $field) {
            if (isset($files[$key])) {
                $this->saveFile($request, $content, $key);
            } elseif ($request->has($key)) {
                $content->save($key, $request->input($key));
            }
        }

        $pageTitle = config("pages.{$page}.title");
        ActivityLogger::log('updated_page', null, "Updated {$pageTitle}: {$title}");

        return redirect()->route('admin.pages.edit', [$page, $section])->with('section_saved', true);
    }

    /**
     * Some pages, such as Site settings, are only open to one role.
     */
    private function authorizePage(string $page): void
    {
        $role = config("pages.{$page}.role");

        abort_unless($role === null || request()->user()->hasRole($role), 403);
    }

    /**
     * Google Maps gives a whole iframe to copy, of which only the address is needed.
     */
    private function mapAddress(mixed $value): mixed
    {
        return is_string($value) && preg_match('/<iframe[^>]*\ssrc="([^"]+)"/i', $value, $match) ? html_entity_decode($match[1]) : $value;
    }

    private function saveFile(Request $request, PageContent $content, string $key): void
    {
        $previous = $content->text($key);

        if ($request->hasFile($key)) {
            $content->save($key, PhotoStorage::store($request->file($key), 'pages'));
        } elseif ($request->boolean("{$key}_original")) {
            $content->save($key, null);
        } else {
            return;
        }

        PhotoStorage::delete($previous);
    }

    /**
     * @param  array{type: string, max?: int, mb?: int}  $field
     * @return list<mixed>
     */
    private function rules(array $field): array
    {
        return match ($field['type']) {
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.($field['mb'] ?? 5) * 1024],
            'pdf' => ['nullable', 'file', 'mimes:pdf', 'extensions:pdf', 'max:'.($field['mb'] ?? 5) * 1024],
            'position' => ['nullable', 'integer', 'between:0,100'],
            'links' => ['nullable', 'string', 'max:5000', $this->eachLineIsALink(...)],
            'list', 'pairs' => ['nullable', 'string', 'max:5000'],
            'url' => ['nullable', 'url:http,https', 'max:255'],
            'email' => ['nullable', 'email', 'max:150'],
            'number' => ['nullable', 'integer', 'between:0,100000'],
            'phone' => ['nullable', 'string', 'max:40', $this->isPhone(...)],
            'video' => ['nullable', 'string', 'max:255', $this->isVideo(...)],
            'map' => ['nullable', 'string', 'max:2000', $this->isMap(...)],
            default => ['nullable', 'string', 'max:'.($field['max'] ?? 200)],
        };
    }

    private function isPhone(string $attribute, mixed $value, Closure $fail): void
    {
        if (! preg_match('/^\+?\d[\d\s()-]{6,}$/', trim((string) $value))) {
            $fail('Use only digits, spaces and dashes, such as +92 52 4598908.');
        }
    }

    private function isVideo(string $attribute, mixed $value, Closure $fail): void
    {
        if (VideoLink::parse(trim((string) $value)) === null) {
            $fail('Paste the address of one video, such as https://vimeo.com/121854587 or https://www.youtube.com/watch?v=...');
        }
    }

    private function isMap(string $attribute, mixed $value, Closure $fail): void
    {
        if (! preg_match('~^https://www\.google\.com/maps/embed\?[^\s"<>]+$~', trim((string) $value))) {
            $fail('Paste the code from Google Maps: Share, then Embed a map, then Copy HTML. An ordinary map link does not work here.');
        }
    }

    private function eachLineIsALink(string $attribute, mixed $value, Closure $fail): void
    {
        foreach (preg_split('/\R/u', (string) $value) as $line) {
            if (trim($line) !== '' && ! preg_match('~^[^|]*[^|\s][^|]*\|\s*(https?://[^\s|]+|/(?!/)[^\s|]*)\s*$~iu', $line)) {
                $fail('Write each link as name | address, with an address that starts with https://. Check this line: '.trim($line));

                return;
            }
        }
    }
}
