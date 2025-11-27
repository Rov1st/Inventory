<?php

namespace App\Http\Controllers;

use App\Models\BarangHilang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index()
    {
        try {
            $chartData = $this->getChartData();

            // Debug: Uncomment this line to see the data being passed
            // dd($chartData);

            return view('laporan.index', compact('chartData'));
        } catch (\Exception $e) {
            // Show the actual error message
            dd('Error: ' . $e->getMessage(), $e->getTraceAsString());
        }
    }

    public function filter(Request $request)
    {
        try {
            $startMonth = $request->start_month;
            $endMonth = $request->end_month;

            // Log untuk debug
            \Log::info('Filter request:', [
                'start' => $startMonth,
                'end' => $endMonth
            ]);

            $chartData = $this->getChartData($startMonth, $endMonth);

            // Log hasil data
            \Log::info('Chart data:', $chartData);

            return response()->json($chartData);
        } catch (\Exception $e) {
            // Return error sebagai JSON
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ], 500);
        }
    }

    private function getChartData($startMonth = null, $endMonth = null)
    {
        // Set default date range if not provided (last 6 months)
        if (!$startMonth || !$endMonth) {
            $endMonth = Carbon::now()->format('Y-m');
            $startMonth = Carbon::now()->subMonths(5)->format('Y-m');
        }

        // Convert to Carbon dates
        $startDate = Carbon::parse($startMonth . '-01')->startOfMonth();
        $endDate = Carbon::parse($endMonth . '-01')->endOfMonth();

        // Get peminjaman data per month
        $peminjaman = DB::table('pinjam')
            ->select(
                DB::raw('DATE_FORMAT(tgl_pinjam, "%Y-%m") as month'),
                DB::raw('COUNT(*) as total')
            )
            ->whereBetween('tgl_pinjam', [$startDate, $endDate])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Create array of all months in range
        $months = [];
        $peminjamanData = [];
        $current = $startDate->copy();

        while ($current <= $endDate) {
            $monthKey = $current->format('Y-m');
            $monthLabel = $current->locale('id')->isoFormat('MMM YYYY');

            $months[] = $monthLabel;

            // Find count for this month
            $found = $peminjaman->firstWhere('month', $monthKey);
            $peminjamanData[] = $found ? $found->total : 0;

            $current->addMonth();
        }

        // Ganti query topPeminjam jadi ini (tanpa join):
        $topPeminjam = DB::table('pinjam')
            ->join('karyawan', 'pinjam.id_peminjam', '=', 'karyawan.id_krywn')  // JOIN ke tabel karyawan
            ->select(
                'karyawan.nama_karyawan',  // Ambil nama dari tabel karyawan
                DB::raw('COUNT(*) as total')
            )
            ->whereBetween('pinjam.tgl_pinjam', [$startDate, $endDate])
            ->groupBy('pinjam.id_peminjam', 'karyawan.nama_karyawan')
            ->orderByDesc('total')
            // ->limit(5)
            ->get();

        $topPeminjamLabels = [];
        $topPeminjamData = [];

        foreach ($topPeminjam as $peminjam) {
            $topPeminjamLabels[] = $peminjam->nama_karyawan;  // Sekarang bisa ambil nama
            $topPeminjamData[] = $peminjam->total;
        }

        return [
            'months' => $months,
            'peminjaman' => $peminjamanData,
            'topPeminjam' => [
                'labels' => $topPeminjamLabels,
                'data' => $topPeminjamData
            ]
        ];
    }

    public function hilang()
    {
        try {
            // Ambil semua data barang hilang dengan relasi
            $hilang = BarangHilang::with(['karyawan', 'barang', 'pinjam'])->get();

            // Hitung total barang hilang (sum jumlah)
            $totalHilang = BarangHilang::sum('jumlah');

            // Hitung barang yang belum selesai (sum jumlah dengan status 'Belum')
            $belumSelesai = BarangHilang::where('status', 'Belum')->sum('jumlah');

            // Top 5 Barang yang sering hilang
            $topBarang = BarangHilang::with('barang')
                ->select('id_barang', DB::raw('SUM(jumlah) as total'))
                ->groupBy('id_barang')
                ->orderByDesc('total')
                ->limit(5)
                ->get()
                ->map(function ($item) {
                    return [
                        'nama_barang' => $item->barang->nama_barang ?? 'Unknown',
                        'total' => $item->total
                    ];
                });

            // Top 5 Karyawan yang sering menghilangkan barang
            $topKaryawan = BarangHilang::with('karyawan')
                ->select('id_peminjam', DB::raw('COUNT(*) as total'))
                ->groupBy('id_peminjam')
                ->orderByDesc('total')
                ->limit(5)
                ->get()
                ->map(function ($item) {
                    return [
                        'nama_karyawan' => $item->karyawan->nama_karyawan ?? 'Unknown',
                        'total' => $item->total
                    ];
                });

            return view('laporan.hilang', compact(
                'hilang',
                'totalHilang',
                'belumSelesai',
                'topBarang',
                'topKaryawan'
            ));
        } catch (\Exception $e) {
            // Error handling
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
