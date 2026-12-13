<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminCandidateController extends Controller
{
    public function index()
    {
        $candidates = Candidate::with('room')->latest()->get();
        return view('admin.candidateindex', compact('candidates'));
    }

    public function create()
    {
        $rooms = Room::orderBy('id', 'desc')->get();
        return view('admin.candidatecreate', compact('rooms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'candidate_number' => 'required|string|max:10',
            'chairman' => 'required|string|min:3',
            'vice_chairman' => 'required|string|min:3',
            'faculty' => 'required|string|min:3',
            'tagline' => 'required|string|min:5',
            'photo' => 'required|image|mimes:jpeg,jpg,png,webp|max:2048',
            'vision' => 'required|string|min:10',
            'missions' => 'required|string|min:10',
        ]);

        $photo = $request->file('photo');
        $filename = $photo->hashName();
        $photo->storeAs('candidates', $filename, 'public');

        Candidate::create([
            'room_id' => $request->room_id,
            'candidate_number' => $request->candidate_number,
            'chairman' => $request->chairman,
            'vice_chairman' => $request->vice_chairman,
            'faculty' => $request->faculty,
            'tagline' => $request->tagline,
            'photo' => 'storage/candidates/' . $filename,
            'vision' => $request->vision,
            'missions' => $request->missions,
            'votes_count' => 0,
        ]);

        return redirect()->route('admin-candidates.index')->with(['success' => 'Data paslon berhasil ditambahkan']);
    }

    public function show(string $id)
    {
        $candidate = Candidate::with('room')->findOrFail($id);
        return view('admin.candidateshow', compact('candidate'));
    }

    public function edit(string $id)
    {
        $candidate = Candidate::findOrFail($id);
        $rooms = Room::orderBy('id', 'desc')->get();
        return view('admin.candidateedit', compact('candidate', 'rooms'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'candidate_number' => 'required|string|max:10',
            'chairman' => 'required|string|min:3',
            'vice_chairman' => 'required|string|min:3',
            'faculty' => 'required|string|min:3',
            'tagline' => 'required|string|min:5',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'vision' => 'required|string|min:10',
            'missions' => 'required|string|min:10',
        ]);

        $candidate = Candidate::findOrFail($id);

        $data = [
            'room_id' => $request->room_id,
            'candidate_number' => $request->candidate_number,
            'chairman' => $request->chairman,
            'vice_chairman' => $request->vice_chairman,
            'faculty' => $request->faculty,
            'tagline' => $request->tagline,
            'vision' => $request->vision,
            'missions' => $request->missions,
        ];

        if ($request->hasFile('photo')) {
            $oldPhoto = $candidate->photo;

            $photo = $request->file('photo');
            $filename = $photo->hashName();
            $photo->storeAs('candidates', $filename, 'public');
            $data['photo'] = 'storage/candidates/' . $filename;

            if ($oldPhoto && str_starts_with($oldPhoto, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $oldPhoto));
            }
        }

        $candidate->update($data);

        return redirect()->route('admin-candidates.index')->with(['success' => 'Data paslon berhasil diubah']);
    }

    public function destroy(string $id): RedirectResponse
    {
        $candidate = Candidate::findOrFail($id);

        if ($candidate->photo && str_starts_with($candidate->photo, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $candidate->photo));
        }

        $candidate->delete();

        return redirect()->route('admin-candidates.index')->with(['success' => 'Data paslon berhasil dihapus']);
    }
}
