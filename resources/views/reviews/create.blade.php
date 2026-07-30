@extends('layouts.app')

@section('title', 'Beri Rating')

@section('content')

<main class="max-w-2xl mx-auto px-6 py-20">

    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm">

        <h1 class="text-3xl font-black mb-2">
            Beri Rating
        </h1>

        <p class="text-slate-500 mb-8">
            Bagaimana pengalaman Anda di
            <strong>{{ $event->title }}</strong>?
        </p>

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('reviews.store', $event->id) }}"
              method="POST"
              class="space-y-6">

            @csrf

            <div>
                <label class="block font-bold mb-2">
                    Email Pembelian
                </label>

                <input
                    type="email"
                    name="customer_email"
                    required
                    placeholder="Email yang digunakan saat membeli tiket"
                    class="w-full px-5 py-4 border-2 border-slate-200 rounded-2xl">
            </div>

            <div>
                <label class="block font-bold mb-3">
                    Rating
                </label>

                <select
                    name="rating"
                    required
                    class="w-full px-5 py-4 border-2 border-slate-200 rounded-2xl">

                    <option value="">Pilih Rating</option>
                    <option value="5">⭐⭐⭐⭐⭐ Sangat Baik</option>
                    <option value="4">⭐⭐⭐⭐ Baik</option>
                    <option value="3">⭐⭐⭐ Cukup</option>
                    <option value="2">⭐⭐ Kurang</option>
                    <option value="1">⭐ Sangat Kurang</option>

                </select>
            </div>

            <div>
                <label class="block font-bold mb-2">
                    Testimoni
                </label>

                <textarea
                    name="review"
                    rows="5"
                    placeholder="Ceritakan pengalaman Anda..."
                    class="w-full px-5 py-4 border-2 border-slate-200 rounded-2xl"></textarea>
            </div>

            <button
                type="submit"
                class="w-full py-4 bg-indigo-600 text-white rounded-2xl font-black">

                Kirim Rating & Review

            </button>

        </form>

    </div>

</main>

@endsection