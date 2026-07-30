<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function create(Event $event)
    {
        $categories = Category::all();

        return view('checkout.create', compact('event', 'categories'));
    }

    public function store(Request $request, Event $event)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:20',
        ]);

        $transaction = DB::transaction(function () use ($request, $event) {

            /*
            |--------------------------------------------------------------------------
            | LOCK EVENT
            |--------------------------------------------------------------------------
            | Mencegah dua customer mengambil stok terakhir secara bersamaan.
            */
            $lockedEvent = Event::where('id', $event->id)
                ->lockForUpdate()
                ->first();

            if (!$lockedEvent) {
                abort(404, 'Event tidak ditemukan.');
            }

            /*
            |--------------------------------------------------------------------------
            | CEK STOK
            |--------------------------------------------------------------------------
            */
            if ($lockedEvent->stock <= 0) {
                abort(400, 'Tiket sudah habis.');
            }

            /*
            |--------------------------------------------------------------------------
            | RESERVE TICKET
            |--------------------------------------------------------------------------
            | Stok langsung dikurangi ketika checkout dibuat.
            */
            $lockedEvent->decrement('stock');

            /*
            |--------------------------------------------------------------------------
            | ORDER ID
            |--------------------------------------------------------------------------
            */
            $orderId = 'ORDER-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(6));

            /*
            |--------------------------------------------------------------------------
            | RESERVE 15 MENIT
            |--------------------------------------------------------------------------
            */
            $reservedUntil = now()->addMinutes(15);

            /*
            |--------------------------------------------------------------------------
            | BUAT TRANSAKSI
            |--------------------------------------------------------------------------
            */
            return Transaction::create([
                'event_id' => $lockedEvent->id,
                'order_id' => $orderId,
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'total_price' => $lockedEvent->price,
                'status' => 'pending',
                'reserved_until' => $reservedUntil,
            ]);
        }, 5);

        /*
        |--------------------------------------------------------------------------
        | MIDTRANS CONFIG
        |--------------------------------------------------------------------------
        */
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        /*
        |--------------------------------------------------------------------------
        | MIDTRANS SNAP
        |--------------------------------------------------------------------------
        */
        $snapToken = Snap::getSnapToken([
            'transaction_details' => [
                'order_id' => $transaction->order_id,
                'gross_amount' => $transaction->total_price,
            ],

            'customer_details' => [
                'first_name' => $transaction->customer_name,
                'email' => $transaction->customer_email,
                'phone' => $transaction->customer_phone,
            ],
        ]);

        $transaction->update([
            'snap_token' => $snapToken,
        ]);

        return redirect()->route('checkout.payment', $transaction->id);
    }

    public function payment($orderId)
    {
        $transaction = Transaction::with('event')->where('id', $orderId)->firstOrFail();
        $categories = Category::all();

        return view('checkout.payment', compact('transaction', 'categories'));
    }

    public function success($orderId)
    {
        $transaction = Transaction::with('event')->where('order_id', $orderId)->firstOrFail();
        $categories = Category::all();

        return view('checkout.success', compact('transaction', 'categories'));
    }
}