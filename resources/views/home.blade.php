@extends('layouts.app')

@section('title', 'TitipPrint - Solusi Cetak Terpercaya')

@section('content')
<!-- NAVBAR -->
<nav class="bg-white border-b border-border sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <svg width="28" height="28" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="40" height="40" rx="8" fill="#1B3A5C"/>
                <path d="M10 14h20v2H10z" fill="#E8772E"/>
                <path d="M12 18h16v10H12z" fill="white" fill-opacity="0.9"/>
                <path d="M14 22h12v2H14z" fill="#E8772E" fill-opacity="0.5"/>
                <path d="M14 26h8v1H14z" fill="#E8772E" fill-opacity="0.3"/>
                <circle cx="26" cy="12" r="3" fill="#E8772E"/>
                <path d="M25 10l3 2-3 2z" fill="white"/>
            </svg>
            <span class="text-primary font-bold text-lg">titiprint</span>
        </a>
        <div class="hidden md:flex items-center gap-8">
            <a href="#layanan" class="text-sm text-text-muted hover:text-primary transition-colors font-medium">Layanan</a>
            <a href="#testimoni" class="text-sm text-text-muted hover:text-primary transition-colors font-medium">Testimoni</a>
            <a href="#harga" class="text-sm text-text-muted hover:text-primary transition-colors font-medium">Harga</a>
            <a href="{{ route('order') }}" class="bg-primary text-white px-5 py-2 rounded-lg text-sm font-semibold hover:bg-primary-dark transition-colors">Order Sekarang</a>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="bg-white">
    <div class="max-w-7xl mx-auto px-6 py-16 md:py-20">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div>
                <div class="inline-flex items-center gap-2 bg-blue-50 text-primary px-4 py-1.5 rounded-full text-xs font-semibold mb-6">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    Terbaik untuk Mahasiswa di Malang
                </div>

                <h1 class="text-5xl md:text-[56px] font-extrabold text-text leading-tight mb-5">
                    Solusi Cetak<br>Terpercaya
                </h1>

                <p class="text-text-muted text-base leading-relaxed mb-8 max-w-lg">
                    Cetak tugas, skripsi, dan dokumen profesional tanpa antri. Kualitas premium, harga mahasiswa, dan bisa diantar langsung untuk seluruh area Malang.
                </p>

                <div class="flex items-center gap-3 mb-8">
                    <a href="{{ route('order') }}" class="inline-flex items-center gap-2 bg-secondary text-white px-7 py-3.5 rounded-xl text-sm font-bold hover:bg-secondary-dark transition-all shadow-lg shadow-secondary/20">
                        Start Printing
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    </a>
                    <a href="#harga" class="inline-flex items-center gap-2 border-2 border-border text-text px-7 py-3.5 rounded-xl text-sm font-bold hover:bg-gray-50 transition-all">
                        Lihat Pricelist
                    </a>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex -space-x-2">
                        <img src="{{ asset('images/avatar-budi.png') }}" alt="User" class="w-8 h-8 rounded-full border-2 border-white object-cover">
                        <img src="{{ asset('images/avatar-siti.png') }}" alt="User" class="w-8 h-8 rounded-full border-2 border-white object-cover">
                        <img src="{{ asset('images/avatar-ryan.png') }}" alt="User" class="w-8 h-8 rounded-full border-2 border-white object-cover">
                    </div>
                    <div class="flex items-center gap-1 text-sm text-text-muted">
                        <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span class="font-semibold">5,000+</span> Students trust us di Malang
                    </div>
                </div>
            </div>

            <!-- Right Image -->
            <div class="relative">
                <img src="{{ asset('images/hero-image.png') }}" alt="Professional Printing Service" class="w-full rounded-2xl shadow-2xl">
                <!-- Floating Badge -->
                <div class="absolute -bottom-4 -left-4 bg-white rounded-xl shadow-lg px-4 py-3 flex items-center gap-3">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-text">Cepat & Tepat</p>
                        <p class="text-xs text-text-muted">selesai dalam 2 jam</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- LAYANAN SECTION -->
<section id="layanan" class="py-20 bg-bg">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <h2 class="text-3xl md:text-4xl font-extrabold text-text mb-3">Layanan Cetak Lengkap</h2>
            <p class="text-text-muted max-w-xl mx-auto">Kami menyediakan berbagai kebutuhan printing dan cetak mulai dari berkas sederhana hingga skala besar dengan standar kualitas profesional.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Service 1: B&W / Color Printing -->
            <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow col-span-1 md:col-span-1">
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-text text-lg">B&W / Color Printing</h3>
                    </div>
                </div>
                <p class="text-sm text-text-muted mb-4">Cetak dokumen A4/F4, A4 Paper, hingga Poster/Paper dengan kualitas premium tinggi. Cocok untuk tugas kuliah dan portofolio maupun proyek skripsi &amp; lebih.</p>
                <div class="flex items-center gap-2 text-xs text-text-muted mb-2">
                    <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    Laser Print &amp; Ink Jet printer
                </div>
                <div class="flex items-center gap-2 text-xs text-text-muted">
                    <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    Tersedia berbagai pilihan gramasi kertas
                </div>
            </div>

            <!-- Service 2: Printer Image Card -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                <img src="{{ asset('images/printing-service.png') }}" alt="Printing Service" class="w-full h-48 object-cover">
                <div class="p-4">
                    <p class="text-xs text-text-muted">Printer profesional kami siap mencetak dokumen Anda dengan kualitas terbaik.</p>
                </div>
            </div>

            <!-- Service 3: Binding & Finishing -->
            <div class="bg-primary rounded-2xl p-6 text-white shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg">Binding & Finishing</h3>
                    </div>
                </div>
                <p class="text-sm text-white/80 mb-6">Soft binding, hard cover, dan jilid kawat dengan finishing rapi dan profesional.</p>
                <div class="mt-auto">
                    <p class="text-xs text-white/60 mb-1">Start from</p>
                    <p class="text-2xl font-bold">Rp 5.000</p>
                </div>
            </div>
        </div>

        <!-- Second Row -->
        <div class="grid md:grid-cols-3 gap-6 mt-6">
            <!-- Service 4: Document Scanning -->
            <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="font-bold text-text mb-2">Document Scanning</h3>
                <p class="text-sm text-text-muted">Digitalisasi dokumen menjadi PDF/JPEG kualitas tinggi.</p>
            </div>

            <!-- Service 5: Cek Harga Langsung -->
            <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow" id="harga">
                <h3 class="font-bold text-text text-lg mb-2">Cek Harga Langsung</h3>
                <p class="text-sm text-text-muted mb-4">Ga usaha Mau tanya-tanya soal estimasi harga cetak? Semua info tersedia secara real-time lewat kalkulator otomatis kami.</p>
                <a href="{{ route('order') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-secondary hover:text-secondary-dark transition-colors border border-secondary rounded-lg px-4 py-2">
                    Buka Price Calc
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <!-- Service 6: Calculator Icon -->
            <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow flex items-center justify-center">
                <div class="w-20 h-20 bg-gray-100 rounded-2xl flex items-center justify-center">
                    <svg class="w-10 h-10 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONI SECTION -->
<section id="testimoni" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-start justify-between mb-12">
            <div>
                <h2 class="text-3xl md:text-4xl font-extrabold text-text mb-2">Apa Kata Mereka?</h2>
                <p class="text-text-muted text-sm">Ribuan mahasiswa UB, UPI, dan UPM sudah mempercayakan dokumen mereka ke TitipPrint.</p>
            </div>
            <div class="text-right">
                <div class="flex items-center gap-1 mb-1">
                    <span class="text-3xl font-bold text-text">4.9</span>
                    <div class="flex text-yellow-400">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                </div>
                <p class="text-xs text-text-muted">1,200+ Reviews</p>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Testimoni 1 -->
            <div class="bg-bg rounded-2xl p-6">
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ asset('images/avatar-budi.png') }}" alt="Budi Santoso" class="w-10 h-10 rounded-full object-cover">
                    <div>
                        <p class="font-semibold text-sm text-text">Budi Santoso</p>
                        <p class="text-xs text-text-muted">Mahasiswa UB - Malang</p>
                    </div>
                </div>
                <p class="text-sm text-text-muted leading-relaxed">"Print skripsi aku jadi gampang banget. Nggak perlu antri di kampus, tinggal kirim file terus bayar. Pengirimannya juga cepet!"</p>
            </div>

            <!-- Testimoni 2 -->
            <div class="bg-bg rounded-2xl p-6">
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ asset('images/avatar-siti.png') }}" alt="Siti Aminah" class="w-10 h-10 rounded-full object-cover">
                    <div>
                        <p class="font-semibold text-sm text-text">Siti Aminah</p>
                        <p class="text-xs text-text-muted">Freelancer Designer</p>
                    </div>
                </div>
                <p class="text-sm text-text-muted leading-relaxed">"Biasa kunci portfolio di TitipPrint. Warnanya akurat dan hasilnya sangat membantu. Sangat recommended!"</p>
            </div>

            <!-- Testimoni 3 -->
            <div class="bg-bg rounded-2xl p-6">
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ asset('images/avatar-ryan.png') }}" alt="Ryan Wijaya" class="w-10 h-10 rounded-full object-cover">
                    <div>
                        <p class="font-semibold text-sm text-text">Ryan Wijaya</p>
                        <p class="text-xs text-text-muted">Mahasiswa UPI - Malang</p>
                    </div>
                </div>
                <p class="text-sm text-text-muted leading-relaxed">"Fitur upload file nya memang gampang banget dipakai. Tinggal upload, bayar, terus tinggal ambil!"</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="py-20 bg-primary">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-4">Siap untuk Cetak Sekarang?</h2>
        <p class="text-white/70 mb-8 max-w-lg mx-auto">Upload dokumenmu, pilih pengaturan cetak, dan biarkan kami yang bekerja. Berkualitas, Cepat, dan Terpercaya.</p>
        <a href="{{ route('order') }}" class="inline-flex items-center gap-2 bg-secondary text-white px-8 py-4 rounded-xl text-base font-bold hover:bg-secondary-dark transition-all shadow-lg shadow-secondary/30">
            Start Printing Order
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-[#0F2A44] text-white py-14">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-4 gap-10 mb-10">
            <!-- Brand -->
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <svg width="24" height="24" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="40" height="40" rx="8" fill="#E8772E"/>
                        <path d="M10 14h20v2H10z" fill="white"/>
                        <path d="M12 18h16v10H12z" fill="white" fill-opacity="0.7"/>
                    </svg>
                    <span class="font-bold text-lg">TitipPrint</span>
                </div>
                <p class="text-sm text-white/50 leading-relaxed">Solusi cetak terpercaya untuk mahasiswa dan profesional di Kota Malang.</p>
            </div>

            <!-- Layanan -->
            <div>
                <h4 class="font-semibold mb-4 text-sm">Layanan</h4>
                <ul class="space-y-2 text-sm text-white/50">
                    <li><a href="#" class="hover:text-white transition-colors">Print B&W</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Print Warna</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Jilid/Binding</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Scanning</a></li>
                </ul>
            </div>

            <!-- Bantuan -->
            <div>
                <h4 class="font-semibold mb-4 text-sm">Bantuan</h4>
                <ul class="space-y-2 text-sm text-white/50">
                    <li><a href="#" class="hover:text-white transition-colors">Cara Mula Order</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Pricelist</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">FAQ</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Hubungi Kami</a></li>
                </ul>
            </div>

            <!-- Lokasi -->
            <div>
                <h4 class="font-semibold mb-4 text-sm">Lokasi</h4>
                <p class="text-sm text-white/50 leading-relaxed">Jl. Soekarno Hatta No. C3, Lowokwaru, Malang, Jawa Timur.</p>
                <p class="text-sm text-white/50 mt-2">Mon - Sat: 08.00 - 21.00</p>
            </div>
        </div>

        <div class="border-t border-white/10 pt-6 flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-xs text-white/40">© 2025 TitipPrint. All rights reserved.</p>
            <div class="flex items-center gap-6 text-xs text-white/40">
                <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
@endsection
