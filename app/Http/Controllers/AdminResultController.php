<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Room;
use App\Models\Token;

class AdminResultController extends Controller
{
    public function index()
    {
        $room = Room::latest()->first();
        $candidates = Candidate::orderBy('candidate_number')->get();
        $totalVotes = $candidates->sum('votes_count');
        $usedTokens = Token::where('status', 'USED')->latest('updated_at')->get();

        return view('admin.resultchart', compact('room', 'candidates', 'totalVotes', 'usedTokens'));
    }
}
