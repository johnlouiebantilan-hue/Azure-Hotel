<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Models\Folio;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;

class PaymentController extends Controller
{
    public function __construct(private readonly ReservationService $service) {}

    public function store(StorePaymentRequest $request, Folio $folio): RedirectResponse
    {
        $this->service->recordPayment($folio, $request->validated());

        return back()->with('success', 'Payment recorded.');
    }
}