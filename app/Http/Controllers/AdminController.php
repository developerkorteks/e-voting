<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Room;
use App\Models\Token;

class AdminController extends Controller
{
    /**
     * Halaman utama dashboard admin E-Voting.
     */
    public function dashboard()
    {
        $room = Room::latest()->first();

        $candidates = Candidate::orderBy('candidate_number')
            ->paginate(5, ['*'], 'candidates_page')
            ->withQueryString();

        $tokens = Token::latest()
            ->paginate(8, ['*'], 'tokens_page')
            ->withQueryString();

        $stats = [
            'total_candidates' => Candidate::count(),
            'votes_casted' => (int) Candidate::sum('votes_count'),
            'unused_tokens' => Token::where('status', 'UNUSED')->count(),
            'total_tokens' => Token::count(),
        ];

        return view('admin.dashboard', compact('room', 'candidates', 'tokens', 'stats'));
    }

    /**
     * Halaman login admin.
     */
    public function login()
    {
        return view('admin.auth.login');
    }
}
