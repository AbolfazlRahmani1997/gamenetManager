<?php
namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role !== 'owner') abort(403);
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = Game::query();

        if ($search = $request->get('search')) {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($platform = $request->get('platform')) {
            $query->where('platform', $platform);
        }

        return $query->orderBy('title')->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:100',
            'genre' => 'nullable|string|max:50',
            'platform' => 'nullable|string|max:50',
            'publisher' => 'nullable|string|max:100',
            'release_year' => 'nullable|integer',
            'cover_image' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        return response()->json(Game::create($data), 201);
    }
}
