<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventPhoto;
use App\Services\ActivityLogger;
use App\Services\AdminList;
use App\Services\ListOrder;
use App\Services\PhotoStorage;
use App\Services\UniqueSlug;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $list = new AdminList($request, 'events');

        return view('admin.events.index', [
            'list' => $list,
            'counts' => ['shown' => Event::where('is_active', true)->count(), 'hidden' => Event::where('is_active', false)->count(), 'photos' => EventPhoto::count()],
            'events' => $list->paginate(
                Event::with(['photos' => fn ($query) => $query->limit(1)])->withCount('photos'),
                ['title', 'subtitle'],
            ),
        ]);
    }

    public function create(): View
    {
        return view('admin.events.form', ['event' => new Event]);
    }

    /**
     * A new event goes first and stays hidden until it has photos.
     */
    public function store(Request $request): RedirectResponse
    {
        $event = Event::create([
            ...$this->validated($request),
            'slug' => UniqueSlug::for(Event::class, $request->input('title')),
            'thumbnail_path' => '',
            'is_active' => false,
        ]);
        ListOrder::place($event, 1);

        ActivityLogger::log('created_event', $event, "Added event: {$event->title}");

        return redirect()->route('admin.events.edit', $event)->with('success', 'Event saved but still hidden. Add its photos, then show it on the website.');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.form', [
            'event' => $event->load('photos'),
            'position' => Event::where('sort_order', '<', $event->sort_order)->count() + 1,
            'total' => Event::count(),
        ]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $data = $this->validated($request);
        $position = $request->validate(['position' => ['nullable', 'integer', 'min:1', 'max:'.Event::count()]])['position'] ?? null;
        $isActive = $request->boolean('is_active');

        if ($isActive && $event->coverPath() === null) {
            throw ValidationException::withMessages(['is_active' => 'Add at least one photo before showing this event.']);
        }

        $event->update([...$data, 'is_active' => $isActive]);
        if ($position !== null) {
            ListOrder::place($event, (int) $position);
        }

        ActivityLogger::log('updated_event', $event, "Updated event: {$event->title}");

        return redirect()->route('admin.events.edit', $event)->with('success', 'Event saved.');
    }

    /**
     * Add one gallery photo. The page sends a selection one photo at a time, and the size of the batch with the last one.
     */
    public function storePhoto(Request $request, Event $event): JsonResponse
    {
        $request->validate([
            'photo' => ['required', ...PhotoStorage::RULES],
            'batch' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ], ['photo.*' => PhotoStorage::MESSAGE]);

        $event->photos()->create([
            'image_path' => PhotoStorage::store($request->file('photo'), "events/{$event->id}"),
            'sort_order' => (int) $event->photos()->max('sort_order') + 1,
        ]);

        if ($count = $request->integer('batch')) {
            ActivityLogger::log('added_event_photos', $event, "Added {$count} ".Str::plural('photo', $count)." to {$event->title}");
        }

        return response()->json(['saved' => true], 201);
    }

    /**
     * Choose the cover photo, or which part of it stays in view.
     */
    public function updateCover(Request $request, Event $event): RedirectResponse
    {
        $data = $request->validate([
            'photo' => ['nullable', 'integer'],
            'cover_focus' => ['nullable', 'integer', 'between:0,100'],
        ]);

        $changes = ['cover_focus' => (int) ($data['cover_focus'] ?? 50)];
        if (isset($data['photo'])) {
            $changes['cover_path'] = $event->photos()->findOrFail($data['photo'])->image_path;
        }

        $event->update($changes);
        ActivityLogger::log('updated_event', $event, "Changed the cover of {$event->title}");

        return redirect()->route('admin.events.edit', $event)->with('success', 'Cover saved.');
    }

    public function destroyPhoto(EventPhoto $photo): RedirectResponse
    {
        $event = $photo->event;

        if ($event->is_active && $event->photos()->count() === 1) {
            return redirect()->route('admin.events.edit', $event)->with('error', 'An event on the website needs at least one photo. Add another photo first, or hide the event.');
        }

        if ($event->cover_path === $photo->image_path) {
            $event->update(['cover_path' => null, 'cover_focus' => 50]);
        }

        $photo->delete();
        PhotoStorage::delete($photo->image_path);
        ActivityLogger::log('deleted_event_photo', $event, "Deleted a photo from {$event->title}");

        return redirect()->route('admin.events.edit', $event)->with('success', 'Photo deleted.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $photos = $event->photos()->pluck('image_path')->push($event->thumbnail_path);

        $event->delete();
        $photos->each(PhotoStorage::delete(...));
        ActivityLogger::log('deleted_event', null, "Deleted event: {$event->title}");

        return redirect()->to(AdminList::url('events'))->with('success', "“{$event->title}” deleted.");
    }

    /**
     * @return array{title: string, subtitle: ?string, description: ?string, starts_on: ?string, ends_on: ?string, is_announced: bool}
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:20000'],
            'starts_on' => ['nullable', 'required_with:ends_on,is_announced', 'date_format:Y-m-d'],
            'ends_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:starts_on'],
        ], [
            'starts_on.required_with' => 'Enter the date of the event.',
            'ends_on.after_or_equal' => 'The last day cannot be before the event starts.',
        ], ['subtitle' => 'longer title', 'description' => 'write-up', 'starts_on' => 'date', 'ends_on' => 'last day']);

        return ['starts_on' => null, 'ends_on' => null, ...$data, 'is_announced' => $request->boolean('is_announced')];
    }
}
