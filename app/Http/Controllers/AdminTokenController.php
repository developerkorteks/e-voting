<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Token;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminTokenController extends Controller
{
    public function index()
    {
        $tokens = Token::with('room')->latest()->get();
        return view('admin.tokenindex', compact('tokens'));
    }

    public function create()
    {
        $rooms = Room::orderBy('id', 'desc')->get();
        return view('admin.tokencreate', compact('rooms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'key' => 'nullable|string|max:50|unique:tokens,key',
            'label' => 'nullable|string|max:120',
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $quantity = (int) $request->input('quantity', 1);

        if ($quantity === 1 && $request->filled('key')) {
            Token::create([
                'room_id' => $request->room_id,
                'key' => strtoupper(trim($request->key)),
                'label' => $request->label ?: 'Token Pemilih',
                'status' => 'UNUSED',
            ]);
        } else {
            $prefix = strtoupper(trim($request->input('key') ?: 'VOTE'));
            for ($i = 0; $i < $quantity; $i++) {
                do {
                    $generatedKey = $prefix . '-' . strtoupper(Str::random(6));
                } while (Token::where('key', $generatedKey)->exists());

                Token::create([
                    'room_id' => $request->room_id,
                    'key' => $generatedKey,
                    'label' => $request->label ?: 'Token Pemilih (Batch)',
                    'status' => 'UNUSED',
                ]);
            }
        }

        return redirect()->route('admin-tokens.index')->with(['success' => "{$quantity} token berhasil dibuat"]);
    }

    public function edit(string $id)
    {
        $token = Token::findOrFail($id);
        $rooms = Room::orderBy('id', 'desc')->get();
        return view('admin.tokenedit', compact('token', 'rooms'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $token = Token::findOrFail($id);

        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'key' => 'required|string|max:50|unique:tokens,key,' . $token->id,
            'label' => 'nullable|string|max:120',
            'status' => 'required|in:UNUSED,USED',
        ]);

        $token->update([
            'room_id' => $request->room_id,
            'key' => strtoupper(trim($request->key)),
            'label' => $request->label,
            'status' => $request->status,
            'used_at' => $request->status === 'UNUSED' ? null : ($token->used_at ?? now()->format('d M Y, H:i') . ' WIB'),
        ]);

        return redirect()->route('admin-tokens.index')->with(['success' => 'Data token berhasil diubah']);
    }

    public function destroy(string $id): RedirectResponse
    {
        $token = Token::findOrFail($id);
        $token->delete();

        return redirect()->route('admin-tokens.index')->with(['success' => 'Data token berhasil dihapus']);
    }
}
