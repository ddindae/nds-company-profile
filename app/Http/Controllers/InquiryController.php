<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;

class InquiryController extends Controller
{
    public function store(StoreInquiryRequest $request): RedirectResponse
    {
        $validatedData = $request->validated();

        Inquiry::create($validatedData);

        return redirect()
            ->to(route('home') . '#contact')
            ->with('success', 'Terima kasih, ' . $validatedData['sender_name'] . '! Pesan Anda telah diterima dan akan segera ditindaklanjuti oleh tim engineer kami.');
    }
}