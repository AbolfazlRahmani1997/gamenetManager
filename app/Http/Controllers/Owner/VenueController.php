<?php
namespace App\Http\Controllers\Owner;

use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class VenueController extends Controller
{
    public function index()
    {

        return Venue::where('owner_id', 1)->withCount('devices')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'address' => 'required|string',
            'city' => 'required|string',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'phone' => 'nullable|string',
        ]);
        $data['owner_id'] = Auth::id();
        return Venue::create($data);
    }

    public function update(Request $request, Venue $venue)
    {
        $this->assertOwner($venue);
        $venue->update($request->only(['name','address','city','lat','lng','phone']));
        return $venue;
    }

    private function assertOwner(Venue $venue)
    {
        if ($venue->owner_id !== Auth::id()) abort(403);
    }
}
