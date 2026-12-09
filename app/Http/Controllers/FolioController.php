<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFolioItemRequest;
use App\Models\Folio;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FolioController extends Controller
{
    public function __construct(private readonly ReservationService $service) {}

       public function show(Folio $folio): View
    {
        return view('folios.show', [
            'folio' => $folio->load(['reservation.guest', 'reservation.room.roomType', 'items', 'payments']),
            'balance' => $this->service->balance($folio),
        ]);
    }

    public function storeItem(StoreFolioItemRequest $request, Folio $folio): RedirectResponse
    {
        $this->service->addCharge($folio, $request->validated());

        return back()->with('success', 'Charge added.');
    }
}