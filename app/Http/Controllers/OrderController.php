<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser as PdfParser;

class OrderController extends Controller
{
    public function index()
    {
        return view('order');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nomor_wa' => 'required|string|max:20',
            'document' => 'required|file|mimes:pdf|max:51200',
            'color_mode' => 'required|in:grayscale,full_color',
            'paper_size' => 'required|in:A4,A4s,F4',
            'jumlah_halaman' => 'required|integer|min:1',
            'halaman_print' => 'nullable|string|max:255',
            'jumlah_rangkap' => 'required|integer|min:1',
        ]);

        // Upload file
        $file = $request->file('document');
        $fileName = $file->getClientOriginalName();
        $filePath = $file->store('documents', 'public');

        // Server-side: hitung jumlah halaman PDF sebenarnya
        $pdfParser = new PdfParser();
        try {
            $pdf = $pdfParser->parseFile($file->getPathname());
            $totalPages = count($pdf->getPages());
        } catch (\Exception $e) {
            // Fallback ke jumlah halaman dari frontend jika parsing gagal
            $totalPages = $request->jumlah_halaman;
        }

        // Parse halaman_print untuk hitung jumlah halaman yang dicetak
        $halamanPrint = $request->halaman_print;
        $jumlahHalamanCetak = $totalPages; // default: semua halaman

        if (!empty($halamanPrint)) {
            $parsedPages = $this->parsePageRange($halamanPrint, $totalPages);
            if ($parsedPages === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Format halaman tidak valid atau melebihi total halaman PDF (' . $totalPages . ' halaman)',
                ], 422);
            }
            $jumlahHalamanCetak = count($parsedPages);
        }

        // Calculate price (server-side, anti manipulasi)
        $pricePerPage = $request->color_mode === 'full_color' ? 1500 : 300;
        $baseTotal = ($jumlahHalamanCetak * $pricePerPage * $request->jumlah_rangkap) + 2000;
        $uniqueCode = rand(100, 999);
        $grandTotal = $baseTotal + $uniqueCode;

        // Create order
        $order = Order::create([
            'order_id' => Order::generateOrderId(),
            'nama_lengkap' => $request->nama_lengkap,
            'nomor_wa' => $request->nomor_wa,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'color_mode' => $request->color_mode,
            'paper_size' => $request->paper_size,
            'jumlah_halaman' => $totalPages,
            'halaman_print' => $halamanPrint ?: null,
            'jumlah_rangkap' => $request->jumlah_rangkap,
            'base_total' => $baseTotal,
            'unique_code' => $uniqueCode,
            'grand_total' => $grandTotal,
            'status' => 'menunggu',
        ]);

        return response()->json([
            'success' => true,
            'order' => $order,
            'formatted_total' => 'Rp ' . number_format($grandTotal, 0, ',', '.'),
        ]);
    }

    /**
     * Parse page range string (e.g., "1-5, 8, 10-15") into array of page numbers
     * Returns false if format is invalid or pages exceed total
     */
    private function parsePageRange(string $input, int $totalPages): array|false
    {
        $parts = explode(',', $input);
        $pages = [];

        foreach ($parts as $part) {
            $part = trim($part);
            if (empty($part)) continue;

            if (str_contains($part, '-')) {
                $range = explode('-', $part);
                if (count($range) !== 2) return false;

                $start = (int) trim($range[0]);
                $end = (int) trim($range[1]);

                if ($start < 1 || $end < 1 || $start > $end || $end > $totalPages) {
                    return false;
                }

                for ($i = $start; $i <= $end; $i++) {
                    $pages[] = $i;
                }
            } else {
                $page = (int) $part;
                if ($page < 1 || $page > $totalPages) {
                    return false;
                }
                $pages[] = $page;
            }
        }

        $pages = array_unique($pages);
        sort($pages);

        return count($pages) > 0 ? $pages : false;
    }
}
