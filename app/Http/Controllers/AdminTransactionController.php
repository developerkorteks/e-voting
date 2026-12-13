<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminTransactionController extends Controller
{
    public function index(Request $request)
    {
        $selectedYear = (int) $request->input('year', now()->year);

        $transactions = Room::whereNotNull('tracking_code')
            ->latest()
            ->get();

        $paidYearTransactions = $transactions->filter(function ($room) use ($selectedYear) {
            return $room->payment_status === 'PAID'
                && $room->created_at
                && (int) $room->created_at->year === $selectedYear;
        });

        $monthlyCashflow = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyCashflow[] = (int) $paidYearTransactions
                ->filter(fn($r) => (int) $r->created_at->month === $month)
                ->sum(fn($r) => $r->gateway_total_amount ?? $r->total_price);
        }

        $stats = [
            'total_paid' => (int) $transactions->where('payment_status', 'PAID')
                ->sum(fn($r) => $r->gateway_total_amount ?? $r->total_price),
            'total_pending' => (int) $transactions->where('payment_status', 'PENDING')
                ->sum(fn($r) => $r->gateway_total_amount ?? $r->total_price),
            'active_rooms' => $transactions->where('status', 'OPEN')->count(),
            'inactive_rooms' => $transactions->where('status', 'CLOSED')->count(),
        ];

        $availableYears = $transactions
            ->map(fn($r) => $r->created_at?->year)
            ->filter()
            ->push(now()->year)
            ->unique()
            ->sortDesc()
            ->values();

        return view('admin.transactionindex', compact(
            'transactions',
            'monthlyCashflow',
            'stats',
            'selectedYear',
            'availableYears'
        ));
    }

    public function toggleStatus(Room $room): RedirectResponse
    {
        $newStatus = $room->status === 'OPEN' ? 'CLOSED' : 'OPEN';
        $room->update(['status' => $newStatus]);

        return redirect()->route('admin.transactions.index')
            ->with('success', "Status room {$room->room_code} diubah menjadi {$newStatus}.");
    }
}
