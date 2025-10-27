<?php

namespace App\Http\Controllers\Publics;

use App\Http\Controllers\Controller;
use App\Models\{FreeSlice, Device, Venue};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FreeSliceController extends Controller
{
    public function index(Request $request, $device_id)
    {

        $data = $request->validate([
            'date' => 'required|date_format:Y-m-d',
            'status' => 'nullable|in:available,reserved,blocked',
        ]);

        $status = $data['status'] ?? 'available';

        $slices = \App\Models\FreeSlice::
        where('device_id', $device_id)
            ->whereDate('date', $data['date'])
            ->where('status', $status)
            ->orderBy('start_at')
            ->get();

        return response()->json([
            'device_id' => $device_id,
            'date' => $data['date'],
            'status' => $status,
            'count' => $slices->count(),
            'data' => $slices,
        ]);
    }


    /**
     * ادغام اسلایس‌های پشت‌سرهم (۳۰ دقیقه‌ای) بر اساس device_id و پیوستگی زمانی.
     * خروجی: آرایه‌ای از بازه‌های طولانی‌تر {device_id, start_at, end_at, slices_count}
     */
    private function mergeContinuousSlices($slices): array
    {
        $out = [];
        $current = null;

        foreach ($slices as $s) {
            // شروع یک بازه جدید
            if ($current === null) {
                $current = [
                    'device_id' => $s->device_id,
                    'venue_id' => $s->device->venue_id ?? null,
                    'device_name' => $s->device->name ?? null,
                    'venue_name' => $s->device->venue->name ?? null,
                    'city' => $s->device->venue->city ?? null,
                    'status' => $s->status,
                    'start_at' => $s->start_at->toDateTimeString(),
                    'end_at' => $s->end_at->toDateTimeString(),
                    'slices_count' => 1,
                ];
                continue;
            }

            // اگر همین دستگاه و انتهای قبلی برابر با شروع فعلی است → ادغام
            if ($current['device_id'] === $s->device_id
                && $current['end_at'] === $s->start_at->toDateTimeString()
                && $current['status'] === $s->status) {

                $current['end_at'] = $s->end_at->toDateTimeString();
                $current['slices_count'] += 1;
            } else {
                $out[] = $current;
                $current = [
                    'device_id' => $s->device_id,
                    'venue_id' => $s->device->venue_id ?? null,
                    'device_name' => $s->device->name ?? null,
                    'venue_name' => $s->device->venue->name ?? null,
                    'city' => $s->device->venue->city ?? null,
                    'status' => $s->status,
                    'start_at' => $s->start_at->toDateTimeString(),
                    'end_at' => $s->end_at->toDateTimeString(),
                    'slices_count' => 1,
                ];
            }
        }

        if ($current !== null) {
            $out[] = $current;
        }

        return $out;
    }
}
