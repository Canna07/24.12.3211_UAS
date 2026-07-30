<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Transaction;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Total pendapatan dari transaksi berhasil
        $totalRevenue = Transaction::whereIn('status', [
            'settlement',
            'success'
        ])->sum('total_price');

        // Jumlah tiket terjual
        $ticketsSold = Transaction::whereIn('status', [
            'settlement',
            'success'
        ])->count();

        // Jumlah event aktif/mendatang
        $activeEvents = Event::where('date', '>=', now())->count();

        // Jumlah transaksi pending
        $pendingOrders = Transaction::where('status', 'pending')->count();

        // 5 transaksi terbaru
        $recentTransactions = Transaction::with('event')
            ->latest()
            ->take(5)
            ->get();

        // ==========================================
        // GRAFIK PERTUMBUHAN PENGGUNA
        // ==========================================

        $users = User::selectRaw(
            'MONTH(created_at) as month, COUNT(*) as total'
        )
            ->whereYear('created_at', now()->year)
            ->groupByRaw('MONTH(created_at)')
            ->orderByRaw('MONTH(created_at)')
            ->get();

        $userLabels = [];
        $userData = [];

        foreach ($users as $user) {
            $userLabels[] = date(
                'F',
                mktime(0, 0, 0, $user->month, 1)
            );

            $userData[] = $user->total;
        }

        // ==========================================
        // GRAFIK PERTUMBUHAN EVENT
        // ==========================================

        $events = Event::selectRaw(
            'MONTH(created_at) as month, COUNT(*) as total'
        )
            ->whereYear('created_at', now()->year)
            ->groupByRaw('MONTH(created_at)')
            ->orderByRaw('MONTH(created_at)')
            ->get();

        $eventLabels = [];
        $eventData = [];

        foreach ($events as $event) {
            $eventLabels[] = date(
                'F',
                mktime(0, 0, 0, $event->month, 1)
            );

            $eventData[] = $event->total;
        }

        return view('admin.dashboard', compact(
            'totalRevenue',
            'ticketsSold',
            'activeEvents',
            'pendingOrders',
            'recentTransactions',
            'userLabels',
            'userData',
            'eventLabels',
            'eventData'
        ));
    }
}