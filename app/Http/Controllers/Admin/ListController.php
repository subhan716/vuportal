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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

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
