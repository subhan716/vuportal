<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achiever;
use App\Models\Announcement;
use App\Models\Course;
use App\Models\DegreeFaculty;
use App\Models\DegreeLevel;
use App\Models\Event;
use App\Models\FacultyMember;
use App\Models\Slider;
use App\Models\SuccessStory;
use App\Services\ActivityLogger;
use App\Services\AdminList;
use App\Services\ListOrder;
use App\Services\Trash;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * What every admin list can do with its rows: show or hide them and change their order.
 */
class ListController extends Controller
{
    /** @var array<string, class-string<Model>> */
    public const array LISTS = [
        'announcements' => Announcement::class,
        'events' => Event::class,
        'courses' => Course::class,
        'achievers' => Achiever::class,
        'success-stories' => SuccessStory::class,
        'faculty' => FacultyMember::class,
        'degree-faculties' => DegreeFaculty::class,
        'degree-levels' => DegreeLevel::class,
        'sliders' => Slider::class,
    ];

    /** Lists where several rows can be selected, and what one of them is called. */
    private const array SELECTABLE = [
        'announcements' => 'announcement',
        'events' => 'event',
        'courses' => 'course',
        'achievers' => 'student',
        'success-stories' => 'graduate',
        'faculty' => 'person',
    ];

    public function updateStatus(Request $request, string $list, int $id): RedirectResponse
    {
        $item = self::LISTS[$list]::findOrFail($id);
        $isActive = (bool) $request->validate(['is_active' => ['required', 'boolean']])['is_active'];

        if ($isActive && $item instanceof Event && $item->coverPath() === null) {
            return redirect()->route('admin.events.edit', $item)->withErrors(['is_active' => 'Add at least one photo before showing this event.']);
        }

        $item->update(['is_active' => $isActive]);
        ActivityLogger::log('updated_'.$this->subject($item), $item, ($isActive ? 'Showed ' : 'Hid ').$this->label($item));

        return $this->backToList($list, $item)->with('success', "“{$this->label($item)}” is now ".($isActive ? ($item instanceof Announcement && $item->state() !== 'live' ? 'shown on its days only. '.$item->stateLabel().'.' : 'shown on the website.') : 'hidden.'));
    }

    /**
     * Show, hide or delete the selected rows.
     */
    public function updateMany(Request $request, string $list): RedirectResponse
    {
        abort_unless(isset(self::SELECTABLE[$list]), 404);

        $data = $request->validate([
            'ids' => ['required', 'array', 'max:100'],
            'ids.*' => ['integer'],
            'action' => ['required', 'in:show,hide,delete'],
        ], ['ids.required' => 'Select at least one item first.']);
        $items = self::LISTS[$list]::whereKey($data['ids'])->orderBy('sort_order')->orderBy('id')->get();

        if ($items->isEmpty()) {
            return redirect()->back()->withErrors(['ids' => 'These items were already deleted.']);
        }

        $first = $items->first();
        $isShown = $data['action'] === 'show';
        $isPermanent = $request->boolean('permanently');
        $count = fn (int $number): string => $number.' '.Str::plural(self::SELECTABLE[$list], $number);

        // An event without a photo cannot be on the website.
        [$skipped, $items] = $items->partition(fn (Model $item): bool => $isShown && $item instanceof Event && $item->coverPath() === null);
        $done = $count($items->count());

        if ($items->isNotEmpty()) {
            if ($data['action'] === 'delete') {
                Trash::delete($isPermanent, ...$items->all());
            } else {
                $items->each(fn (Model $item) => $item->update(['is_active' => $isShown]));
            }

            $verb = ['show' => 'Showed', 'hide' => 'Hid', 'delete' => $isPermanent ? 'Permanently deleted' : 'Deleted'][$data['action']];
            ActivityLogger::log(
                ($data['action'] === 'delete' ? 'deleted_' : 'updated_').$this->subject($first),
                null,
                Str::limit("{$verb} {$done}: ".$items->map($this->label(...))->join(', '), 240),
            );
        }

        $response = $this->backToList($list, $first);
        if ($skipped->isNotEmpty()) {
            $response->withErrors(['ids' => $count($skipped->count()).' stayed hidden. Add at least one photo first: '.$skipped->map($this->label(...))->join(', ').'.']);
        }

        return $items->isEmpty() ? $response : $response->with('success', $done.match ($data['action']) {
            'delete' => $isPermanent ? ' deleted permanently.' : ' moved to Recently deleted.',
            'hide' => ' now hidden.',
            'show' => $first instanceof Announcement ? ' now shown, each on its own days.' : ' now shown on the website.',
        });
    }

    /**
     * Save the order of the rows on one page of a list.
     */
    public function updateOrder(Request $request, string $list): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array', 'max:100'], 'ids.*' => ['integer']])['ids'];
        $item = self::LISTS[$list]::whereKey($ids)->firstOrFail();

        ListOrder::arrange($item, array_map(intval(...), $ids), $this->siblings($item));
        ActivityLogger::log('updated_'.$this->subject($item), null, 'Changed the order of '.str_replace('-', ' ', $list));

        return $this->backToList($list, $item)->with('success', 'Order saved.');
    }

    public function moveToTop(string $list, int $id): RedirectResponse
    {
        $item = self::LISTS[$list]::findOrFail($id);
        ListOrder::place($item, 1, $this->siblings($item));
        ActivityLogger::log('updated_'.$this->subject($item), $item, "Moved to the top: {$this->label($item)}");

        return redirect()->route('admin.'.$this->page($list).'.index', $this->parameters($item))->with('success', "“{$this->label($item)}” is now first.");
    }

    /**
     * Medalists and position holders are two lists in one table.
     */
    private function siblings(Model $item): ?Builder
    {
        return $item instanceof Achiever ? Achiever::where('type', $item->type) : null;
    }

    /**
     * @return array<string, string>
     */
    private function parameters(Model $item): array
    {
        return $item instanceof Achiever ? ['type' => $item->type] : [];
    }

    private function backToList(string $list, Model $item): RedirectResponse
    {
        $name = $item instanceof Achiever ? "{$list}.{$item->type}" : $this->page($list);

        return redirect()->to(AdminList::url($name, $this->parameters($item)));
    }

    /**
     * Degree levels are on the same page as the faculties.
     */
    private function page(string $list): string
    {
        return $list === 'degree-levels' ? 'degree-faculties' : $list;
    }

    private function label(Model $item): string
    {
        return $item->title ?? $item->name;
    }

    private function subject(Model $item): string
    {
        return str(class_basename($item))->snake()->toString();
    }
}
