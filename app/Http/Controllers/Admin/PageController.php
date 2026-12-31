<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use App\Services\AdminMenu;
use App\Services\PageContent;
use App\Services\PagePreview;
use App\Services\PhotoStorage;
use App\Services\VideoLink;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;

class PageController extends Controller
{
    /**
     * One section of a page. An editor's name without a section opens it: phones show the list of its sections
     * and wider screens the first one.
     */
    public function edit(Request $request, string $page, ?string $section = null): View
    {
        $isOverview = $section === null;

        if ($isOverview && isset(AdminMenu::EDITORS[$page])) {
            ['page' => $page, 'section' => $section] = Arr::first(AdminMenu::sections($page, $request->user()));
        }

        $section ??= array_key_first(config("pages.{$page}.sections") ?? []);
        $editor = AdminMenu::editorOf($page, (string) $section);
        abort_if($editor === null, 404);
        $this->authorizePage($page);

        return view('admin.pages.edit', [
            'page' => $page,
            'sectionKey' => $section,
            'section' => config("pages.{$page}.sections.{$section}"),
            'editor' => $editor,
            'editorTitle' => AdminMenu::EDITORS[$editor]['title'],
            'isOverview' => $isOverview,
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

        $editorTitle = AdminMenu::EDITORS[AdminMenu::editorOf($page, $section)]['title'];
        ActivityLogger::log('updated_page', null, "Updated {$editorTitle}: {$title}");

        return redirect()->route('admin.pages.edit', [$page, $section])->with('section_saved', true);
    }

    /**
     * Keep what is typed for the preview, without saving it. Boxes that are not filled in correctly yet are
     * left out and named in the answer.
     */
    public function preview(Request $request, string $page, string $section): JsonResponse
    {
        abort_unless(config()->has("pages.{$page}.sections.{$section}"), 404);

        $this->authorizePage($page);

        $values = [];
        $ignored = [];

        foreach (config("pages.{$page}.sections.{$section}.fields") as $key => $field) {
            if (in_array($field['type'], ['photo', 'pdf'], true)) {
                // The browser shows a new photo by itself, because it has not been uploaded.
                if ($request->boolean("{$key}_original")) {
                    $values[$key] = '';
                }

                continue;
            }

            $value = $field['type'] === 'map' ? $this->mapAddress($request->input($key)) : $request->input($key);

            if (! $request->has($key)) {
                continue;
            }
            if (Validator::make([$key => $value], [$key => $this->rules($field)])->fails()) {
                $ignored[] = $field['label'];
            } else {
                $values[$key] = PageContent::clean($value);
            }
        }

        PagePreview::keep($request->user(), $page, $section, $values);

        return response()->json(['ignored' => $ignored]);
    }

    private function authorizePage(string $page): void
    {
        abort_unless(AdminMenu::isOpenTo($page, request()->user()), 403);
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
            'phones' => ['nullable', 'string', 'max:200', $this->arePhones(...)],
            'phone' => ['nullable', 'string', 'max:40', $this->isPhone(...)],
            'video' => ['nullable', 'string', 'max:255', $this->isVideo(...)],
            'map' => ['nullable', 'string', 'max:2000', $this->isMap(...)],
            default => ['nullable', 'string', 'max:'.($field['max'] ?? 200)],
        };
    }

    private function isPhone(string $attribute, mixed $value, Closure $fail): void
    {
        if (! preg_match('/^\+?\d[\d\s()-]{6,}$/', trim((string) $value))) {
            $fail('Use only digits, spaces and dashes, such as 052 4598908.');
        }
    }

    private function arePhones(string $attribute, mixed $value, Closure $fail): void
    {
        foreach (preg_split('/\R/u', trim((string) $value)) as $line) {
            if (trim($line) !== '' && ! preg_match('/^\+?\d[\d\s()-]{6,}$/', trim($line))) {
                $fail('Write one number per line, using only digits, spaces and dashes, such as 052 4598908. Check this line: '.trim($line));

                return;
            }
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
