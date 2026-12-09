<?php

namespace Database\Seeders;

use App\Enums\HousekeepingStatus;
use App\Enums\RoomStatus;
use App\Models\Guest;
use App\Models\HousekeepingTask;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\ReservationService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            'standard' => RoomType::create(['name' => 'Azure Standard', 'description' => 'Cozy room with garden view.', 'rate' => 2500, 'capacity' => 2]),
            'deluxe' => RoomType::create(['name' => 'Ocean Deluxe', 'description' => 'Spacious room with ocean-facing balcony.', 'rate' => 4200, 'capacity' => 3]),
            'suite' => RoomType::create(['name' => 'Executive Suite', 'description' => 'Premium suite with living area and panoramic view.', 'rate' => 7500, 'capacity' => 4]),
        ];

        $layout = [
            ['standard', 1, ['101', '102', '103', '104']],
            ['deluxe', 2, ['201', '202', '203', '204']],
            ['suite', 3, ['301', '302']],
        ];

        foreach ($layout as [$type, $floor, $numbers]) {
            foreach ($numbers as $number) {
                Room::create([
                    'room_type_id' => $types[$type]->id,
                    'number' => $number,
                    'floor' => $floor,
                    'status' => RoomStatus::Available,
                ]);
            }
        }

        $rooms = Room::pluck('id', 'number');

        Room::whereKey($rooms['104'])->update(['status' => RoomStatus::Maintenance]);
        Room::whereKey($rooms['103'])->update(['status' => RoomStatus::Cleaning]);
        HousekeepingTask::create(['room_id' => $rooms['103'], 'status' => HousekeepingStatus::Pending]);

        $guests = collect([
            ['Juan Dela Cruz', '0917 123 4567', 'PH-DL-0001'],
            ['Maria Santos', '0918 234 5678', 'PH-PP-0002'],
            ['Jose Ramirez', '0919 345 6789', 'PH-DL-0003'],
            ['Ana Reyes', '0920 456 7890', 'PH-UM-0004'],
            ['Carlos Mendoza', '0921 567 8901', 'PH-DL-0005'],
        ])->map(fn ($g) => Guest::create(['name' => $g[0], 'contact' => $g[1], 'id_number' => $g[2]]));

        $service = app(ReservationService::class);
        $day = fn (int $offset) => today()->addDays($offset)->toDateString();

        $departing = $service->create(['guest_id' => $guests[0]->id, 'room_id' => $rooms['101'], 'check_in' => $day(-2), 'check_out' => $day(0), 'guests' => 2]);
        $service->checkIn($service->confirm($departing));

        $inHouse = $service->create(['guest_id' => $guests[1]->id, 'room_id' => $rooms['201'], 'check_in' => $day(-1), 'check_out' => $day(3), 'guests' => 3]);
        $service->checkIn($service->confirm($inHouse));

        $service->confirm($service->create(['guest_id' => $guests[2]->id, 'room_id' => $rooms['202'], 'check_in' => $day(0), 'check_out' => $day(2), 'guests' => 2]));
        $service->confirm($service->create(['guest_id' => $guests[3]->id, 'room_id' => $rooms['301'], 'check_in' => $day(5), 'check_out' => $day(8), 'guests' => 2]));
        $service->create(['guest_id' => $guests[4]->id, 'room_id' => $rooms['102'], 'check_in' => $day(1), 'check_out' => $day(3), 'guests' => 1]);
    }
}