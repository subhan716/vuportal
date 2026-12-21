<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventPhoto;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $query = Event::withCount('photos')->orderBy('sort_order');
        if ($q !== '') {
            $query->where(fn ($sub) => $sub->where('title', 'like', "%{$q}%")->orWhere('subtitle', 'like', "%{$q}%"));
        }

        return view('admin.events.index', [
            'events' => $query->paginate(10)->withQueryString(),
            'q' => $q,
        ]);
    }

    public function create()
    {
        return view('admin.events.form', ['event' => new Event()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'thumbnail' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photos.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $thumbPath = 'storage/' . $request->file('thumbnail')->store('uploads/events/thumbnails', 'public');

        $event = Event::create([
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'slug' => Str::slug($data['title']) . '-' . time(),
            'thumbnail_path' => $thumbPath,
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $i => $file) {
                EventPhoto::create([
                    'event_id' => $event->id,
                    'image_path' => 'storage/' . $file->store("uploads/events/{$event->id}", 'public'),
                    'sort_order' => $i + 1,
                ]);
            }
        }

        ActivityLogger::log('created_event', $event, "Created event: {$event->title}");

        return redirect()->route('admin.events.index')->with('success', 'Event created successfully.');
    }

    public function edit(Event $event)
    {
        $event->load('photos');
        return view('admin.events.form', ['event' => $event]);
    }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photos.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('thumbnail')) {
            $payload['thumbnail_path'] = 'storage/' . $request->file('thumbnail')->store('uploads/events/thumbnails', 'public');
        }

        $event->update($payload);

        if ($request->hasFile('photos')) {
            $maxOrder = $event->photos()->max('sort_order') ?? 0;
            foreach ($request->file('photos') as $i => $file) {
                EventPhoto::create([
                    'event_id' => $event->id,
                    'image_path' => 'storage/' . $file->store("uploads/events/{$event->id}", 'public'),
                    'sort_order' => $maxOrder + $i + 1,
                ]);
            }
        }

        ActivityLogger::log('updated_event', $event, "Updated event: {$event->title}");

        return redirect()->route('admin.events.edit', $event)->with('success', 'Event updated successfully.');
    }

    public function destroyPhoto(EventPhoto $photo)
    {
        $eventId = $photo->event_id;
        $photo->delete();
        ActivityLogger::log('deleted_event_photo', null, "Deleted photo from event #{$eventId}");

        return back()->with('success', 'Photo removed from gallery.');
    }

    public function destroy(Event $event)
    {
        $title = $event->title;
        $event->delete();
        ActivityLogger::log('deleted_event', null, "Deleted event: {$title}");

        return redirect()->route('admin.events.index')->with('success', 'Event deleted.');
    }
}
