<?php

namespace App\Http\Controllers;

use App\Enums\ReservationStatus;
use App\Http\Requests\StoreReservationRequest;
use App\Http\Requests\UpdateReservationRequest;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function __construct(private readonly ReservationService $service) {}

    public function index(Request $request): View
    {
        $reservations = Reservation::with(['guest', 'room.roomType'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $term) => $q->whereHas('guest', fn ($g) => $g->where('name', 'like', "%{$term}%")))
            ->latest('check_in')
            ->paginate(20)->withQueryString();

        return view('reservations.index', ['reservations' => $reservations, 'statuses' => ReservationStatus::cases()]);
    }

    public function create(Request $request): View
    {
        $rooms = $request->filled(['check_in', 'check_out'])
            ? Room::availableBetween($request->check_in, $request->check_out)->with('roomType')->orderBy('number')->get()
            : collect();

        return view('reservations.create', ['guests' => Guest::orderBy('name')->get(), 'rooms' => $rooms]);
    }

    public function store(StoreReservationRequest $request): RedirectResponse
    {
        $reservation = $this->service->create($request->validated());

        return redirect()->route('reservations.show', $reservation)->with('success', 'Reservation created.');
    }

    public function show(Reservation $reservation): View
    {
        return view('reservations.show', [
            'reservation' => $reservation->load(['guest', 'room.roomType', 'folio.items', 'folio.payments']),
            'balance' => $reservation->folio ? $this->service->balance($reservation->folio) : 0,
        ]);
    }

        public function edit(Reservation $reservation): View
    {
        return view('reservations.edit', [
            'reservation' => $reservation->load('room.roomType'),
            'guests' => Guest::orderBy('name')->get(),
            'rooms' => Room::with('roomType')
                ->where(fn ($q) => $q
                    ->availableBetween($reservation->check_in, $reservation->check_out)
                    ->orWhere('id', $reservation->room_id))
                ->orderBy('number')
                ->get(),
        ]);
    }

    public function update(UpdateReservationRequest $request, Reservation $reservation): RedirectResponse
    {
        $this->service->update($reservation, $request->validated());

        return redirect()->route('reservations.show', $reservation)->with('success', 'Reservation updated.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $this->service->cancel($reservation);

        return redirect()->route('reservations.index')->with('success', 'Reservation cancelled.');
    }

    public function confirm(Reservation $reservation): RedirectResponse
    {
        $this->service->confirm($reservation);

        return back()->with('success', 'Reservation confirmed.');
    }

    public function checkIn(Reservation $reservation): RedirectResponse
    {
        $this->service->checkIn($reservation);

        return back()->with('success', 'Guest checked in.');
    }

    public function checkOut(Reservation $reservation): RedirectResponse
    {
        $this->service->checkOut($reservation);

        return back()->with('success', 'Guest checked out. Housekeeping task created.');
    }

    public function cancel(Reservation $reservation): RedirectResponse
    {
        $this->service->cancel($reservation);

        return back()->with('success', 'Reservation cancelled.');
    }
}