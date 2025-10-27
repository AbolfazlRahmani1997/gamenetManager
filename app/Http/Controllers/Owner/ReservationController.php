<?php
namespace App\Http\Controllers\Owner;

use App\Models\Venue;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index(Venue $venue)
    {
        abort_if($venue->owner_id !== Auth::id(), 403);
        return $venue->reservations()
            ->with(['user:id,name,email', 'device:id,name', 'timeslot'])
            ->latest()->paginate(20);
    }
}
