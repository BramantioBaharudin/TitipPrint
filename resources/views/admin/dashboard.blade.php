@extends('layouts.admin')

@section('title', 'Dashboard - TitipPrint Admin')
@section('page-title', 'Dashboard')

@section('content')
<div x-data="adminDashboard()">
    <!-- TOP CARDS ROW -->
    <div class="grid lg:grid-cols-3 gap-6 mb-8">
        <!-- Daily Transaction Recap -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm">
            <div class="mb-4">
                <h3 class="text-lg font-bold text-text">Daily Transaction Recap</h3>
                <p class="text-sm text-text-muted">Automated summary for {{ now()->format('M d, Y') }}</p>
            </div>
            <div class="grid grid-cols-3 gap-6">
                <div>
                    <p class="text-xs font-semibold text-text-muted uppercase tracking-wider mb-1">Total Orders</p>
                    <p class="text-4xl font-extrabold text-text">{{ $totalOrders }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-text-muted uppercase tracking-wider mb-1">Revenue</p>
                    <p class="text-4xl font-extrabold text-secondary">Rp {{ number_format($revenue, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-text-muted uppercase tracking-wider mb-1">Growth</p>
                    <div class="flex items-center gap-1">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        <p class="text-4xl font-extrabold text-green-600">12%</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Queue Status -->
        <div class="bg-primary rounded-2xl p-6 text-white shadow-sm flex flex-col items-center justify-center text-center">
            <div class="w-14 h-14 bg-white/10 rounded-full flex items-center justify-center mb-3">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            </div>
            <h3 class="text-lg font-bold mb-1">Queue Status: Optimal</h3>
            <p class="text-sm text-white/70 mb-4">3 printers active, no delay expected.</p>
            <button class="bg-white/10 hover:bg-white/20 text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition-colors border border-white/20">
                Manage Queue
            </button>
        </div>
    </div>

    <!-- RECENT ORDERS TABLE -->
    <div class="bg-white rounded-2xl shadow-sm">
        <div class="p-6 flex items-center justify-between border-b border-border">
            <h3 class="text-lg font-bold text-text">Recent Orders</h3>
            <div class="flex items-center gap-3">
                <div class="relative">
                    <svg class="w-5 h-5 text-text-muted absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" placeholder="Search Student ID..." class="pl-10 pr-4 py-2.5 border border-border rounded-lg text-sm text-text focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary w-56">
                </div>
                <button class="w-10 h-10 border border-border rounded-lg flex items-center justify-center text-text-muted hover:bg-gray-50 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-border">
                        <th class="text-left px-6 py-4 text-xs font-semibold text-text-muted uppercase tracking-wider">Order ID</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-text-muted uppercase tracking-wider">Student Name</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-text-muted uppercase tracking-wider">Status</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-text-muted uppercase tracking-wider">Action</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-text-muted uppercase tracking-wider">File</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr class="border-b border-border hover:bg-gray-50/50 transition-colors" x-data="orderRow({{ $order->id }}, '{{ $order->status }}')" :class="hidden ? 'hidden' : ''">
                        <td class="px-6 py-4">
                            <span class="text-sm font-bold text-primary">{{ $order->order_id }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-text">{{ $order->nama_lengkap }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold"
                                  :class="currentStatus === 'menunggu' ? 'bg-yellow-100 text-yellow-800' : (currentStatus === 'diproses' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800')"
                                  x-text="currentStatus === 'menunggu' ? 'Menunggu' : (currentStatus === 'diproses' ? 'Processing' : currentStatus)">
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <!-- Menunggu: Show Accept button -->
                            <template x-if="currentStatus === 'menunggu'">
                                <button @click="updateStatus('diproses')"
                                        class="inline-flex items-center gap-1 bg-green-600 text-white px-4 py-2 rounded-lg text-xs font-semibold hover:bg-green-700 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    Accept
                                </button>
                            </template>

                            <!-- Diproses: Show Selesai & Cancel buttons -->
                            <template x-if="currentStatus === 'diproses'">
                                <div class="flex items-center gap-2">
                                    <button @click="updateStatus('selesai')"
                                            class="inline-flex items-center gap-1 bg-primary text-white px-3 py-2 rounded-lg text-xs font-semibold hover:bg-primary-dark transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        Selesai
                                    </button>
                                    <button @click="updateStatus('dibatalkan')"
                                            class="inline-flex items-center gap-1 bg-red-500 text-white px-3 py-2 rounded-lg text-xs font-semibold hover:bg-red-600 transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        Cancel
                                    </button>
                                </div>
                            </template>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.orders.download', $order) }}" class="inline-flex items-center gap-1 text-secondary hover:text-secondary-dark text-sm font-semibold transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Download
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-text-light mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="text-sm text-text-muted">Belum ada pesanan masuk</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-border flex items-center justify-between">
            <p class="text-sm text-text-muted">
                Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} active orders
            </p>
            <div class="flex items-center gap-2">
                @if($orders->onFirstPage())
                    <span class="w-8 h-8 border border-border rounded flex items-center justify-center text-text-light cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                @else
                    <a href="{{ $orders->previousPageUrl() }}" class="w-8 h-8 border border-border rounded flex items-center justify-center text-text-muted hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                @endif
                @if($orders->hasMorePages())
                    <a href="{{ $orders->nextPageUrl() }}" class="w-8 h-8 border border-border rounded flex items-center justify-center text-text-muted hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <span class="w-8 h-8 border border-border rounded flex items-center justify-center text-text-light cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function adminDashboard() {
    return {};
}

function orderRow(orderId, initialStatus) {
    return {
        orderId: orderId,
        currentStatus: initialStatus,
        hidden: false,

        async updateStatus(newStatus) {
            try {
                const response = await fetch(`/admin/orders/${this.orderId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ status: newStatus }),
                });

                const data = await response.json();

                if (data.success) {
                    if (newStatus === 'diproses') {
                        this.currentStatus = 'diproses';
                    } else {
                        // Selesai or Dibatalkan — hide row and open WA
                        this.hidden = true;
                        if (data.wa_url) {
                            window.open(data.wa_url, '_blank');
                        }
                    }
                }
            } catch (err) {
                console.error('Error updating status:', err);
                alert('Gagal mengubah status. Silakan coba lagi.');
            }
        }
    }
}
</script>
@endsection
