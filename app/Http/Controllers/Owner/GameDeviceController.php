<?php
namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\{Device, Game, GameDevice};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GameDeviceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role !== 'owner') abort(403);
            return $next($request);
        });
    }

    public function index(Device $device)
    {
        $this->assertOwner($device);
        return $device->gameDevices()->with('game')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'game_id' => 'required|exists:games,id',
            'price_per_hour' => 'nullable|integer|min:0',
            'installed_version' => 'nullable|string|max:50',
            'status' => 'in:active,maintenance,disabled',
            'config' => 'array'
        ]);

        $device = Device::findOrFail($data['device_id']);
        $this->assertOwner($device);

        return GameDevice::create($data);
    }

    public function update(Request $request, GameDevice $gameDevice)
    {
        $this->assertOwner($gameDevice->device);
        $data = $request->validate([
            'price_per_hour' => 'nullable|integer|min:0',
            'installed_version' => 'nullable|string|max:50',
            'status' => 'in:active,maintenance,disabled',
            'config' => 'array'
        ]);
        $gameDevice->update($data);
        return $gameDevice;
    }

    public function destroy(GameDevice $gameDevice)
    {
        $this->assertOwner($gameDevice->device);
        $gameDevice->delete();
        return response()->noContent();
    }

    private function assertOwner(Device $device)
    {
        if ($device->venue->owner_id !== Auth::id()) abort(403, 'You are not the owner of this device');
    }
}
