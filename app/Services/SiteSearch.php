<?php

namespace App\Services;

/**
 * Finds the closest entries to what a visitor typed, also when it is misspelled or in another order.
 */
class SiteSearch
{
    private const int MAX_WORDS = 8;

    /** Words that fit the whole site, ignored next to more telling ones. */
    private const array COMMON = ['virtual', 'university', 'vu', 'cci', 'sialkot', 'pakistan'];

    /** @var array<string, float> */
    private array $words;

    public function __construct(private SearchIndex $index) {}

    /**
     * Entries from the best to the weakest match, and the query as it should have been spelled when it was not.
     *
     * @return array{results: list<array{group: string, title: string, detail: ?string, url: string, marks: array<string, int>}>, corrected: ?string}
     */
    public function find(string $query): array
    {
        return $this->search($query, $this->index->get(...));
    }

    /**
     * Search another index than the website's. Anything else an entry holds is kept in its result.
     *
     * @param  callable(): array{entries: list<array<string, mixed>>, words: array<string, float>}  $index
     * @return array{results: list<array<string, mixed>>, corrected: ?string}
     */
    public function search(string $query, callable $index): array
    {
        $typed = $this->typedWords($query);

        if ($typed === []) {
            return ['results' => [], 'corrected' => null];
        }

        ['entries' => $entries, 'words' => $this->words] = $index();
        $matches = array_map($this->matches(...), $typed);
        $pairs = array_map(fn (string $first, string $second): array => $this->matches($first.$second), array_slice($typed, 0, -1), array_slice($typed, 1));
        $found = [];

        foreach ($entries as $position => $entry) {
            $scores = array_map(fn (array $match): array => $this->best($match['words'], $entry['words']), $matches);

            foreach ($pairs as $first => $pair) {
                $best = $this->best($pair['words'], $entry['words']);

                foreach ([$first, $first + 1] as $side) {
                    $scores[$side] = $best[0] > $scores[$side][0] ? $best : $scores[$side];
                }
            }

            $hits = count(array_filter($scores, fn (array $score): bool => $score[0] > 0));

            if ($hits >= count($typed) / 2) {
                $found[] = [
                    'entry' => $entry,
                    'position' => $position,
                    'complete' => $hits === count($typed),
                    'score' => array_sum(array_column($scores, 0)) / count($typed),
                    'words' => array_column($scores, 1),
                ];
            }
        }

        $ranked = $this->rank($found, $typed, $matches);

        return [
            'results' => array_map(fn (array $match): array => [
                ...array_diff_key($match['entry'], ['words' => true]),
                'marks' => $this->marks($typed, $match['words']),
            ], $ranked),
            'corrected' => $ranked === [] ? null : $this->corrected($typed, $matches, $ranked[0]['words']),
        ];
    }

    /**
     * A title in parts, with the parts that match marked true.
     *
     * @param  array<string, int>  $marks
     * @return list<array{0: string, 1: bool}>
     */
    public static function highlight(string $title, array $marks): array
    {
        $parts = [];

        foreach (preg_split('/([\p{L}\p{N}]+(?:\.\p{L}+)*)/u', $title, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) as $part) {
            $length = $marks[SearchWords::of($part)[0] ?? ''] ?? null;
            $marked = $length === null ? '' : mb_substr($part, 0, $length ?: null);

            array_push($parts, ...array_filter([[$marked, true], [mb_substr($part, mb_strlen($marked)), false]], fn (array $piece): bool => $piece[0] !== ''));
        }

        return $parts;
    }

    /**
     * @return list<string>
     */
    private function typedWords(string $query): array
    {
        $words = array_values(array_unique(SearchWords::of(preg_replace('/\b([bm])\.?\s+(ed|com|sc)\b/i', '$1$2', $query))));
        $telling = array_values(array_filter($words, fn (string $word): bool => ! in_array($word, self::COMMON, true) && (strlen($word) > 1 || ctype_digit($word))));

        return array_slice($telling ?: $words, 0, self::MAX_WORDS);
    }

    /**
     * Words of the site that one typed word may stand for. Similar spelling only counts fully when the word is unknown.
     *
     * @return array{words: array<string, float>, known: bool}
     */
    private function matches(string $typed): array
    {
        $words = array_filter(array_map(fn (string|int $word): float => SearchWords::match($typed, (string) $word), array_combine(array_keys($this->words), array_keys($this->words))));
        $known = $words !== [];

        foreach ($this->words as $word => $weight) {
            if (! isset($words[$word]) && $weight >= 0.5 && ($similarity = SearchWords::similarity($typed, (string) $word, $known)) > 0) {
                $words[$word] = $similarity;
            }
        }

        return ['words' => $words, 'known' => $known];
    }

    /**
     * The best score an entry gets for one typed word, and the word it got it for.
     *
     * @param  array<string, float>  $candidates
     * @param  array<string, float>  $weights
     * @return array{0: float, 1: string}
     */
    private function best(array $candidates, array $weights): array
    {
        $best = [0.0, ''];

        foreach (array_intersect_key($candidates, $weights) as $word => $similarity) {
            if ($similarity * $weights[$word] > $best[0]) {
                $best = [$similarity * $weights[$word], (string) $word];
            }
        }

        return $best;
    }

    /**
     * Leave out entries that are much weaker than the best one, and those missing a word unless nothing has them all.
     *
     * @param  list<array{entry: array<string, mixed>, position: int, complete: bool, score: float, words: list<string>}>  $found
     * @param  list<string>  $typed
     * @param  list<array{words: array<string, float>, known: bool}>  $matches
     * @return list<array{entry: array<string, mixed>, position: int, complete: bool, score: float, words: list<string>}>
     */
    private function rank(array $found, array $typed, array $matches): array
    {
        $complete = array_filter($found, fn (array $match): bool => $match['complete']);

        if ($complete !== [] && max(array_column($complete, 'score')) >= 0.5) {
            $found = $complete;
        }
        if ($found === []) {
            return [];
        }

        $weakest = max(array_column($found, 'score')) * 0.55;
        $found = array_filter($found, fn (array $match): bool => $match['score'] >= $weakest);

        foreach ($found as &$match) {
            $phrase = $this->corrected($typed, $matches, $match['words']) ?? implode(' ', $typed);
            $title = implode(' ', SearchWords::of($match['entry']['title']));
            $match['score'] += match (true) {
                $title === $phrase => 0.4,
                str_starts_with($title, $phrase) => 0.25,
                str_contains(" {$title}", " {$phrase}") => 0.15,
                default => 0,
            };
        }
        unset($match);

        usort($found, fn (array $a, array $b): int => [round($b['score'], 2), $a['position']] <=> [round($a['score'], 2), $b['position']]);

        return $found;
    }

    /**
     * How many letters of each matching word to show in bold, or 0 for all of it.
     *
     * @param  list<string>  $typed
     * @param  list<string>  $words
     * @return array<string, int>
     */
    private function marks(array $typed, array $words): array
    {
        $marks = [];

        foreach ($words as $index => $word) {
            if ($word !== '') {
                $marks[$word] = str_starts_with($word, $typed[$index]) ? strlen($typed[$index]) : 0;
            }
        }

        return $marks;
    }

    /**
     * @param  list<string>  $typed
     * @param  list<array{words: array<string, float>, known: bool}>  $matches
     * @param  list<string>  $words
     */
    private function corrected(array $typed, array $matches, array $words): ?string
    {
        $corrected = [];

        foreach ($typed as $index => $word) {
            $isMisspelled = ! $matches[$index]['known'] && isset($matches[$index]['words'][$words[$index]]);
            $corrected[] = $isMisspelled ? $words[$index] : $word;
        }

        return $corrected === $typed ? null : implode(' ', $corrected);
    }
}
