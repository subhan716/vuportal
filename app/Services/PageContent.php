<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * The text and photos of one public page, as listed in config/pages.php. Only values an
 * admin has changed are stored, so a cleared field goes back to its original.
 */
class PageContent
{
    public const GROUP = 'pages';

    /** @var array<string, array{label: string, type: string, default: string, max?: int, hint?: string, photo?: string}> */
    private array $fields;

    /** @var Collection<string, string> */
    private Collection $saved;

    public function __construct(public readonly string $page)
    {
        $this->fields = array_merge(...array_values(array_column(config("pages.{$page}.sections"), 'fields')));
        $this->saved = SiteSetting::where('group', self::GROUP)
            ->where('key', 'like', "{$page}.%")
            ->pluck('value', 'key');

        foreach (PagePreview::values($page) as $key => $value) {
            $this->isOriginal($key, $value) ? $this->saved->forget("{$page}.{$key}") : $this->saved->put("{$page}.{$key}", $value);
        }
    }

    /**
     * Text as it is stored.
     */
    public static function clean(?string $value): string
    {
        return trim(str_replace("\r\n", "\n", (string) $value));
    }

    /**
     * @return array<string, array{label: string, type: string, default: string, max?: int, hint?: string, photo?: string}>
     */
    public function fields(): array
    {
        return $this->fields;
    }

    /**
     * @param  array<string, string|int>  $replace  Values for placeholders such as :count
     */
    public function text(string $key, array $replace = []): string
    {
        return strtr($this->saved->get("{$this->page}.{$key}", $this->fields[$key]['default']), $replace);
    }

    /**
     * Text for a search result, cut at a whole word to the length Google shows.
     *
     * @param  array<string, string>  $replace
     */
    public function summary(string $key, array $replace = []): string
    {
        return Str::limit(Str::squish($this->text($key, $replace)), 157, preserveWords: true);
    }

    /**
     * Text that counts something, kept as one field for a single thing and one for several.
     */
    public function count(string $key, int $count): string
    {
        return $this->text($key.($count === 1 ? '_one' : '_many'), [':count' => $count]);
    }

    public function isChanged(string $key): bool
    {
        return $this->saved->has("{$this->page}.{$key}");
    }

    /**
     * CSS position of a cropped photo.
     */
    public function position(string $key): string
    {
        return 'object-position: '.(int) $this->text($key).'% 50%';
    }

    /**
     * @return list<string>
     */
    public function lines(string $key): array
    {
        return TextLines::items($this->text($key));
    }

    /**
     * Text with an empty line between paragraphs.
     *
     * @return list<string>
     */
    public function paragraphs(string $key): array
    {
        return array_values(array_filter(array_map(trim(...), preg_split('/\R\h*\R/u', $this->text($key)))));
    }

    /**
     * Text with simple marks for headings, numbered lists, quotes and bold words. Any HTML in it is shown as typed.
     */
    public function formatted(string $key): HtmlString
    {
        return Str::of($this->text($key))->markdown(['html_input' => 'escape', 'allow_unsafe_links' => false])->toHtmlString();
    }

    /**
     * Lines written as "name | detail", such as links.
     *
     * @return array<string, string>
     */
    public function pairs(string $key): array
    {
        return TextLines::pairs($this->text($key));
    }

    /**
     * Save a value, or forget it when it is blank or the same as the original.
     */
    public function save(string $key, ?string $value): void
    {
        $value = self::clean($value);
        $settingKey = "{$this->page}.{$key}";
        SearchIndex::forget();

        if ($this->isOriginal($key, $value)) {
            SiteSetting::where('key', $settingKey)->delete();
            $this->saved->forget($settingKey);

            return;
        }

        SiteSetting::updateOrCreate(['key' => $settingKey], [
            'label' => $this->fields[$key]['label'],
            'group' => self::GROUP,
            'type' => $this->fields[$key]['type'],
            'value' => $value,
        ]);
        $this->saved->put($settingKey, $value);
    }

    private function isOriginal(string $key, string $value): bool
    {
        return $value === '' || $value === $this->fields[$key]['default'];
    }
}
