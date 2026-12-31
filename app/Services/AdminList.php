<?php

namespace App\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * The search, filters and page of one admin list. The list is remembered, so saving or
 * deleting an item returns to the same place.
 */
class AdminList
{
    /** Fills every row of two, three or four photo cards. */
    public const int PER_PAGE = 12;

    public const array STATUS = ['label' => 'Status', 'all' => 'Shown and hidden', 'options' => ['shown' => 'Shown', 'hidden' => 'Hidden']];

    public readonly string $search;

    /** @var array<string, string> Chosen filters, without the ones left on "all" */
    public readonly array $chosen;

    /**
     * @param  string  $name  Route name of the list, such as "courses", with an optional part after a dot
     * @param  array<string, array{label: string, all?: string, options?: array<string, string>}>  $filters  One without options is a date
     */
    public function __construct(Request $request, string $name, public readonly array $filters = ['status' => self::STATUS])
    {
        $search = $request->query('search');
        $this->search = is_string($search) ? Str::limit(trim($search), 100, '') : '';
        $this->chosen = collect($filters)
            ->map(fn (array $filter, string $key): mixed => $request->query($key))
            ->filter(fn (mixed $value, string $key): bool => is_string($value) && (isset($filters[$key]['options']) ? isset($filters[$key]['options'][$value]) : self::isDate($value)))
            ->all();

        $request->session()->put("admin_lists.{$name}", $request->fullUrl());
    }

    /**
     * Whether the text is a day that exists, such as 2026-12-31.
     */
    private static function isDate(string $text): bool
    {
        return preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $text, $parts) === 1 && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
    }

    /**
     * Address of the list as it was last seen.
     *
     * @param  array<string, string>  $parameters  Used when the list has not been opened yet
     */
    public static function url(string $name, array $parameters = []): string
    {
        return session("admin_lists.{$name}") ?? route('admin.'.Str::before($name, '.').'.index', $parameters);
    }

    public function isFiltered(): bool
    {
        return $this->search !== '' || $this->chosen !== [];
    }

    /**
     * Text to look for with "like ... escape '!'".
     */
    public static function escape(string $text): string
    {
        return str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $text);
    }

    /**
     * Keep the rows with the searched words in one of the given columns.
     *
     * @param  list<string>  $columns
     */
    public function search(Builder $query, array $columns): Builder
    {
        $term = '%'.self::escape($this->search).'%';

        return $query->when($this->search !== '', fn (Builder $query) => $query->where(function (Builder $query) use ($columns, $term): void {
            foreach ($columns as $column) {
                $query->orWhereRaw("{$column} like ? escape '!'", [$term]);
            }
        }));
    }

    /**
     * Search the given columns, apply the status filter and return one page in list order.
     *
     * @param  list<string>  $columns
     */
    public function paginate(Builder $query, array $columns): LengthAwarePaginator
    {
        $query = $this->search($query, $columns)
            ->when($this->chosen['status'] ?? null, fn (Builder $query, string $status) => $query->where('is_active', $status === 'shown'))
            ->orderBy('sort_order')->orderBy('id');

        $page = $query->paginate(self::PER_PAGE);

        // The last item of the last page may have just been deleted.
        if ($page->isEmpty() && $page->currentPage() > 1) {
            $page = $query->paginate(self::PER_PAGE, page: $page->lastPage());
        }

        return $page->withQueryString();
    }
}
