<?php

namespace App\Http\Controllers;

use App\Models\Board;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BoardController extends Controller
{
    public function index()
    {
        $boards = Auth::user()->boards()->latest()->get();
        return inertia('Boards/Index', ['boards' => $boards]);
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|string|max:255']);
        $board = Board::create([
            'title' => $request->title,
            'owner_id' => Auth::id(),
        ]);
        return redirect()->route('boards.show', $board->uuid);
    }

    public function show(string $uuid)
    {
        $board = Board::where('uuid', $uuid)->firstOrFail();
        // Semaine 1: simple page; Semaine 2: on mettra le canvas ici
        return inertia('Boards/Show', ['board' => $board]);
    }

    public function destroy(string $uuid)
    {
        $board = Board::where('uuid', $uuid)->firstOrFail();
        abort_unless($board->owner_id === Auth::id(), 403);
        $board->delete();
        return redirect()->route('boards.index');
    }
}
