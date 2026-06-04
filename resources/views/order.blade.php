@extends('layouts.app')

@section('title', 'Order - TitipPrint')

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
                <circle cx="26" cy="12" r="3" fill="#E8772E"/>
            </svg>
            <span class="text-primary font-bold text-lg">titiprint</span>
        </a>
        <div class="hidden md:flex items-center gap-6">
            <a href="{{ route('home') }}" class="text-sm text-text-muted hover:text-primary transition-colors font-medium">Home</a>
            <a href="{{ route('order') }}" class="text-sm text-primary font-semibold">Order</a>
        </div>
    </div>
</nav>

<!-- ORDER FORM -->
<section class="py-8 bg-bg min-h-screen" x-data="orderForm()">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-5 gap-8">
            <!-- LEFT COLUMN: Form (3/5) -->
            <div class="lg:col-span-3 space-y-6">

                <!-- SECTION 1: Upload Document -->
                <div class="bg-white rounded-2xl p-8 shadow-sm">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-8 h-8 bg-secondary text-white rounded-full flex items-center justify-center text-sm font-bold">1</span>
                        <h2 class="text-2xl font-extrabold text-text">Upload Document</h2>
                    </div>

                    <!-- Drag & Drop Area -->
                    <div class="border-2 border-dashed border-border rounded-xl p-10 text-center hover:border-secondary/50 transition-colors cursor-pointer relative"
                         @dragover.prevent="isDragging = true"
                         @dragleave.prevent="isDragging = false"
                         @drop.prevent="handleDrop($event)"
                         :class="isDragging ? 'border-secondary bg-orange-50' : ''"
                         @click="$refs.fileInput.click()">

                        <input type="file" x-ref="fileInput" class="hidden" accept=".pdf"
                               @change="handleFileSelect($event)">

                        <template x-if="!fileName">
                            <div>
                                <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                </div>
                                <p class="text-base font-semibold text-text mb-1">Drag & Drop PDF here</p>
                                <p class="text-sm text-text-muted">Hanya file PDF yang diperbolehkan. Maks 50MB.</p>
                            </div>
                        </template>

                        <template x-if="fileName">
                            <div class="flex items-center justify-center gap-3">
                                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <div class="text-left">
                                    <p class="text-sm font-semibold text-text" x-text="fileName"></p>
                                    <p class="text-xs text-text-muted" x-text="fileSize"></p>
                                </div>
                                <button @click.stop="removeFile()" class="ml-4 text-red-400 hover:text-red-600 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </template>
                    </div>

                    <button @click="$refs.fileInput.click()" class="mt-4 inline-flex items-center gap-2 bg-secondary text-white px-6 py-2.5 rounded-lg text-sm font-semibold hover:bg-secondary-dark transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Upload Files
                    </button>
                </div>

                <!-- SECTION 1.5: Biodata -->
                <div class="bg-white rounded-2xl p-8 shadow-sm">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center text-sm font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        <h2 class="text-2xl font-extrabold text-text">Biodata</h2>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-2">Nama Lengkap</label>
                            <input type="text" x-model="namaLengkap" placeholder="Masukkan nama lengkap"
                                   class="w-full border border-border rounded-lg px-4 py-3 text-sm text-text focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors placeholder-text-light">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-2">Nomor WhatsApp</label>
                            <input type="text" x-model="nomorWa" placeholder="08xxxxxxxxxx"
                                   class="w-full border border-border rounded-lg px-4 py-3 text-sm text-text focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors placeholder-text-light">
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: Configure Print Settings -->
                <div class="bg-white rounded-2xl p-8 shadow-sm">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-8 h-8 bg-secondary text-white rounded-full flex items-center justify-center text-sm font-bold">2</span>
                        <h2 class="text-2xl font-extrabold text-text">Configure Print Settings</h2>
                    </div>

                    <!-- Color Mode -->
                    <div class="mb-6">
                        <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-3">Color Mode</label>
                        <div class="flex gap-4">
                            <!-- Black & White -->
                            <button @click="colorMode = 'grayscale'" type="button"
                                    :class="colorMode === 'grayscale' ? 'border-primary bg-blue-50 ring-2 ring-primary/20' : 'border-border hover:border-gray-300'"
                                    class="flex-1 border-2 rounded-xl p-4 text-center transition-all cursor-pointer">
                                <div class="w-10 h-10 mx-auto mb-2 rounded-lg flex items-center justify-center"
                                     :class="colorMode === 'grayscale' ? 'bg-primary text-white' : 'bg-gray-100 text-text-muted'">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                </div>
                                <span class="text-sm font-semibold" :class="colorMode === 'grayscale' ? 'text-primary' : 'text-text'">Black & White</span>
                            </button>

                            <!-- Full Color -->
                            <button @click="colorMode = 'full_color'" type="button"
                                    :class="colorMode === 'full_color' ? 'border-secondary bg-orange-50 ring-2 ring-secondary/20' : 'border-border hover:border-gray-300'"
                                    class="flex-1 border-2 rounded-xl p-4 text-center transition-all cursor-pointer">
                                <div class="w-10 h-10 mx-auto mb-2 rounded-lg flex items-center justify-center"
                                     :class="colorMode === 'full_color' ? 'bg-secondary text-white' : 'bg-gray-100 text-text-muted'">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                                </div>
                                <span class="text-sm font-semibold" :class="colorMode === 'full_color' ? 'text-secondary' : 'text-text'">Full Color</span>
                            </button>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Paper Size -->
                        <div>
                            <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-2">Paper Size</label>
                            <select x-model="paperSize" class="w-full border border-border rounded-lg px-4 py-3 text-sm text-text bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors appearance-none cursor-pointer"
                                    style="background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2224%22%20height%3D%2224%22%20fill%3D%22none%22%20stroke%3D%22%236B7280%22%20stroke-width%3D%222%22%3E%3Cpath%20d%3D%22m6%209%206%206%206-6%22%2F%3E%3C%2Fsvg%3E'); background-repeat: no-repeat; background-position: right 12px center; background-size: 20px;">
                                <option value="A4">A4 (Standard)</option>
                                <option value="A4s">A4s</option>
                                <option value="F4">F4</option>
                            </select>
                        </div>

                        <!-- Jumlah Halaman (Auto / Readonly) -->
                        <div>
                            <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-2">Total Halaman PDF</label>
                            <input type="number" :value="jumlahHalaman" readonly
                                   class="w-full border border-border rounded-lg px-4 py-3 text-sm text-text bg-gray-50 cursor-not-allowed focus:outline-none transition-colors"
                                   :placeholder="jumlahHalaman ? jumlahHalaman : 'Upload PDF dulu'">
                            <p class="text-xs text-text-muted mt-1" x-show="jumlahHalaman > 0" x-text="'Terdeteksi ' + jumlahHalaman + ' halaman dari file PDF'"></p>
                            <p class="text-xs text-text-light mt-1" x-show="!jumlahHalaman">Upload file PDF untuk mendeteksi jumlah halaman</p>
                        </div>
                    </div>

                    <!-- Halaman yang Dicetak (Opsional) -->
                    <div class="mt-6">
                        <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-2">Halaman yang Dicetak <span class="text-text-light font-normal normal-case">(opsional)</span></label>
                        <input type="text" x-model="halamanPrint" @input="parseHalamanPrint()"
                               placeholder="Contoh: 1-5, 8, 10-15 (kosongkan untuk semua halaman)"
                               class="w-full border border-border rounded-lg px-4 py-3 text-sm text-text focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors"
                               :disabled="!jumlahHalaman">
                        <template x-if="halamanPrintError">
                            <p class="text-xs text-red-500 mt-1" x-text="halamanPrintError"></p>
                        </template>
                        <template x-if="!halamanPrintError && halamanPrint && jumlahHalamanCetak > 0">
                            <p class="text-xs text-green-600 mt-1" x-text="jumlahHalamanCetak + ' dari ' + jumlahHalaman + ' halaman akan dicetak'"></p>
                        </template>
                        <template x-if="!halamanPrint && jumlahHalaman > 0">
                            <p class="text-xs text-text-light mt-1">Semua halaman akan dicetak</p>
                        </template>
                    </div>

                    <!-- Number of Copies -->
                    <div class="mt-6">
                        <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-2">Number of Copies</label>
                        <div class="flex items-center gap-0 w-48">
                            <button @click="if(copies > 1) copies--" type="button"
                                    class="w-12 h-12 border border-border rounded-l-lg flex items-center justify-center text-text-muted hover:bg-gray-50 transition-colors text-lg font-bold">
                                —
                            </button>
                            <input type="number" x-model.number="copies" min="1"
                                   class="w-full h-12 border-t border-b border-border text-center text-sm font-semibold text-text focus:outline-none">
                            <button @click="copies++" type="button"
                                    class="w-12 h-12 border border-border rounded-r-lg flex items-center justify-center text-text-muted hover:bg-gray-50 transition-colors text-lg font-bold bg-gray-50">
                                +
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Price Summary (2/5) -->
            <div class="lg:col-span-2">
                <div class="sticky top-20">
                    <!-- Price Summary Card -->
                    <template x-if="!showQris">
                        <div>
                            <div class="bg-primary rounded-t-2xl px-6 py-5">
                                <h3 class="text-2xl font-extrabold text-white">Price Summary</h3>
                                <p class="text-sm text-white/70 mt-1">Real-time transparent pricing</p>
                            </div>
                            <div class="bg-white rounded-b-2xl shadow-sm px-6 py-6">
                                <!-- Line Items -->
                                <div class="space-y-3 mb-6">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-text-muted" x-text="(colorMode === 'full_color' ? 'Printing (Color)' : 'Printing (B&W)') + ' — ' + jumlahHalamanCetak + ' hal'">Printing (B&W)</span>
                                        <span class="text-sm font-semibold text-secondary" x-text="'Rp ' + formatNumber(printingCost)">Rp 0</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-text-muted">Processing Fee</span>
                                        <span class="text-sm font-semibold text-secondary">Rp 2.000</span>
                                    </div>
                                </div>

                                <!-- Divider -->
                                <div class="border-t border-border my-4"></div>

                                <!-- Total -->
                                <div class="flex items-end justify-between mb-2">
                                    <span class="text-xs text-text-muted uppercase tracking-wider font-semibold">Total Payable</span>
                                    <span class="text-xs text-secondary font-bold">READY IN 2H</span>
                                </div>
                                <p class="text-3xl font-extrabold text-primary mb-6" x-text="'Rp ' + formatNumber(grandTotal)">Rp 0</p>

                                <!-- Checkout Button -->
                                <button @click="checkout()" :disabled="isSubmitting"
                                        class="w-full bg-secondary text-white py-4 rounded-xl text-base font-bold hover:bg-secondary-dark transition-all shadow-lg shadow-secondary/20 flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <template x-if="!isSubmitting">
                                        <span class="flex items-center gap-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                                            Checkout
                                        </span>
                                    </template>
                                    <template x-if="isSubmitting">
                                        <span>Processing...</span>
                                    </template>
                                </button>

                                <!-- Save for Later -->
                                <button class="w-full mt-3 border border-border text-text-muted py-3 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-colors">
                                    Save for Later
                                </button>

                                <!-- Quality Guarantee -->
                                <div class="mt-5 flex items-start gap-3 bg-bg rounded-xl p-4">
                                    <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3.5 h-3.5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    </div>
                                    <p class="text-xs text-text-muted leading-relaxed">Quality guaranteed. If the print doesn't match your specs, we reprint for free.</p>
                                </div>
                            </div>

                            <!-- Error Messages -->
                            <template x-if="errorMessage">
                                <div class="mt-4 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm" x-text="errorMessage"></div>
                            </template>
                        </div>
                    </template>

                    <!-- QRIS Payment -->
                    <template x-if="showQris">
                        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                            <div class="bg-primary px-6 py-5">
                                <h3 class="text-2xl font-extrabold text-white">Pembayaran QRIS</h3>
                                <p class="text-sm text-white/70 mt-1">Scan & bayar dengan nominal tepat</p>
                            </div>
                            <div class="p-6 text-center">
                                <img src="{{ asset('images/qris-dummy.png') }}" alt="QRIS Payment" class="w-56 h-56 mx-auto object-contain mb-4 rounded-xl border border-border">

                                <div class="bg-orange-50 rounded-xl p-4 mb-4">
                                    <p class="text-xs text-text-muted mb-1 uppercase font-semibold tracking-wider">Total Transfer</p>
                                    <p class="text-2xl font-extrabold text-secondary" x-text="'Rp ' + formatNumber(orderGrandTotal)"></p>
                                </div>

                                <div class="bg-blue-50 rounded-xl p-4 mb-4 text-left">
                                    <p class="text-sm text-primary font-semibold mb-1">📋 Informasi Pesanan</p>
                                    <p class="text-xs text-text-muted">Order ID: <span class="font-semibold text-text" x-text="orderId"></span></p>
                                    <p class="text-xs text-text-muted">Nama: <span class="font-semibold text-text" x-text="namaLengkap"></span></p>
                                </div>

                                <p class="text-xs text-text-muted leading-relaxed">
                                    Silakan transfer sesuai nominal unik di atas. Admin akan mengecek secara manual dan memproses pesanan Anda.
                                </p>

                                <button @click="showQris = false; resetForm()" class="mt-4 w-full border border-border text-text-muted py-3 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-colors">
                                    Buat Pesanan Baru
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function orderForm() {
    return {
        // File upload
        isDragging: false,
        fileName: '',
        fileSize: '',
        fileData: null,

        // Biodata
        namaLengkap: '',
        nomorWa: '',

        // Print settings
        colorMode: 'full_color',
        paperSize: 'A4',
        jumlahHalaman: 0,
        halamanPrint: '',
        halamanPrintError: '',
        parsedPages: [],
        copies: 1,

        // Price
        processingFee: 2000,
        uniqueCode: Math.floor(Math.random() * 900) + 100,

        // State
        isSubmitting: false,
        showQris: false,
        errorMessage: '',
        orderId: '',
        orderGrandTotal: 0,

        // Computed: jumlah halaman yang akan dicetak
        get jumlahHalamanCetak() {
            if (!this.jumlahHalaman) return 0;
            if (!this.halamanPrint || this.halamanPrint.trim() === '') {
                return this.jumlahHalaman; // semua halaman
            }
            if (this.halamanPrintError) return 0;
            return this.parsedPages.length;
        },

        get pricePerPage() {
            return this.colorMode === 'full_color' ? 1500 : 300;
        },

        get printingCost() {
            return this.jumlahHalamanCetak * this.pricePerPage * this.copies;
        },

        get baseTotal() {
            return this.printingCost + this.processingFee;
        },

        get grandTotal() {
            return this.baseTotal + this.uniqueCode;
        },

        // Format number
        formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        },

        // Parse halaman print input (format: 1-5, 8, 10-15)
        parseHalamanPrint() {
            this.halamanPrintError = '';
            this.parsedPages = [];

            if (!this.halamanPrint || this.halamanPrint.trim() === '') return;

            const input = this.halamanPrint.trim();
            const parts = input.split(',');
            const pages = new Set();

            for (let part of parts) {
                part = part.trim();
                if (!part) continue;

                // Check for range (e.g., 1-5)
                if (part.includes('-')) {
                    const rangeParts = part.split('-');
                    if (rangeParts.length !== 2) {
                        this.halamanPrintError = 'Format tidak valid. Contoh: 1-5, 8, 10-15';
                        return;
                    }
                    const start = parseInt(rangeParts[0].trim());
                    const end = parseInt(rangeParts[1].trim());

                    if (isNaN(start) || isNaN(end)) {
                        this.halamanPrintError = 'Format tidak valid. Gunakan angka saja.';
                        return;
                    }
                    if (start < 1 || end < 1) {
                        this.halamanPrintError = 'Nomor halaman harus minimal 1';
                        return;
                    }
                    if (start > end) {
                        this.halamanPrintError = 'Range tidak valid: ' + start + ' > ' + end;
                        return;
                    }
                    if (end > this.jumlahHalaman) {
                        this.halamanPrintError = 'Halaman ' + end + ' melebihi total halaman PDF (' + this.jumlahHalaman + ')';
                        return;
                    }
                    for (let i = start; i <= end; i++) {
                        pages.add(i);
                    }
                } else {
                    // Single page
                    const page = parseInt(part);
                    if (isNaN(page)) {
                        this.halamanPrintError = 'Format tidak valid. Gunakan angka saja.';
                        return;
                    }
                    if (page < 1) {
                        this.halamanPrintError = 'Nomor halaman harus minimal 1';
                        return;
                    }
                    if (page > this.jumlahHalaman) {
                        this.halamanPrintError = 'Halaman ' + page + ' melebihi total halaman PDF (' + this.jumlahHalaman + ')';
                        return;
                    }
                    pages.add(page);
                }
            }

            this.parsedPages = Array.from(pages).sort((a, b) => a - b);
        },

        // File handling
        handleFileSelect(event) {
            const file = event.target.files[0];
            if (file) this.setFile(file);
        },

        handleDrop(event) {
            this.isDragging = false;
            const file = event.dataTransfer.files[0];
            if (file) this.setFile(file);
        },

        async setFile(file) {
            // Hanya PDF
            if (file.type !== 'application/pdf') {
                this.errorMessage = 'Hanya file PDF yang diperbolehkan. Silakan convert file Anda ke PDF terlebih dahulu.';
                return;
            }
            if (file.size > 50 * 1024 * 1024) {
                this.errorMessage = 'Ukuran file maksimal 50MB';
                return;
            }
            this.errorMessage = '';
            this.fileName = file.name;
            this.fileSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
            this.fileData = file;

            // Auto-detect page count using PDF.js
            try {
                const arrayBuffer = await file.arrayBuffer();
                const pdf = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;
                this.jumlahHalaman = pdf.numPages;
                // Reset halaman print jika ada
                this.halamanPrint = '';
                this.halamanPrintError = '';
                this.parsedPages = [];
            } catch (err) {
                console.error('Error reading PDF:', err);
                this.errorMessage = 'Gagal membaca file PDF. Pastikan file tidak corrupt atau terproteksi.';
                this.jumlahHalaman = 0;
            }
        },

        removeFile() {
            this.fileName = '';
            this.fileSize = '';
            this.fileData = null;
            this.jumlahHalaman = 0;
            this.halamanPrint = '';
            this.halamanPrintError = '';
            this.parsedPages = [];
            this.$refs.fileInput.value = '';
        },

        // Checkout
        async checkout() {
            this.errorMessage = '';

            // Validation
            if (!this.fileData) {
                this.errorMessage = 'Silakan upload dokumen PDF terlebih dahulu';
                return;
            }
            if (!this.namaLengkap.trim()) {
                this.errorMessage = 'Nama lengkap wajib diisi';
                return;
            }
            if (!this.nomorWa.trim()) {
                this.errorMessage = 'Nomor WhatsApp wajib diisi';
                return;
            }
            if (this.jumlahHalaman < 1) {
                this.errorMessage = 'File PDF tidak valid atau kosong';
                return;
            }
            if (this.halamanPrintError) {
                this.errorMessage = 'Format halaman yang dicetak tidak valid';
                return;
            }
            if (this.jumlahHalamanCetak < 1) {
                this.errorMessage = 'Minimal 1 halaman harus dicetak';
                return;
            }

            this.isSubmitting = true;

            const formData = new FormData();
            formData.append('document', this.fileData);
            formData.append('nama_lengkap', this.namaLengkap);
            formData.append('nomor_wa', this.nomorWa);
            formData.append('color_mode', this.colorMode);
            formData.append('paper_size', this.paperSize);
            formData.append('jumlah_halaman', this.jumlahHalaman);
            formData.append('halaman_print', this.halamanPrint || '');
            formData.append('jumlah_rangkap', this.copies);

            try {
                const response = await fetch('{{ route("order.store") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                const data = await response.json();

                if (data.success) {
                    this.orderId = data.order.order_id;
                    this.orderGrandTotal = data.order.grand_total;
                    this.showQris = true;
                } else {
                    this.errorMessage = data.message || 'Terjadi kesalahan. Silakan coba lagi.';
                }
            } catch (err) {
                this.errorMessage = 'Terjadi kesalahan koneksi. Silakan coba lagi.';
                console.error(err);
            } finally {
                this.isSubmitting = false;
            }
        },

        resetForm() {
            this.fileName = '';
            this.fileSize = '';
            this.fileData = null;
            this.namaLengkap = '';
            this.nomorWa = '';
            this.colorMode = 'full_color';
            this.paperSize = 'A4';
            this.jumlahHalaman = 0;
            this.halamanPrint = '';
            this.halamanPrintError = '';
            this.parsedPages = [];
            this.copies = 1;
            this.uniqueCode = Math.floor(Math.random() * 900) + 100;
            this.errorMessage = '';
            this.orderId = '';
            this.orderGrandTotal = 0;
            if (this.$refs.fileInput) this.$refs.fileInput.value = '';
        }
    }
}
</script>
@endsection
