<?php
namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\{Device, Venue};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeviceController extends Controller
{
    public function index(Venue $venue)
    {
        $this->assertOwner($venue);
        return $venue->devices()->with('games')->get();
    }

    public function store(Request $request, Venue $venue)
    {
        $this->assertOwner($venue);
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|string|max:50',
            'hourly_rate' => 'nullable|integer|min:0',
            'specs' => 'array',
            'images' => 'array'
        ]);
        return $venue->devices()->create($data);
    }

    public function update(Request $request, Device $device)
    {
        $this->assertOwner($device->venue);
        $device->update($request->only(['name','type','hourly_rate','specs','images']));
        return $device;
    }

    public function destroy(Device $device)
    {
        $this->assertOwner($device->venue);
        $device->delete();
        return response()->noContent();
    }

    private function assertOwner(Venue $venue)
    {
        if ($venue->owner_id !== Auth::id()) abort(403);
    }
}
