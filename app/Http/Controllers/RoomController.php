<?php

namespace App\Http\Controllers;

use App\Enums\RoomStatus;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $rooms = Room::with('roomType')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->room_type_id, fn ($q, $t) => $q->where('room_type_id', $t))
            ->orderBy('floor')->orderBy('number')
            ->paginate(20)->withQueryString();

        return view('rooms.index', [
            'rooms' => $rooms,
            'roomTypes' => RoomType::all(),
            'statuses' => RoomStatus::cases(),
        ]);
    }

    public function create(): View
    {
        return view('rooms.create', ['roomTypes' => RoomType::all(), 'statuses' => RoomStatus::cases()]);
    }

    public function store(StoreRoomRequest $request): RedirectResponse
    {
        Room::create($this->payload($request));

        return redirect()->route('rooms.index')->with('success', 'Room created.');
    }

    public function show(Room $room): View
    {
        return view('rooms.show', [
            'room' => $room->load(['roomType', 'reservations' => fn ($q) => $q->with('guest')->latest('check_in')->limit(10)]),
        ]);
    }

    public function edit(Room $room): View
    {
        return view('rooms.edit', ['room' => $room, 'roomTypes' => RoomType::all(), 'statuses' => RoomStatus::cases()]);
    }

    public function update(UpdateRoomRequest $request, Room $room): RedirectResponse
    {
        $room->update($this->payload($request, $room));

        return redirect()->route('rooms.index')->with('success', 'Room updated.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        if ($room->reservations()->exists()) {
            return back()->withErrors(['room' => 'Room has reservation history and cannot be deleted.']);
        }

        if ($room->image) {
            Storage::disk('public')->delete($room->image);
        }

        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Room deleted.');
    }

    private function payload(Request $request, ?Room $room = null): array
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            if ($room?->image) {
                Storage::disk('public')->delete($room->image);
            }
            $data['image'] = $request->file('image')->store('rooms', 'public');
        }

        return $data;
    }
}