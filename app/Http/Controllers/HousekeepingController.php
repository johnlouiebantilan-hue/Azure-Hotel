<?php

namespace App\Http\Controllers;

use App\Enums\HousekeepingStatus;
use App\Models\HousekeepingTask;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HousekeepingController extends Controller
{
    public function __construct(private readonly ReservationService $service) {}

    public function index(): View
    {
        return view('housekeeping.index', [
            'tasks' => HousekeepingTask::with('room.roomType')
                ->orderByRaw('status = ? desc', [HousekeepingStatus::Pending->value])
                ->latest()
                ->paginate(20),
        ]);
    }

    public function complete(HousekeepingTask $task): RedirectResponse
    {
        $this->service->completeHousekeeping($task);

        return back()->with('success', 'Room cleaned and marked available.');
    }
}