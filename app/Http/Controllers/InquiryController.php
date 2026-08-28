<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    /**
     * Handle quotation request / inquiry submission from the public website.
     */
    public function storePublic(Request $request): RedirectResponse
    {
        // Support both field naming conventions (order_category / service_type, company_name / company)
        $orderCategory = $request->input('order_category') ?? $request->input('service_type');
        $companyName = $request->input('company_name') ?? $request->input('company');

        if ($orderCategory) {
            $request->merge([
                'order_category' => $orderCategory,
                'service_type' => $orderCategory,
            ]);
        }

        if ($companyName) {
            $request->merge([
                'company_name' => $companyName,
                'company' => $companyName,
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'order_category' => ['required_without:service_type', 'nullable', 'string', 'max:150'],
            'service_type' => ['required_without:order_category', 'nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $finalOrderCategory = $validated['order_category'] ?? $validated['service_type'] ?? 'General Inquiry';

        Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'company_name' => $validated['company_name'] ?? null,
            'order_category' => $finalOrderCategory,
            'message' => $validated['message'],
            'status' => Inquiry::STATUS_PENDING,
        ]);

        return redirect()->route('public.contact')->with(
            'success',
            __('Penawaran Anda telah terkirim. Tim sales kami akan segera menghubungi Anda.')
        );
    }
}
