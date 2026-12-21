<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $query = ContactInquiry::latest();
        if (in_array($status, ['new', 'in_progress', 'resolved'], true)) {
            $query->where('status', $status);
        }

        return view('admin.inquiries.index', [
            'inquiries' => $query->paginate(10)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function update(Request $request, ContactInquiry $inquiry)
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,in_progress,resolved'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry->update($data);
        ActivityLogger::log('updated_inquiry', $inquiry, "Updated inquiry #{$inquiry->id} status to {$inquiry->status}");

        return back()->with('success', 'Inquiry status updated.');
    }

    public function exportCsv()
    {
        $rows = ContactInquiry::latest()->get();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="cci-inquiries-' . date('Y-m-d') . '.csv"',
        ];

        return response()->stream(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Name', 'Phone', 'Email', 'Inquiry', 'Status', 'Submitted At']);
            foreach ($rows as $r) {
                fputcsv($out, [$r->id, $r->name, $r->phone, $r->email, $r->inquiry, $r->status, $r->created_at]);
            }
            fclose($out);
        }, 200, $headers);
    }

    public function destroy(ContactInquiry $inquiry)
    {
        $id = $inquiry->id;
        $inquiry->delete();
        ActivityLogger::log('deleted_inquiry', null, "Deleted inquiry #{$id}");

        return back()->with('success', 'Inquiry deleted.');
    }
}
