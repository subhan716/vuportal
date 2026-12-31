<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Services\ActivityLogger;
use App\Services\AdminList;
use App\Services\ListOrder;
use App\Services\PhotoStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $list = new AdminList($request, 'announcements');

        return view('admin.announcements.index', [
            'list' => $list,
            'announcements' => $list->paginate(Announcement::query(), ['title', 'body']),
            'popup' => Announcement::popup(''),
            'bar' => Announcement::bar(),
        ]);
    }

    public function create(): View
    {
        $today = Carbon::today('Asia/Karachi');

        return view('admin.announcements.form', ['announcement' => new Announcement([
            'starts_on' => $today->toDateString(),
            'ends_on' => $today->copy()->addWeeks(2)->toDateString(),
            'in_popup' => true,
            'is_active' => true,
        ])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = PhotoStorage::store($request->file('image'), 'announcements');
        }

        $announcement = Announcement::create($data);
        ListOrder::place($announcement, 1);
        ActivityLogger::log('created_announcement', $announcement, "Added announcement: {$announcement->title}");

        return $this->saved($announcement);
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.form', ['announcement' => $announcement]);
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $data = $this->validated($request);
        $previous = $announcement->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = PhotoStorage::store($request->file('image'), 'announcements');
        } elseif ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }

        $announcement->update($data);

        if ($announcement->image_path !== $previous) {
            PhotoStorage::delete($previous);
        }

        ActivityLogger::log('updated_announcement', $announcement, "Updated announcement: {$announcement->title}");

        return $this->saved($announcement);
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();
        PhotoStorage::delete($announcement->image_path);
        ActivityLogger::log('deleted_announcement', null, "Deleted announcement: {$announcement->title}");

        return redirect()->to(AdminList::url('announcements'))->with('success', "“{$announcement->title}” deleted.");
    }

    private function saved(Announcement $announcement): RedirectResponse
    {
        $result = match ($announcement->state()) {
            'hidden' => 'It is hidden, so visitors do not see it.',
            'ended' => 'Its last day has passed, so visitors do not see it.',
            'scheduled' => 'Visitors will see it from '.$announcement->starts_on->format('j F Y').'.',
            'live' => 'It is on the website now, until the end of '.$announcement->ends_on->format('j F Y').'.',
        };

        return redirect()->to(AdminList::url('announcements'))->with('success', "Announcement saved. {$result}");
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'kind' => ['nullable', Rule::in(array_keys(Announcement::KINDS))],
            'title' => ['required', 'string', 'max:120'],
            'when_text' => ['nullable', 'string', 'max:80'],
            'where_text' => ['nullable', 'string', 'max:80'],
            'body' => ['nullable', 'string', 'max:600'],
            'image' => ['nullable', ...PhotoStorage::RULES],
            'image_style' => ['nullable', Rule::in(['photo', 'poster'])],
            'image_focus' => ['nullable', 'integer', 'between:0,100'],
            'starts_on' => ['required', 'date_format:Y-m-d'],
            'ends_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:starts_on'],
            'in_popup' => ['required_without:in_bar'],
            'link_page' => ['nullable', Rule::in(array_keys(Announcement::LINK_PAGES))],
            'link_url' => ['nullable', 'required_if:link_page,other', 'url:http,https', 'max:255'],
            'button_label' => ['nullable', 'required_with:link_page', 'string', 'max:40'],
        ], [
            'image.*' => PhotoStorage::MESSAGE,
            'in_popup.required_without' => 'Choose where to show it: as a popup, in the bar, or both.',
            'ends_on.after_or_equal' => 'The last day cannot be before the first day.',
            'link_url.required_if' => 'Enter the web address the button opens.',
            'link_url.url' => 'Enter a full web address that starts with https://',
            'button_label.required_with' => 'Enter the text on the button.',
        ], ['body' => 'text', 'when_text' => 'date and time', 'where_text' => 'place', 'starts_on' => 'first day', 'ends_on' => 'last day']);

        $linkPage = $data['link_page'] ?? null;

        return [
            'kind' => $data['kind'] ?? 'general',
            'title' => $data['title'],
            'body' => $data['body'] ?? null,
            'when_text' => $data['when_text'] ?? null,
            'where_text' => $data['where_text'] ?? null,
            'image_style' => $data['image_style'] ?? 'photo',
            'image_focus' => (int) ($data['image_focus'] ?? 50),
            'starts_on' => $data['starts_on'],
            'ends_on' => $data['ends_on'],
            'in_popup' => $request->boolean('in_popup'),
            'in_bar' => $request->boolean('in_bar'),
            'show_campuses' => $request->boolean('show_campuses'),
            'link_page' => $linkPage,
            'link_url' => $linkPage === 'other' ? $data['link_url'] : null,
            'button_label' => $linkPage ? $data['button_label'] : null,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
