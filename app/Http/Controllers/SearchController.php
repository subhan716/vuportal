<?php

namespace App\Http\Controllers;

use App\Models\ImportantDate;
use App\Services\PortalLayout;
use App\Services\SiteSearch;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    private const int SUGGESTIONS = 8;

    private const int SUGGESTIONS_PER_GROUP = 4;

    public function index(Request $request, SiteSearch $search): View
    {
        $query = $this->query($request);
        ['results' => $results, 'corrected' => $corrected] = $search->find($query);

        return view('pages.search', [
            'query' => $query,
            'corrected' => $corrected,
            'groups' => collect($results)->groupBy('group'),
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }

    /**
     * The best few matches while a visitor is typing, grouped by kind.
     */
    public function suggestions(Request $request, SiteSearch $search, PortalLayout $layout): JsonResponse
    {
        $query = $this->query($request);
        ['results' => $results, 'corrected' => $corrected] = mb_strlen($query) < 2 ? ['results' => [], 'corrected' => null] : $search->find($query);

        $groups = collect($results)->groupBy('group')
            ->flatMap->take(self::SUGGESTIONS_PER_GROUP)
            ->take(self::SUGGESTIONS)
            ->groupBy('group')
            ->map(fn ($group, string $name): array => [
                'label' => $layout->labels()->text("results_{$name}"),
                'results' => $group->map(fn (array $result): array => [
                    'title' => SiteSearch::highlight($result['title'], $result['marks']),
                    'detail' => $result['detail'] === $result['title'] ? null : $result['detail'],
                    'url' => $result['url'],
                ])->all(),
            ])->values();

        return response()->json(['corrected' => $corrected, 'groups' => $groups])->header('Cache-Control', 'private, max-age=60');
    }

    private function query(Request $request): string
    {
        $input = $request->query('query');

        return is_string($input) ? Str::limit(trim($input), 100, '') : '';
    }
}
