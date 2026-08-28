<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    /**
     * Display a listing of inquiries.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $inquiries = Inquiry::query()
            ->when($status && $status !== 'all', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('company_name', 'like', "%{$search}%")
                        ->orWhere('order_category', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => Inquiry::count(),
            'pending' => Inquiry::where('status', Inquiry::STATUS_PENDING)->count(),
            'reviewed' => Inquiry::where('status', Inquiry::STATUS_REVIEWED)->count(),
            'contacted' => Inquiry::where('status', Inquiry::STATUS_CONTACTED)->count(),
            'completed' => Inquiry::where('status', Inquiry::STATUS_COMPLETED)->count(),
        ];

        return view('admin.inquiries.index', compact('inquiries', 'status', 'search', 'counts'));
    }

    /**
     * Display the specified inquiry detail.
     */
    public function show(Inquiry $inquiry): View
    {
        return view('admin.inquiries.show', compact('inquiry'));
    }

    /**
     * Update inquiry status.
     */
    public function updateStatus(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                Inquiry::STATUS_PENDING,
                Inquiry::STATUS_REVIEWED,
                Inquiry::STATUS_CONTACTED,
                Inquiry::STATUS_COMPLETED,
            ])],
        ]);

        $inquiry->update([
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.inquiries.show', $inquiry)
            ->with('success', 'Status permintaan penawaran berhasil diperbarui menjadi "'.$inquiry->status_label.'".');
    }

    /**
     * Remove the specified inquiry from storage.
     */
    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')
            ->with('success', 'Permintaan penawaran dari "'.$inquiry->name.'" berhasil dihapus.');
    }
}
