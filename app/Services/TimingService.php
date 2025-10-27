<?php
namespace App\Services;

use App\Models\{Device, DeviceSetting, DeviceClosure, Timeslot, FreeSlice};
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TimingService
{
    /**
     * تنظیم یا به‌روزرسانی ساعت کاری دستگاه
     */
    public function upsertSetting(Device $device, array $data): DeviceSetting
    {
        $this->assertOwner($device);

        $validated = validator($data, [
            'open_time' => 'required|date_format:H:i',
            'close_time' => 'required|date_format:H:i|after:open_time',
            'duration_minutes' => 'required|integer|min:15|max:360',
            'auto_generate' => 'boolean'
        ])->validate();

        return tap($device->setting()->updateOrCreate([], $validated))->refresh();
    }

    /**
     * اضافه کردن یا ویرایش تعطیلی دستگاه
     */
    public function setClosure(Device $device, string $date, ?string $reason = null): DeviceClosure
    {
        $this->assertOwner($device);

        return $device->closures()->updateOrCreate(['date' => $date], [
            'reason' => $reason,
        ]);
    }

    /**
     * حذف تعطیلی
     */
    public function removeClosure(Device $device, string $date): void
    {
        $this->assertOwner($device);
        $device->closures()->whereDate('date', $date)->delete();
    }

    public function generateForDate(Device $device, string $date): array
    {
        $this->assertOwner($device);
        $setting = $device->setting;

        if (!$setting || !$setting->auto_generate) {
            return ['timeslots' => 0, 'freeslices' => 0];
        }

        // اگر روز تعطیل است برگرد
        if ($device->closures()->whereDate('date', $date)->exists()) {
            return ['timeslots' => 0, 'freeslices' => 0];
        }

        $open = Carbon::parse("$date {$setting->open_time}");
        $close = Carbon::parse("$date {$setting->close_time}");
        $duration = $setting->duration_minutes;

        $createdSlots = $this->generateTimeSlots($device, $open, $close, $duration);
        $createdSlices = $this->generateFreeSlices($device, $open, $close, 30);

        return ['timeslots' => $createdSlots, 'freeslices' => $createdSlices];
    }

    /**
     * تولید تایم‌اسلات‌ها برای بازه تاریخی
     */
    public function generateForRange(Device $device, string $startDate, string $endDate): array
    {
        $this->assertOwner($device);
        $period = CarbonPeriod::create($startDate, $endDate);
        $totalSlots = 0;
        $totalSlices = 0;

        foreach ($period as $day) {
            $result = $this->generateForDate($device, $day->toDateString());
            $totalSlots += $result['timeslots'];
            $totalSlices += $result['freeslices'];
        }

        return ['timeslots' => $totalSlots, 'freeslices' => $totalSlices];
    }

    /**
     * بلاک کردن یک اسلات
     */
    public function blockTimeslot(int $timeslotId): void
    {
        DB::transaction(function () use ($timeslotId) {
            $slot = Timeslot::lockForUpdate()->findOrFail($timeslotId);
            $this->assertOwner($slot->device);

            if ($slot->status === 'reserved') {
                abort(422, 'Cannot block reserved slot');
            }

            $slot->update(['status' => 'blocked']);
        });
    }

    /**
     * آزادسازی یک اسلات بلاک‌شده
     */
    public function unblockTimeslot(int $timeslotId): void
    {
        DB::transaction(function () use ($timeslotId) {
            $slot = Timeslot::lockForUpdate()->findOrFail($timeslotId);
            $this->assertOwner($slot->device);

            if ($slot->status === 'blocked') {
                $slot->update(['status' => 'available']);
            }
        });
    }

    /**
     * ساخت تایم‌اسلات‌ها (بازه‌های رزرو)
     */
    private function generateTimeSlots(Device $device, Carbon $open, Carbon $close, int $duration): int
    {
        $existing = $device->timeslots()
            ->whereBetween('start_at', [$open, $close])
            ->pluck('start_at')
            ->map(fn($t) => Carbon::parse($t)->toDateTimeString())
            ->toArray();

        $existingSet = array_flip($existing);
        $slotsToInsert = [];

        for ($start = $open->copy(); $start->lt($close); $start->addMinutes($duration)) {
            $end = $start->copy()->addMinutes($duration);
            if ($end->gt($close)) break;
            $key = $start->toDateTimeString();
            if (!isset($existingSet[$key])) {
                $slotsToInsert[] = [
                    'device_id' => $device->id,
                    'start_at' => $start->toDateTimeString(),
                    'end_at' => $end->toDateTimeString(),
                    'status' => 'available',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        if ($slotsToInsert) {
            Timeslot::insert($slotsToInsert);
        }

        return count($slotsToInsert);
    }

    /**
     * ساخت FreeSliceها (هر نیم‌ساعت)
     */
    private function generateFreeSlices(Device $device, Carbon $open, Carbon $close, int $interval = 30): int
    {
        $existing = $device->freeSlices()
            ->whereBetween('start_at', [$open, $close])
            ->pluck('start_at')
            ->map(fn($t) => Carbon::parse($t)->toDateTimeString())
            ->toArray();

        $existingSet = array_flip($existing);
        $slicesToInsert = [];

        for ($start = $open->copy(); $start->lt($close); $start->addMinutes($interval)) {
            $end = $start->copy()->addMinutes($interval);
            if ($end->gt($close)) break;
            $key = $start->toDateTimeString();
            if (!isset($existingSet[$key])) {
                $slicesToInsert[] = [
                    'device_id' => $device->id,
                    'date' => $start->toDateString(),
                    'start_at' => $start->toDateTimeString(),
                    'end_at' => $end->toDateTimeString(),
                    'status' => 'available',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        if ($slicesToInsert) {
            FreeSlice::insert($slicesToInsert);
        }

        return count($slicesToInsert);
    }
    private function assertOwner(Device $device): void
    {
        if ($device->venue->owner_id !== Auth::id()) {
            abort(403, 'Forbidden: not your device');
        }
    }
}
