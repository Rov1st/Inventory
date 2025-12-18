<?php

namespace App\Http\Controllers;

use App\Models\BarangHilang;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
            Log::info('Filter request:', [
                'start' => $startMonth,
                'end' => $endMonth
            ]);

            $chartData = $this->getChartData($startMonth, $endMonth);

            // Log hasil data
            Log::info('Chart data:', $chartData);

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

        // Top Peminjam
        $topPeminjam = DB::table('pinjam')
            ->join('karyawan', 'pinjam.id_peminjam', '=', 'karyawan.id_krywn')
            ->select(
                'karyawan.nama_karyawan',
                DB::raw('COUNT(*) as total')
            )
            ->whereBetween('pinjam.tgl_pinjam', [$startDate, $endDate])
            ->groupBy('pinjam.id_peminjam', 'karyawan.nama_karyawan')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $topPeminjamLabels = [];
        $topPeminjamData = [];

        foreach ($topPeminjam as $peminjam) {
            $topPeminjamLabels[] = $peminjam->nama_karyawan;
            $topPeminjamData[] = $peminjam->total;
        }

        // Top Barang Populer - Sum total qty yang dipinjam (hanya yang sudah dikonfirmasi)
        $topBarangRaw = DB::table('detail_pinjam')
            ->join('barang', 'detail_pinjam.id_barang', '=', 'barang.id')
            ->join('pinjam', 'detail_pinjam.id_pinjam', '=', 'pinjam.id')
            ->select(
                'barang.nama_barang',
                DB::raw('SUM(detail_pinjam.qty) as total')
            )
            ->whereBetween('pinjam.tgl_pinjam', [$startDate, $endDate])
            ->where('pinjam.status', '!=', 'Menunggu Konfirmasi') // Exclude yang belum dikonfirmasi
            ->whereNotIn('detail_pinjam.kategori', ['Konfirmasi Minta', 'Hilang']) // Exclude yang belum dikonfirmasi & hilang
            ->groupBy('detail_pinjam.id_barang', 'barang.nama_barang')
            ->orderByDesc('total')
            ->get();

        $topBarangLabels = [];
        $topBarangData = [];

        foreach ($topBarangRaw as $barang) {
            $topBarangLabels[] = $barang->nama_barang;
            $topBarangData[] = $barang->total;
        }

        // Debug log
        Log::info('Top Barang Query Result:', [
            'count' => $topBarangRaw->count(),
            'data' => $topBarangRaw->toArray()
        ]);

        return [
            'months' => $months,
            'peminjaman' => $peminjamanData,
            'topPeminjam' => [
                'labels' => $topPeminjamLabels,
                'data' => $topPeminjamData
            ],
            'topBarang' => [
                'labels' => $topBarangLabels,
                'data' => $topBarangData
            ]
        ];
    }

    public function hilang()
    {
        try {
            // Ambil semua data barang hilang dengan relasi
            $perPage = request('per_page', 5); // Default 10 items per page

            $hilang = BarangHilang::with(['karyawan', 'barang', 'pinjam'])
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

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

    public function filterHilang(Request $request)
    {
        try {
            $tahun = $request->tahun;
            $bulan = $request->bulan;

            // Build query
            $query = BarangHilang::query();

            // Apply filters if provided
            if ($tahun || $bulan) {
                $query->whereHas('pinjam', function($q) use ($tahun, $bulan) {
                    if ($tahun) {
                        $q->whereYear('tgl_pinjam', $tahun);
                    }
                    if ($bulan) {
                        $q->whereMonth('tgl_pinjam', $bulan);
                    }
                });
            }

            // Calculate totals with filter
            $totalHilang = (clone $query)->sum('jumlah');
            $belumSelesai = (clone $query)->where('status', 'Belum')->sum('jumlah');

            // Top 5 Barang with filter
            $topBarang = (clone $query)
                ->with('barang')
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

            // Top 5 Karyawan with filter
            $topKaryawan = (clone $query)
                ->with('karyawan')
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

            return response()->json([
                'totalHilang' => $totalHilang,
                'belumSelesai' => $belumSelesai,
                'topBarang' => $topBarang,
                'topKaryawan' => $topKaryawan
            ]);

        } catch (\Exception $e) {
            Log::error('Filter Hilang Error: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
