<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminRoomController extends Controller
{
    private function formatSchedule(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}/', $value)) {
            return Carbon::parse($value)->format('d M Y, H:i') . ' WIB';
        }

        return $value;
    }
    public function index()
    {
        $rooms = Room::withCount(['candidates', 'tokens'])->latest()->get();
        return view('admin.roomindex', compact('rooms'));
    }

    public function create()
    {
        return view('admin.roomcreate');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'room_code' => 'required|string|max:50|unique:rooms,room_code',
            'title' => 'required|string|min:5',
            'organization' => 'required|string|min:3',
            'description' => 'nullable|string',
            'status' => 'required|in:OPEN,CLOSED',
            'start_date' => 'nullable|string|max:100',
            'end_date' => 'nullable|string|max:100',
            'total_voters' => 'required|integer|min:0',
        ]);

        Room::create([
            'room_code' => strtoupper(trim($request->room_code)),
            'title' => $request->title,
            'organization' => $request->organization,
            'description' => $request->description,
            'status' => $request->status,
            'start_date' => $this->formatSchedule($request->start_date),
            'end_date' => $this->formatSchedule($request->end_date),
            'total_voters' => $request->total_voters,
        ]);

        return redirect()->route('admin-rooms.index')->with(['success' => 'Data room berhasil ditambahkan']);
    }

    public function show(string $id)
    {
        $room = Room::with(['candidates', 'tokens'])->findOrFail($id);
        return view('admin.roomshow', compact('room'));
    }

    public function edit(string $id)
    {
        $room = Room::findOrFail($id);
        return view('admin.roomedit', compact('room'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $room = Room::findOrFail($id);

        $request->validate([
            'room_code' => 'required|string|max:50|unique:rooms,room_code,' . $room->id,
            'title' => 'required|string|min:5',
            'organization' => 'required|string|min:3',
            'description' => 'nullable|string',
            'status' => 'required|in:OPEN,CLOSED',
            'start_date' => 'nullable|string|max:100',
            'end_date' => 'nullable|string|max:100',
            'total_voters' => 'required|integer|min:0',
        ]);

        $room->update([
            'room_code' => strtoupper(trim($request->room_code)),
            'title' => $request->title,
            'organization' => $request->organization,
            'description' => $request->description,
            'status' => $request->status,
            'start_date' => $this->formatSchedule($request->start_date),
            'end_date' => $this->formatSchedule($request->end_date),
            'total_voters' => $request->total_voters,
        ]);

        return redirect()->route('admin-rooms.index')->with(['success' => 'Data room berhasil diubah']);
    }

    public function destroy(string $id): RedirectResponse
    {
        $room = Room::findOrFail($id);
        $room->delete();

        return redirect()->route('admin-rooms.index')->with(['success' => 'Data room berhasil dihapus']);
    }
}
