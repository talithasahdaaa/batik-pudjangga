<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Contact;
use App\Models\ReportMessage;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = ReportMessage::query();

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $reports = $query->latest()->paginate(20);

        return view('admin.reports.index', compact('reports'));
    }

    public function show(ReportMessage $report)
    {
        return view('admin.reports.show', compact('report'));
    }

    public function updateStatus(Request $request, ReportMessage $report)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,resolved',
        ]);

        $report->update($validated);

        return redirect()->back()->with('success', 'Status berhasil diperbarui!');
    }

    public function destroy(ReportMessage $report)
    {
        $report->delete();

        return redirect()->route('admin.reports.index')
            ->with('success', 'Laporan berhasil dihapus!');
    }
}
