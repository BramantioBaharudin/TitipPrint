<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today();

        // Daily recap
        $totalOrders = Order::whereDate('created_at', $today)->count();
        $revenue = Order::whereDate('created_at', $today)
            ->whereIn('status', ['menunggu', 'diproses', 'selesai'])
            ->sum('grand_total');

        // Active orders (menunggu or diproses)
        $orders = Order::whereIn('status', ['menunggu', 'diproses'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.dashboard', compact('totalOrders', 'revenue', 'orders'));
    }

    public function history()
    {
        $orders = Order::whereIn('status', ['selesai', 'dibatalkan'])
            ->orderBy('updated_at', 'desc')
            ->paginate(10);

        return view('admin.history', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:diproses,selesai,dibatalkan',
        ]);

        $newStatus = $request->status;
        $order->update(['status' => $newStatus]);

        $response = [
            'success' => true,
            'status' => $newStatus,
            'order_id' => $order->order_id,
        ];

        // Generate WA link for selesai/dibatalkan
        if (in_array($newStatus, ['selesai', 'dibatalkan'])) {
            $type = $newStatus === 'selesai' ? 'selesai' : 'cancel';
            $response['wa_url'] = $order->getWhatsAppUrl($type);
        }

        return response()->json($response);
    }

    public function downloadFile(Order $order)
    {
        $filePath = storage_path('app/public/' . $order->file_path);

        if (!file_exists($filePath)) {
            abort(404, 'File not found');
        }

        return response()->download($filePath, $order->file_name);
    }
}
