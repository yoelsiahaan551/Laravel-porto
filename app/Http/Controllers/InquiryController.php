<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Models\Inquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class InquiryController extends Controller
{
    public function store(StoreInquiryRequest $request): JsonResponse|RedirectResponse
    {
        $inquiry = Inquiry::create($request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Brief proyek Anda berhasil tersimpan! Saya akan membalas dalam 1×24 jam.',
                'inquiry_id' => $inquiry->id,
                'total_inquiries' => Inquiry::query()->count(),
            ], 201);
        }

        return back()->with('inquiry_success', 'Brief proyek Anda berhasil tersimpan! Saya akan membalas dalam 1×24 jam.');
    }
}
