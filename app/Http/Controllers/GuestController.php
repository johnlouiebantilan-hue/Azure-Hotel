<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuestRequest;
use App\Http\Requests\UpdateGuestRequest;
use App\Models\Guest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuestController extends Controller
{
    public function index(Request $request): View
    {
        $guests = Guest::query()
            ->when($request->q, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$term}%")
                ->orWhere('contact', 'like', "%{$term}%")
                ->orWhere('id_number', 'like', "%{$term}%")))
            ->latest()
            ->paginate(20)->withQueryString();

        return view('guests.index', compact('guests'));
    }

    public function create(): View
    {
        return view('guests.create');
    }

    public function store(StoreGuestRequest $request): RedirectResponse
    {
        $guest = Guest::create($request->validated());

        return redirect()->route('guests.show', $guest)->with('success', 'Guest created.');
    }

    public function show(Guest $guest): View
    {
        return view('guests.show', [
            'guest' => $guest->load(['reservations' => fn ($q) => $q->with('room.roomType')->latest('check_in')]),
        ]);
    }

    public function edit(Guest $guest): View
    {
        return view('guests.edit', compact('guest'));
    }

    public function update(UpdateGuestRequest $request, Guest $guest): RedirectResponse
    {
        $guest->update($request->validated());

        return redirect()->route('guests.show', $guest)->with('success', 'Guest updated.');
    }

    public function destroy(Guest $guest): RedirectResponse
    {
        if ($guest->reservations()->exists()) {
            return back()->withErrors(['guest' => 'Guest has reservation history and cannot be deleted.']);
        }

        $guest->delete();

        return redirect()->route('guests.index')->with('success', 'Guest deleted.');
    }
}