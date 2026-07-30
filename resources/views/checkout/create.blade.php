 @extends('layouts.app')
 @section('title', 'Checkout - ' . $event->title)
 @section('content')
 <main class="max-w-3xl mx-auto px-6 py-20">
     <div class="mb-12">
         <a href="{{ route('events.show', $event->id) }}" class="text-indigo-600 font-bold flex items-center gap-2 mb-6">
             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
             </svg>
             Kembali ke Event
         </a>
         <h1 class="text-4xl font-extrabold">Checkout</h1>
         <p class="text-slate-500 mt-2">Lengkapi data Anda untuk mendapatkan tiket.</p>
     </div>

     @if(session('error'))
     <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-xl font-bold">
         {{ session('error') }}
     </div>
     @endif

     <div class="grid grid-cols-1 gap-8">
         <!-- Summary Card -->
         <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm">
             <h3 class="text-xl font-bold mb-6 border-b pb-4">Pesanan Anda</h3>
             <div class="flex gap-6 items-start">
                 <img src="{{ ($event->poster_path && Storage::disk('public')->exists($event->poster_path))
                  ? asset('storage/' . $event->poster_path)
                  : 'https://placehold.co/200x200' }}"
                     alt="Event" class="w-24 h-24 rounded-2xl object-cover">
                 <div>
                     <h4 class="font-extrabold text-lg">{{ $event->title }}</h4>
                     <p class="text-slate-500">{{ $event->date->format('d M Y') }} • {{ $event->location }}</p>
                     <p class="text-indigo-600 font-bold mt-2">1 x Rp {{ number_format($event->price, 0, ',', '.') }}</p>
                 </div>
             </div>
             <div class="mt-8 pt-6 border-t space-y-3">
                 <div class="flex justify-between text-slate-500">
                     <span>Harga Tiket</span>
                     <span>Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                 </div>
                 <div class="flex justify-between text-slate-500">
                     <span>Biaya Layanan</span>
                     <span>Rp 5.000</span>
                 </div>
                 <div class="flex justify-between text-2xl font-black mt-4 pt-4 border-t">
                     <span>Total Bayar</span>
                     <span class="text-indigo-600">Rp {{ number_format($event->price + 5000, 0, ',', '.') }}</span>
                 </div>
             </div>
         </div>

         <!-- Form Card -->
         <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm">
             <h3 class="text-xl font-bold mb-6 italic text-indigo-600 underline underline-offset-8">Data Pemesan</h3>
             @if(!Auth::check())

<div class="mb-6 p-6 bg-blue-50 border border-blue-200 rounded-2xl text-center">

    <h3 class="text-xl font-bold mb-2">
        Login Terlebih Dahulu
    </h3>

    <p class="text-slate-500 mb-4">
        Masuk menggunakan akun Google untuk melanjutkan pemesanan tiket.
    </p>

    <a href="{{ route('google.login') }}"
        class="inline-flex items-center gap-3 bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-xl font-bold">

        <!-- Icon Google -->
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
            viewBox="0 0 48 48">
            <path fill="#EA4335"
                d="M24 9.5c3.54 0 6.72 1.22 9.23 3.6l6.9-6.9C35.98 2.57 30.42 0 24 0 14.62 0 6.51 5.38 2.56 13.22l8.02 6.23C12.6 13.46 17.84 9.5 24 9.5z"/>
            <path fill="#4285F4"
                d="M46.1 24.55c0-1.64-.14-3.22-.4-4.75H24v9h12.45c-.54 2.92-2.2 5.4-4.68 7.08l7.3 5.68C43.75 37.1 46.1 31.4 46.1 24.55z"/>
            <path fill="#FBBC05"
                d="M10.58 28.45A14.5 14.5 0 019.5 24c0-1.55.28-3.05.78-4.45L2.26 13.22A24 24 0 000 24c0 3.87.93 7.52 2.56 10.78l8.02-6.33z"/>
            <path fill="#34A853"
                d="M24 48c6.48 0 11.92-2.14 15.9-5.82l-7.3-5.68c-2.03 1.36-4.62 2.18-8.6 2.18-6.16 0-11.4-3.96-13.42-9.95l-8.02 6.23C6.5 42.62 14.62 48 24 48z"/>
        </svg>

        Continue with Google

    </a>

</div>

@endif
             <form action="{{ route('checkout.store', $event->id) }}" method="POST" class="space-y-6">
                 @csrf
                 <div>
                     <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Nama
                         Lengkap</label>
                     <input type="text" name="customer_name" placeholder="Masukkan nama sesuai identitas"
                         class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-600 outline-none transition font-medium"
                         required value="{{ old('customer_name') }}">
                 </div>
                 <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                     <div>
                         <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Email
                             Aktif</label>
                         <input type="email" name="customer_email" placeholder="contoh@gmail.com"
                             class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-600 outline-none transition font-medium"
                             required value="{{ old('customer_email') }}">
                         <p class="text-[10px] text-slate-400 mt-2 font-bold uppercase tracking-tighter">*E-Ticket
                             akan dikirim ke email ini</p>
                     </div>
                     <div>
                         <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">No.
                             WhatsApp</label>
                         <input type="tel" name="customer_phone" placeholder="08xxxxxxx"
                             class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-600 outline-none transition font-medium"
                             required value="{{ old('customer_phone') }}">
                     </div>
                 </div>

                 <button type="submit"
                     class="w-full py-5 bg-indigo-600 text-white rounded-2xl font-black text-xl shadow-xl shadow-indigo-200 hover:bg-indigo-700 active:scale-95 transition-all">
                     Lanjut Pembayaran
                 </button>
                 <p class="text-center text-xs text-slate-400">Dengan menekan tombol di atas, Anda menyetujui Syarat
                     & Ketentuan kami.</p>
             </form>
         </div>

     </div>
 </main>
 @endsection