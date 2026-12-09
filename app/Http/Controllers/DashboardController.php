<?php

namespace App\Http\Controllers;

use App\Enums\HousekeepingStatus;
use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use App\Models\HousekeepingTask;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $rooms = Room::with('roomType')->orderBy('number')->get();
        $occupied = $rooms->where('status', RoomStatus::Occupied)->count();

        return view('dashboard', [
            'rooms' => $rooms,
            'totalRooms' => $rooms->count(),
            'occupied' => $occupied,
            'available' => $rooms->where('status', RoomStatus::Available)->count(),
            'occupancyRate' => $rooms->count() ? round($occupied / $rooms->count() * 100) : 0,
            'arrivals' => Reservation::with(['guest', 'room.roomType'])
                ->whereDate('check_in', today())
                ->whereIn('status', [ReservationStatus::Pending, ReservationStatus::Confirmed])
                ->get(),
            'departures' => Reservation::with(['guest', 'room.roomType', 'folio'])
                ->whereDate('check_out', today())
                ->where('status', ReservationStatus::CheckedIn)
                ->get(),
            'recent' => Reservation::with(['guest', 'room.roomType', 'folio.items'])->latest()->limit(6)->get(),
            'tasks' => HousekeepingTask::with('room.roomType')
                ->where('status', HousekeepingStatus::Pending)->latest()->limit(5)->get(),
            'pendingTasks' => HousekeepingTask::where('status', HousekeepingStatus::Pending)->count(),
        ]);
    }
}