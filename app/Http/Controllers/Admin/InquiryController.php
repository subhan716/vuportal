<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        return $this->inbox($request);
    }

    public function show(Request $request, ContactInquiry $inquiry): View
    {
        return $this->inbox($request, $inquiry);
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

        return redirect()->route('admin.inquiries.show', [$inquiry, ...$this->filters($request)])->with('success', 'Inquiry saved.');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $inquiries = ContactInquiry::filtered($this->filters($request))->latest()->latest('id');

        return response()->streamDownload(function () use ($inquiries): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\u{FEFF}"); // Lets Excel read Urdu and other non-English text.
            fputcsv($out, ['ID', 'Name', 'Phone', 'Email', 'Inquiry', 'Status', 'Notes', 'Received'], escape: '');
            foreach ($inquiries->lazy() as $inquiry) {
                $row = [$inquiry->id, $inquiry->name, $inquiry->phone, $inquiry->email, $inquiry->inquiry, ContactInquiry::STATUSES[$inquiry->status] ?? $inquiry->status, $inquiry->admin_notes, $inquiry->receivedAt()->format('Y-m-d H:i')];
                fputcsv($out, array_map($this->spreadsheetSafe(...), $row), escape: '');
            }
            fclose($out);
        }, 'inquiries-'.now(config('app.display_timezone'))->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function destroy(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        $id = $inquiry->id;
        $inquiry->delete();
        ActivityLogger::log('deleted_inquiry', null, "Deleted inquiry #{$id}");

        return redirect()->route('admin.inquiries.index', $this->filters($request))->with('success', 'Inquiry deleted.');
    }

    private function inbox(Request $request, ?ContactInquiry $selected = null): View
    {
        $filters = $this->filters($request);
        $totals = ContactInquiry::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.inquiries.index', [
            'inquiries' => ContactInquiry::filtered($filters)->latest()->latest('id')->paginate(15)
                ->withPath(route('admin.inquiries.index'))->appends($filters),
            'selected' => $selected,
            'filters' => $filters,
            'totals' => $totals,
        ]);
    }

    /**
     * @return array{status?: string, search?: string}
     */
    private function filters(Request $request): array
    {
        $status = $request->query('status');
        $search = $request->query('search');

        return array_filter([
            'status' => is_string($status) && isset(ContactInquiry::STATUSES[$status]) ? $status : null,
            'search' => is_string($search) ? mb_substr(trim($search), 0, 100) : null,
        ], filled(...));
    }

    /**
     * Spreadsheet apps run cells that start with these characters as formulas, so mark them as text.
     */
    private function spreadsheetSafe(mixed $value): mixed
    {
        return is_string($value) && preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
