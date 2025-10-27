<?php
namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\{Device, Venue};
use App\Services\TimingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TimingController extends Controller
{
    public function __construct(private TimingService $timing)
    {
        $this->middleware('auth:sanctum');
    }

    private function assertOwner(Device $device)
    {
        if ($device->venue->owner_id !== Auth::id()) abort(403);
    }

    public function setSchedule(Request $request, Device $device)
    {
        $this->assertOwner($device);
        $data = $request->validate([
            'open_time' => 'required|date_format:H:i',
            'close_time' => 'required|date_format:H:i|after:open_time',
            'duration_minutes' => 'required|integer|min:15|max:360',
            'auto_generate' => 'boolean'
        ]);
        return response()->json($this->timing->upsertSetting($device, $data));
    }

    public function addClosure(Request $request, Device $device)
    {
        $this->assertOwner($device);
        $data = $request->validate([
            'date' => 'required|date_format:Y-m-d',
            'reason' => 'nullable|string|max:200'
        ]);
        return response()->json($this->timing->setClosure($device, $data['date'], $data['reason'] ?? null));
    }

    public function removeClosure(Request $request, Device $device)
    {
        $this->assertOwner($device);
        $data = $request->validate(['date' => 'required|date_format:Y-m-d']);
        $this->timing->removeClosure($device, $data['date']);
        return response()->noContent();
    }

    public function generate(Request $request, Device $device)
    {
        $this->assertOwner($device);
        $request->validate([
            'date' => 'nullable|date_format:Y-m-d',
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
        ]);

        if ($date = $request->input('date')) {
            $created = $this->timing->generateForDate($device, $date);
            return ['created' => $created, 'scope' => 'one-day'];
        }

        $start = $request->input('start_date');
        $end = $request->input('end_date');
        if ($start && $end) {
            $created = $this->timing->generateForRange($device, $start, $end);
            return ['created' => $created, 'scope' => 'range'];
        }

        return response()->json(['message'=>'Provide date or start_date & end_date'], 422);
    }
}
