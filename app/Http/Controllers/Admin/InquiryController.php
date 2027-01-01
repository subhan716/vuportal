<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Services\ActivityLogger;
use App\Services\AdminList;
use App\Services\ExcelFile;
use App\Services\Trash;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InquiryController extends Controller
{
    private const int PER_PAGE = 10;

    public function index(Request $request): View
    {
        $list = $this->list($request, true);
        $inquiries = $this->matching($list)->latest()->latest('id')->paginate(self::PER_PAGE);

        // The last message of the last page may have just been deleted.
        if ($inquiries->isEmpty() && $inquiries->currentPage() > 1) {
            $inquiries = $this->matching($list)->latest()->latest('id')->paginate(self::PER_PAGE, page: $inquiries->lastPage());
        }

        return view('admin.inquiries.index', [
            'list' => $list,
            'inquiries' => $inquiries->withQueryString(),
            'totals' => ContactInquiry::toBase()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    /**
     * One message, with links to the ones around it in the list it was opened from.
     */
    public function show(Request $request, ContactInquiry $inquiry): View
    {
        $list = $this->list($request);
        $beside = fn (string $comparison, string $direction): ?ContactInquiry => $this->matching($list)
            ->where(fn (Builder $query) => $query->where('created_at', $comparison, $inquiry->created_at)
                ->orWhere(fn (Builder $query) => $query->where('created_at', $inquiry->created_at)->where('id', $comparison, $inquiry->id)))
            ->orderBy('created_at', $direction)->orderBy('id', $direction)->first();

        return view('admin.inquiries.show', [
            'inquiry' => $inquiry,
            'filters' => $list->query(),
            'newer' => $beside('>', 'asc'),
            'older' => $beside('<', 'desc'),
        ]);
    }

    /**
     * Change the status of the selected messages, or delete them.
     */
    public function updateMany(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'max:100'],
            'ids.*' => ['integer'],
            'action' => ['required', 'in:in_progress,resolved,delete'],
        ], ['ids.required' => 'Select at least one message first.']);
        $inquiries = ContactInquiry::whereKey($data['ids'])->orderBy('id')->get();
        $back = redirect()->to(AdminList::url('inquiries'));

        if ($inquiries->isEmpty()) {
            return $back->withErrors(['ids' => 'These messages were already deleted.']);
        }

        $count = $inquiries->count().' '.Str::plural('inquiry', $inquiries->count());
        $numbers = $inquiries->map(fn (ContactInquiry $inquiry): string => "#{$inquiry->id}")->join(', ');

        if ($data['action'] === 'delete') {
            $isPermanent = $request->boolean('permanently');
            Trash::delete($isPermanent, ...$inquiries->all());
            ActivityLogger::log('deleted_inquiry', null, Str::limit(($isPermanent ? 'Permanently deleted ' : 'Deleted ')."{$count}: {$numbers}", 240));

            return $back->with('success', $count.($isPermanent ? ' deleted permanently.' : ' moved to Recently deleted.'));
        }

        $status = Str::lower(ContactInquiry::STATUSES[$data['action']]);
        $inquiries->each(fn (ContactInquiry $inquiry) => $inquiry->update(['status' => $data['action']]));
        ActivityLogger::log('updated_inquiry', null, Str::limit("Marked {$count} as {$status}: {$numbers}", 240));

        return $back->with('success', "{$count} marked as {$status}.");
    }

    /**
     * Polled by open admin pages: unanswered messages, and how many arrived since the page loaded.
     */
    public function check(Request $request): JsonResponse
    {
        return response()->json([
            'new' => ContactInquiry::where('status', 'new')->count(),
            'arrived' => ContactInquiry::where('id', '>', $request->integer('after'))->count(),
        ]);
    }

    public function update(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(ContactInquiry::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry->update($data);
        ActivityLogger::log('updated_inquiry', $inquiry, "Updated inquiry #{$inquiry->id} (".ContactInquiry::STATUSES[$inquiry->status].')');

        return redirect()->route('admin.inquiries.show', [$inquiry, ...$this->list($request)->query()])->with('success', 'Inquiry saved.');
    }

    public function export(Request $request): StreamedResponse
    {
        $rows = $this->matching($this->list($request))->latest()->latest('id')->lazy()->values()->map(fn (ContactInquiry $inquiry, int $index): array => [
            $index + 1, $inquiry->name, $inquiry->phone, $inquiry->email, $inquiry->inquiry,
            ContactInquiry::STATUSES[$inquiry->status] ?? $inquiry->status, $inquiry->admin_notes, $inquiry->receivedAt(),
        ]);
        $columns = ['Sr#' => 8, 'Name' => 24, 'Phone' => 17, 'Email' => 32, 'Inquiry' => 60, 'Status' => 13, 'Notes' => 36, 'Received' => 24];

        return response()->streamDownload(function () use ($columns, $rows): void {
            echo ExcelFile::make('Inquiries', $columns, $rows);
        }, 'inquiries-'.now(config('app.display_timezone'))->format('Y-m-d').'.xlsx', ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    public function destroy(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        return redirect()->to(AdminList::url('inquiries'))->with('success', Trash::deleteOne($request->boolean('permanently'), $inquiry));
    }

    private function list(Request $request, bool $isRemembered = false): AdminList
    {
        return new AdminList($request, 'inquiries', [
            'status' => ['label' => 'Status', 'all' => 'All', 'options' => ContactInquiry::STATUSES],
            ...AdminList::DATES,
        ], $isRemembered);
    }

    private function matching(AdminList $list): Builder
    {
        return $list->inPeriod($list->search(ContactInquiry::query(), ['name', 'email', 'phone', 'inquiry']))
            ->when($list->chosen['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status));
    }
}
