<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\{
    User,
    Venue,
    Device,
    Game,
    GameDevice,
    DeviceSetting,
    Timeslot,
    FreeSlice
};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1️⃣ ساخت owner
        $owner = User::factory()->create([
            'name' => 'Test Owner',
            'email' => 'owner@example.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        // 2️⃣ ساخت یک Venue
        $venue = Venue::create([
            'owner_id' => $owner->id,
            'name' => 'GameNet CityCenter',
            'address' => 'Tehran, Vanak Sq',
            'city' => 'Tehran',
            'lat' => 35.7513,
            'lng' => 51.4101,
            'phone' => '09120000000',
            'verified' => true,
        ]);

        // 3️⃣ ساخت چند Device
        $devices = collect([
            ['name' => 'PS5-A', 'type' => 'PS5', 'hourly_rate' => 180000],
            ['name' => 'PS5-B', 'type' => 'PS5', 'hourly_rate' => 170000],
            ['name' => 'Gaming-PC-1', 'type' => 'PC', 'hourly_rate' => 150000],
        ])->map(fn ($d) => $venue->devices()->create($d));

        // 4️⃣ ساخت چند Game
        $games = collect([
            ['title' => 'FIFA 25', 'genre' => 'Sports', 'platform' => 'PS5', 'release_year' => 2025],
            ['title' => 'Mortal Kombat 12', 'genre' => 'Fighting', 'platform' => 'PS5', 'release_year' => 2024],
            ['title' => 'Call of Duty MW3', 'genre' => 'Shooter', 'platform' => 'PC', 'release_year' => 2023],
        ])->map(fn ($g) => Game::create($g));

        // 5️⃣ اتصال بازی‌ها به دستگاه‌ها (GameDevice)
        foreach ($devices as $device) {
            foreach ($games as $game) {
                GameDevice::create([
                    'device_id' => $device->id,
                    'game_id' => $game->id,
                    'price_per_hour' => $device->hourly_rate + rand(-20000, 20000),
                    'installed_version' => 'v1.0.' . rand(1, 9),
                    'status' => 'active',
                ]);
            }
        }

        // 6️⃣ تنظیم ساعت کاری برای هر Device
        foreach ($devices as $device) {
            $setting = DeviceSetting::create([
                'device_id' => $device->id,
                'open_time' => '10:00',
                'close_time' => '23:00',
                'duration_minutes' => 60,
                'auto_generate' => true,
            ]);

            // 7️⃣ ساخت تایم‌اسلات و FreeSlice برای امروز
            $this->generateTimeslotsAndSlices($device, $setting);
        }

        $this->command->info('✅ Seeder executed successfully. Owner: owner@example.com / password');
    }

    private function generateTimeslotsAndSlices(Device $device, DeviceSetting $setting)
    {
        $date = Carbon::now()->toDateString();
        $open = Carbon::parse("$date {$setting->open_time}");
        $close = Carbon::parse("$date {$setting->close_time}");
        $duration = $setting->duration_minutes;

        // تایم‌اسلات‌ها
        for ($start = $open->copy(); $start->lt($close); $start->addMinutes($duration)) {
            $end = $start->copy()->addMinutes($duration);
            if ($end->gt($close)) break;

            Timeslot::create([
                'device_id' => $device->id,
                'start_at' => $start,
                'end_at' => $end,
                'status' => 'available',
            ]);
        }

        // فری‌اسلایس‌ها (هر ۳۰ دقیقه)
        for ($start = $open->copy(); $start->lt($close); $start->addMinutes(30)) {
            $end = $start->copy()->addMinutes(30);
            if ($end->gt($close)) break;

            FreeSlice::create([
                'device_id' => $device->id,
                'date' => $date,
                'start_at' => $start,
                'end_at' => $end,
                'status' => 'available',
            ]);
        }
    }
}
