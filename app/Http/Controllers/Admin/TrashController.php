<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Services\ActivityLogger;
use App\Services\AdminList;
use App\Services\Trash;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class TrashController extends Controller
{
    private const int PER_PAGE = 10;

    public function index(Request $request): View
    {
        Trash::removeExpired();

        $types = Trash::typesFor($request->user());
        $list = new AdminList($request, 'trash', ['type' => ['label' => 'Type', 'all' => 'Everything', 'options' => array_column($this->options($types), 'label', 'key')]]);

        $items = Trash::items(isset($list->chosen['type']) ? [$list->chosen['type']] : array_keys($types))
            ->when($list->search !== '', fn ($items) => $items->filter(fn (array $item): bool => mb_stripos($item['name'], $list->search) !== false)->values());

        // The last item of the last page may have just been restored.
        $page = min(LengthAwarePaginator::resolveCurrentPage(), max(1, (int) ceil($items->count() / self::PER_PAGE)));

        return view('admin.trash.index', [
            'list' => $list,
            'types' => $types,
            'items' => (new LengthAwarePaginator($items->forPage($page, self::PER_PAGE), $items->count(), self::PER_PAGE, $page, ['path' => route('admin.trash.index')]))->appends($request->except('page')),
        ]);
    }

    public function restore(Request $request, string $type, int $id): RedirectResponse
    {
        $item = $this->find($request, $type, $id);
        Trash::restore($item);

        $isInquiry = $item instanceof ContactInquiry;
        $name = $isInquiry ? "#{$item->id}" : Trash::name($item);
        ActivityLogger::log('restored_'.str(class_basename($item))->snake()->toString(), $item, 'Restored '.lcfirst(Trash::TYPES[$type]['label']).": {$name}");

        return redirect()->to(AdminList::url('trash'))->with('success', '“'.Trash::name($item).'” is back'.($isInquiry ? ' in Inquiries.' : ', but hidden. Show it from its list when you are ready.'));
    }

    public function destroy(Request $request, string $type, int $id): RedirectResponse
    {
        return redirect()->to(AdminList::url('trash'))->with('success', Trash::deleteOne(true, $this->find($request, $type, $id)));
    }

    /**
     * Restore the selected items or delete them permanently. Each is sent as "type:id".
     */
    public function updateMany(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'max:100'],
            'ids.*' => ['string', 'regex:/^[a-z-]+:[0-9]+$/D'],
            'action' => ['required', 'in:restore,purge'],
        ], ['ids.required' => 'Select at least one item first.']);
        $types = Trash::typesFor($request->user());

        $items = collect($data['ids'])->map(fn (string $id): array => explode(':', $id))->groupBy(0)
            ->flatMap(function ($chosen, string $type) use ($types) {
                abort_unless(isset($types[$type]), 403);

                return $types[$type]['model']::onlyTrashed()->whereKey($chosen->pluck(1))->get()->sortBy('sort_order');
            })->values();

        if ($items->isEmpty()) {
            return redirect()->to(AdminList::url('trash'))->withErrors(['ids' => 'These items are not here any more.']);
        }

        $count = $items->count().' '.Str::plural('item', $items->count());
        $names = $items->map(fn (Model $item): string => $item instanceof ContactInquiry ? "inquiry #{$item->id}" : Trash::name($item))->join(', ');

        if ($data['action'] === 'purge') {
            Trash::delete(true, ...$items->all());
            ActivityLogger::log('deleted_items', null, Str::limit("Permanently deleted {$count}: {$names}", 240));

            return redirect()->to(AdminList::url('trash'))->with('success', "{$count} deleted permanently.");
        }

        $items->each(Trash::restore(...));
        ActivityLogger::log('restored_items', null, Str::limit("Restored {$count}: {$names}", 240));

        return redirect()->to(AdminList::url('trash'))->with('success', "{$count} restored. What was on the website stays hidden until you show it.");
    }

    private function find(Request $request, string $type, int $id): Model
    {
        abort_unless(isset(Trash::typesFor($request->user())[$type]), 403);

        return Trash::TYPES[$type]['model']::onlyTrashed()->findOrFail($id);
    }

    /**
     * @param  array<string, array{label: string}>  $types
     * @return list<array{key: string, label: string}>
     */
    private function options(array $types): array
    {
        return array_map(fn (string $key): array => ['key' => $key, 'label' => $types[$key]['label']], array_keys($types));
    }
}
