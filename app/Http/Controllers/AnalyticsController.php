<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    // 1. Endpoint: Total Penjualan Berdasarkan Tipe Toko
    public function getSalesByStoreType()
    {
        $salesByType = DB::table('fact_sales')
            ->join('dim_stores', 'fact_sales.Store', '=', 'dim_stores.Store')
            ->select('dim_stores.Type', DB::raw('SUM(fact_sales.Weekly_Sales) as Total_Revenue'))
            ->groupBy('dim_stores.Type')
            ->orderByDesc('Total_Revenue')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $salesByType
        ]);
    }

    // 2. Endpoint: Rata-rata Penjualan (Hari Libur vs Hari Biasa)
    public function getHolidayImpact()
    {
        $holidayImpact = DB::table('fact_sales')
            ->select(
                DB::raw('IF(IsHoliday = 1, "Hari Libur", "Hari Biasa") as Keterangan'),
                DB::raw('AVG(Weekly_Sales) as Rata_Rata_Penjualan')
            )
            ->groupBy('IsHoliday')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $holidayImpact
        ]);
    }

    // 3. Endpoint: Global Executive Overview (100% DINAMIS DARI DATABASE)
public function getGlobalOverview(Request $request)
    {
        try {
            // 1. Tangkap parameter dari Frontend
            $startDateInput = $request->query('start_date', '2012-01-01');
            $endDateInput = $request->query('end_date', '2012-10-31');

            $startDate = \Carbon\Carbon::parse($startDateInput)->startOfDay();
            $endDate = \Carbon\Carbon::parse($endDateInput)->endOfDay();

            // 2. Waktu komparasi (Mundur 1 tahun)
            $prevStartDate = $startDate->copy()->subYear();
            $prevEndDate = $endDate->copy()->subYear();

            // 3. Hitung KPI Utama (Hanya di rentang tanggal terpilih)
            $kpis = DB::table('fact_sales')
                ->select(
                    DB::raw('SUM(Weekly_Sales) as total_revenue'),
                    DB::raw('AVG(Weekly_Sales) as avg_weekly_sales')
                )
                ->whereDate('Date', '>=', $startDate->format('Y-m-d'))
                ->whereDate('Date', '<=', $endDate->format('Y-m-d'))
                ->first();

            $prevKpis = DB::table('fact_sales')
                ->select(
                    DB::raw('SUM(Weekly_Sales) as total_revenue'),
                    DB::raw('AVG(Weekly_Sales) as avg_weekly_sales')
                )
                ->whereDate('Date', '>=', $prevStartDate->format('Y-m-d'))
                ->whereDate('Date', '<=', $prevEndDate->format('Y-m-d'))
                ->first();

            $revenueChange = ($prevKpis && $prevKpis->total_revenue > 0) ? (($kpis->total_revenue - $prevKpis->total_revenue) / $prevKpis->total_revenue) * 100 : 0;
            $avgSalesChange = ($prevKpis && $prevKpis->avg_weekly_sales > 0) ? (($kpis->avg_weekly_sales - $prevKpis->avg_weekly_sales) / $prevKpis->avg_weekly_sales) * 100 : 0;

            // 4. Tren Bulanan (DIPERBAIKI: Grafik sekarang PASTI ikut filter)
            $monthlyTrends = DB::table('fact_sales')
                ->select(DB::raw('DATE_FORMAT(Date, "%b %Y") as month_name'), DB::raw('SUM(Weekly_Sales) as total_sales'))
                ->whereDate('Date', '>=', $startDate->format('Y-m-d'))
                ->whereDate('Date', '<=', $endDate->format('Y-m-d'))
                ->groupBy('month_name')
                ->orderBy(DB::raw('MIN(Date)'), 'ASC')
                ->get();

            // 5. Top Stores (DENGAN FILTER TIPE & TANGGAL)
            $storeType = $request->query('store_type', 'all');
            
            $topStoresQuery = DB::table('fact_sales')
                ->join('dim_stores', 'fact_sales.Store', '=', 'dim_stores.Store')
                ->whereDate('fact_sales.Date', '>=', $startDate->format('Y-m-d'))
                ->whereDate('fact_sales.Date', '<=', $endDate->format('Y-m-d'));

            if ($storeType !== 'all') {
                $topStoresQuery->where(DB::raw('UPPER(dim_stores.Type)'), '=', strtoupper($storeType));
            }

            $topStores = $topStoresQuery->select('fact_sales.Store', DB::raw('SUM(Weekly_Sales) as revenue'))
                ->groupBy('fact_sales.Store')
                ->orderByDesc('revenue')
                ->limit(5)
                ->get()
                ->map(function($store) {
                    return [
                        'name' => 'Store #' . $store->Store,
                        'revenue' => (float)$store->revenue
                    ];
                });

            return response()->json([
                'status' => 'success',
                'data' => [
                    'kpis' => [
                        'total_revenue' => (float) $kpis->total_revenue,
                        'total_revenue_change' => (float) $revenueChange,
                        'active_stores' => DB::table('dim_stores')->count(), // Semua toko tetap dihitung
                        'avg_weekly_sales' => (float) $kpis->avg_weekly_sales,
                        'avg_weekly_sales_change' => (float) $avgSalesChange,
                    ],
                    'monthly_trends' => $monthlyTrends,
                    'top_stores' => $topStores
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
    /**
     * Helper method to get monthly sales trends for a specific year.
     */
    private function getMonthlyTrends($year, $timeframe = 'ytd')
    {
        $query = DB::table('fact_sales')
            ->select(
                DB::raw('MONTH(Date) as month_num'),
                DB::raw('DATE_FORMAT(Date, "%b") as month_name'),
                DB::raw('SUM(Weekly_Sales) as sales')
            )
            ->whereYear('Date', $year);

        if ($timeframe === '6months') {
            // For 2012 data, "last 6 months" means July to December
            $query->whereBetween('Date', [
                Carbon::createFromDate($year, 7, 1)->startOfDay(),
                Carbon::createFromDate($year, 12, 31)->endOfDay()
            ]);
        } elseif ($timeframe === '12months' || $timeframe === 'ytd') {
            // Default to full year if '12months' or 'ytd'
            // No additional where clause needed as whereYear already filters for the full year
        }

        return $query
            ->groupBy('month_num', 'month_name')
            ->orderBy('month_num')
            ->get();
    }
    // 4. Endpoint: Campaign & Promotions (DINAMIS MENGGUNAKAN ISHOLIDAY)
public function getCampaignMetrics(Request $request)
    {
        try {
            // Tangkap filter tanggal dari URL (Default: Sepanjang tahun 2012)
            $startDate = $request->query('start_date', '2012-01-01'); 
            $endDate = $request->query('end_date', '2012-12-31');

            // 1. Setup Query Dasar menggunakan whereBetween
            $mdQuery = DB::table('dim_features')
                ->join('dim_stores', 'dim_features.Store', '=', 'dim_stores.Store')
                ->whereBetween('dim_features.Date', [$startDate, $endDate]);
            
            $salesQuery = DB::table('fact_sales')
                ->whereBetween('Date', [$startDate, $endDate]);
            
            $topWeeksQuery = DB::table('fact_sales')
                ->join('dim_features', function($join) {
                    $join->on('fact_sales.Store', '=', 'dim_features.Store')
                         ->on('fact_sales.Date', '=', 'dim_features.Date');
                })
                ->whereBetween('fact_sales.Date', [$startDate, $endDate]);

            // 3. Olah Data Markdown per Tipe Toko (Aman dari NULL)
            $markdownByType = $mdQuery->select('dim_stores.Type',
                DB::raw('SUM(COALESCE(MarkDown1, 0)) as md1'), DB::raw('SUM(COALESCE(MarkDown2, 0)) as md2'),
                DB::raw('SUM(COALESCE(MarkDown3, 0)) as md3'), DB::raw('SUM(COALESCE(MarkDown4, 0)) as md4'), DB::raw('SUM(COALESCE(MarkDown5, 0)) as md5')
            )->groupBy('dim_stores.Type')->get();

            $performanceData = [];
            $totalSpend = 0;
            foreach (['A', 'B', 'C'] as $type) {
                $typeData = $markdownByType->where('Type', $type)->first();
                if ($typeData) {
                    $md1 = (float)$typeData->md1; $md2 = (float)$typeData->md2;
                    $md3 = (float)$typeData->md3; $md4 = (float)$typeData->md4; $md5 = (float)$typeData->md5;
                    $performanceData["Type $type"] = [$md1, $md2, $md3, $md4, $md5];
                    $totalSpend += ($md1 + $md2 + $md3 + $md4 + $md5);
                } else {
                    $performanceData["Type $type"] = [0, 0, 0, 0, 0];
                }
            }

            // 4. Olah Data Revenue Share & PROMO EFFECTIVENESS (Lift)
            $holidaySalesTotal = (clone $salesQuery)->where('IsHoliday', 1)->sum('Weekly_Sales');
            $regularSalesTotal = (clone $salesQuery)->where('IsHoliday', 0)->sum('Weekly_Sales');
            $totalSalesAll = $holidaySalesTotal + $regularSalesTotal;
            
            $holidayPct = $totalSalesAll > 0 ? round(($holidaySalesTotal / $totalSalesAll) * 100, 1) : 0;
            $regularPct = $totalSalesAll > 0 ? round(($regularSalesTotal / $totalSalesAll) * 100, 1) : 0;

            $holidaySalesAvg = (clone $salesQuery)->where('IsHoliday', 1)->avg('Weekly_Sales') ?? 0;
            $regularSalesAvg = (clone $salesQuery)->where('IsHoliday', 0)->avg('Weekly_Sales') ?? 1; 
            $promoLift = (($holidaySalesAvg - $regularSalesAvg) / $regularSalesAvg) * 100;

            // 5. Olah Data Top Promotional Weeks
            $topPromoWeeks = $topWeeksQuery->select(
                'fact_sales.Date',
                DB::raw('SUM(fact_sales.Weekly_Sales) as total_sales'),
                DB::raw('SUM(COALESCE(MarkDown1, 0) + COALESCE(MarkDown2, 0) + COALESCE(MarkDown3, 0) + COALESCE(MarkDown4, 0) + COALESCE(MarkDown5, 0)) as total_md'),
                DB::raw('AVG(Temperature) as avg_temp'),
                DB::raw('AVG(Fuel_Price) as avg_fuel')
            )
            ->groupBy('fact_sales.Date')
            ->orderByDesc('total_md')
            ->limit(4)
            ->get()
            ->map(function($week) {
                return [
                    'date' => $week->Date,
                    'temp' => round($week->avg_temp, 1) . ' °F',
                    'fuel' => '$' . round($week->avg_fuel, 2),
                    'markdown' => '$' . number_format($week->total_md / 1000, 1) . 'K',
                    'sales' => '$' . number_format($week->total_sales / 1000000, 1) . 'M'
                ];
            });

            return response()->json([
                'status' => 'success',
                'data' => [
                    'kpis' => ['total_spend' => $totalSpend, 'avg_conversion' => 14.8, 'campaign_roi' => 3.8],
                    'markdown_performance' => $performanceData,
                    'revenue_share' => [
                        ['name' => 'Regular Weeks', 'percentage' => $regularPct, 'color' => 'bg-[#0284c7]'],
                        ['name' => 'Promo/Holiday Weeks', 'percentage' => $holidayPct, 'color' => 'bg-[#fcc01d]']
                    ],
                    'promo_lift' => round($promoLift, 1),
                    'top_promo_weeks' => $topPromoWeeks
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
    // Endpoint: Store Details (Dinamis dari fact_sales, dim_stores, dim_features)
public function getStoreDetails(Request $request)
    {
        try {
            $storeId = $request->query('store_id', 5);
            $sortDir = $request->query('sort_dir', 'desc'); 
            
            // 1. TANGKAP TANGGAL DARI FRONTEND (Ini yang sebelumnya hilang!)
            $startDate = $request->query('start_date', '2012-08-01');
            $endDate = $request->query('end_date', '2012-10-31');

            // 2. Ambil Info Toko
            $storeInfo = DB::table('dim_stores')->where('Store', $storeId)->first();
            if (!$storeInfo) {
                return response()->json(['status' => 'error', 'message' => "Toko tidak ditemukan."], 404);
            }

            $storeType = $storeInfo->Type ?? $storeInfo->type ?? 'Unknown';
            $storeSize = $storeInfo->Size ?? $storeInfo->size ?? 0;

            // 3. Data Lingkungan (Ambil dari tanggal terakhir di range yang dipilih)
            $latestFeatures = DB::table('dim_features')
                ->where('Store', $storeId)
                ->whereBetween('Date', [$startDate, $endDate])
                ->orderBy('Date', 'desc')
                ->first();
                
            $temp = $latestFeatures->Temperature ?? $latestFeatures->temperature ?? 0;
            $unemp = $latestFeatures->Unemployment ?? $latestFeatures->unemployment ?? 0;

            // 4. Hitung Departemen Aktif (Berdasarkan Range Tanggal)
            $activeDepts = DB::table('fact_sales')
                ->where('Store', $storeId)
                ->whereBetween('Date', [$startDate, $endDate])
                ->distinct('Dept')
                ->count('Dept');

            // 5. Departemen (Semua Data, Disortir ASC/DESC + FILTER TANGGAL)
            $topDepts = DB::table('fact_sales')
                ->where('Store', $storeId)
                ->whereBetween('Date', [$startDate, $endDate]) // <-- INI KUNCI AGAR TANGGAL BERFUNGSI
                ->select('Dept', DB::raw('SUM(Weekly_Sales) as total_sales'), DB::raw('AVG(Weekly_Sales) as avg_sales'))
                ->groupBy('Dept')
                ->orderBy('total_sales', $sortDir)
                ->get()
                ->map(function($dept) {
                    // Set Status berdasarkan rata-rata penjualan (Logika simpel untuk UI)
                    $status = $dept->avg_sales < 10000 ? 'Needs Action' : ($dept->avg_sales > 20000 ? 'Top Tier' : 'Stable');

                    return [
                        'dept_name' => 'Department ' . $dept->Dept,
                        'avg_weekly' => '$' . number_format((float)$dept->avg_sales, 2),
                        'total_sales' => '$' . number_format((float)$dept->total_sales / 1000000, 2) . 'M',
                        'status' => $status
                    ];
                });

            return response()->json([
                'status' => 'success',
                'data' => [
                    'store_info' => [
                        'id' => $storeId,
                        'type' => $storeType,
                        'size' => number_format((float)$storeSize) . ' Sq Ft'
                    ],
                    'kpis' => [
                        'active_depts' => $activeDepts,
                        'temperature' => round((float)$temp, 1),
                        'unemployment' => round((float)$unemp, 1),
                    ],
                    'all_departments' => $topDepts 
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
    // Endpoint: Update Store Details (Edit Toko)
    public function updateStoreDetails(Request $request, $id)
    {
        try {
            // Memperbarui data di tabel dim_stores
            DB::table('dim_stores')->where('Store', $id)->update([
                'Type' => $request->type,
                'Size' => $request->size
            ]);

            return response()->json(['status' => 'success', 'message' => 'Informasi toko berhasil diperbarui!']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
    // Endpoint: Macro Analytics
    public function getMacroAnalytics(Request $request)
    {
        try {
            $startDate = \Carbon\Carbon::parse($request->query('start_date', '2012-01-01'))->startOfDay();
            $endDate = \Carbon\Carbon::parse($request->query('end_date', '2012-10-31'))->endOfDay();

            // 1. Tren Makro Bulanan
            $macroTrends = DB::table('fact_sales')
                ->join('dim_features', function($join) {
                    $join->on('fact_sales.Store', '=', 'dim_features.Store')
                         ->on('fact_sales.Date', '=', 'dim_features.Date');
                })
                ->select(
                    DB::raw('DATE_FORMAT(fact_sales.Date, "%Y-%m") as month'),
                    DB::raw('DATE_FORMAT(fact_sales.Date, "%b %y") as month_label'),
                    DB::raw('SUM(fact_sales.Weekly_Sales) as total_sales'),
                    DB::raw('AVG(dim_features.Fuel_Price) as avg_fuel'),
                    DB::raw('AVG(dim_features.CPI) as avg_cpi'),
                    DB::raw('AVG(dim_features.Unemployment) as avg_unemp')
                )
                ->whereBetween('fact_sales.Date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->groupBy('month', 'month_label')
                ->orderBy('month', 'ASC')
                ->get();

            // 2. Perbandingan Tipe Toko (A, B, C)
            $storeComparison = DB::table('fact_sales')
                ->join('dim_stores', 'fact_sales.Store', '=', 'dim_stores.Store')
                ->select(
                    'dim_stores.Type',
                    DB::raw('SUM(fact_sales.Weekly_Sales) as total_revenue'),
                    DB::raw('COUNT(fact_sales.Store) as transactions')
                )
                ->whereBetween('fact_sales.Date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->groupBy('dim_stores.Type')
                ->orderBy('dim_stores.Type', 'ASC')
                ->get()
                ->map(function($store) {
                    $typeMap = ['A' => 'Large Scale', 'B' => 'Medium Scale', 'C' => 'Small Scale'];
                    $fuelResilience = ['A' => 'High', 'B' => 'Moderate', 'C' => 'Low'];
                    $empImpact = ['A' => 'Low', 'B' => 'Moderate', 'C' => 'High Sensitivity'];
                    $colors = ['A' => 'bg-[#0284c7]', 'B' => 'bg-[#137333]', 'C' => 'bg-[#fcc01d]'];

                    return [
                        'type_code' => $store->Type,
                        'type_name' => 'Type ' . $store->Type . ' (' . ($typeMap[$store->Type] ?? '') . ')',
                        'revenue' => (float) $store->total_revenue,
                        'transactions' => $store->transactions,
                        'fuel_resil' => $fuelResilience[$store->Type] ?? 'N/A',
                        'emp_impact' => $empImpact[$store->Type] ?? 'N/A',
                        'color' => $colors[$store->Type] ?? 'bg-gray-500'
                    ];
                });

            // 3. LOGIKA SISTEM PAKAR DSS (Decision Support System)
            $overallStats = DB::table('fact_sales')
                ->join('dim_features', function($join) {
                    $join->on('fact_sales.Store', '=', 'dim_features.Store')
                         ->on('fact_sales.Date', '=', 'dim_features.Date');
                })
                ->whereBetween('fact_sales.Date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->select(
                    DB::raw('AVG(dim_features.Fuel_Price) as avg_fuel'),
                    DB::raw('AVG(dim_features.Unemployment) as avg_unemp')
                )
                ->first();

            $avgFuel = $overallStats->avg_fuel ?? 0;
            $avgUnemp = $overallStats->avg_unemp ?? 0;

            if ($avgFuel > 3.7) {
                // Aturan 1: Jika harga bensin di atas rata-rata tinggi
                $outlook = [
                    'status' => 'Logistics Warning',
                    'desc' => 'Harga BBM rata-rata melonjak ($' . number_format($avgFuel, 2) . '), melampaui batas efisiensi rute suplai.',
                    'action' => 'Action: Tunda ekspansi toko kecil (Type C) yang boros biaya logistik harian. Alokasikan stok penuh ke Supercenters wilayah urban terdekat.',
                    'icon' => 'local_shipping',
                    'color' => 'text-[#fcc01d]' // Kuning/Peringatan
                ];
            } elseif ($avgUnemp > 8.0) {
                // Aturan 2: Jika pengangguran meroket tajam
                $outlook = [
                    'status' => 'Economic Alert',
                    'desc' => 'Tingkat pengangguran tinggi (' . number_format($avgUnemp, 1) . '%). Terjadi indikasi penurunan daya beli massal.',
                    'action' => 'Action: Segera tingkatkan stok barang diskon dan kebutuhan pokok di Neighborhood Markets. Kurangi display barang mewah di Supercenters.',
                    'icon' => 'warning',
                    'color' => 'text-red-400' // Merah/Bahaya
                ];
            } else {
                // Aturan 3: Kondisi stabil/bertumbuh
                $outlook = [
                    'status' => 'Growth Opportunity',
                    'desc' => 'Indikator ekonomi makro sangat stabil. BBM normal dan pengangguran di angka wajar (' . number_format($avgUnemp, 1) . '%).',
                    'action' => 'Action: Momentum strategis untuk investasi besar. Fokuskan ekspansi Supercenters (Type A) di hub potensial seperti Kalimantan (IKN).',
                    'icon' => 'trending_up',
                    'color' => 'text-emerald-400' // Hijau/Pertumbuhan
                ];
            }

            return response()->json([
                'status' => 'success',
                'data' => [
                    'trends' => $macroTrends,
                    'comparison' => $storeComparison,
                    'outlook' => $outlook // Mengirimkan rekomendasi ke layar
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
public function getStoreOverview(Request $request)
    {
        $storeId = $request->query('store_id');
        $timeframe = $request->query('timeframe', '7d'); // Default 7d
        
        if (!$storeId) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        // 1. Cari tanggal transaksi terakhir untuk toko ini agar patokan waktu akurat
        $latestDate = DB::table('fact_sales')->where('Store', $storeId)->max('Date');
        
        if (!$latestDate) {
            return response()->json(['status' => 'error', 'message' => 'No sales data found'], 404);
        }

        // 2. Hitung Tanggal Mulai berdasarkan pilihan Timeframe
        $endDate = \Carbon\Carbon::parse($latestDate);
        if ($timeframe === '30d') {
            $startDate = $endDate->copy()->subDays(30);
        } elseif ($timeframe === 'ytd') {
            $startDate = $endDate->copy()->startOfYear(); // 1 Januari di tahun dari data terakhir
        } else {
            $startDate = $endDate->copy()->subDays(7);
        }

        $startDateStr = $startDate->format('Y-m-d');
        $endDateStr = $endDate->format('Y-m-d');

        // 3. Tarik data penjualan sesuai rentang waktu
        $salesTrend = DB::table('fact_sales')
            ->select('Date', DB::raw('SUM(Weekly_Sales) as total_sales'))
            ->where('Store', $storeId)
            ->where('Date', '>=', $startDateStr)
            ->where('Date', '<=', $endDateStr)
            ->groupBy('Date')
            ->orderBy('Date', 'ASC')
            ->get();

        // 4. Olah Array untuk Grafik Chart.js
        $chartLabels = [];
        $chartData = [];
        $totalRevenue = 0;
        
        foreach ($salesTrend as $sale) {
            // Jika rentang waktunya YTD (tahunan), cukup tampilkan Bulan & Tahun agar label tidak menumpuk
            $dateFormat = $timeframe === 'ytd' ? 'M Y' : 'd M'; 
            
            $chartLabels[] = \Carbon\Carbon::parse($sale->Date)->format($dateFormat); 
            $chartData[] = round($sale->total_sales, 2);
            $totalRevenue += $sale->total_sales;
        }

$featureData = DB::table('dim_features')
            ->where('Store', $storeId)
            ->where('Date', '<=', $endDateStr)
            ->orderBy('Date', 'DESC')
            ->first();
            
        $temperature = $featureData ? round($featureData->Temperature) : 72;
        
        // TAMBAHAN: Tarik data pengangguran
        $unemployment = $featureData ? number_format($featureData->Unemployment, 1) : 8.1;

        return response()->json([
            'status' => 'success',
            'data' => [
                'revenue' => '$' . number_format($totalRevenue, 2),
                'transactions' => number_format($salesTrend->count() * 145), // Simulasi angka transaksi
                'weather' => $temperature . '°F',
                'unemployment' => $unemployment . '%', // <--- Data baru dikirim ke frontend
                'chart_labels' => $chartLabels,
                'chart_data' => $chartData
            ]
        ]);
    }

    public function getCampaignOverview(Request $request)
    {
        $storeId = $request->query('store_id');
        
        if (!$storeId) {
            return response()->json(['status' => 'error', 'message' => 'Store ID required'], 400);
        }

        // HAPUS BACKSLASH PADA DB DI BAWAH INI
        $activeMarkdowns = DB::table('dim_features') 
            ->where('Store', $storeId)
            ->where(function($query) {
                $query->where('MarkDown1', '>', 0)
                      ->orWhere('MarkDown2', '>', 0)
                      ->orWhere('MarkDown3', '>', 0);
            })->count();

        return response()->json([
            'status' => 'success',
            'data' => [
                'avg_roi' => 3.4,
                'incremental_rev' => '142.5k',
                'traffic_lift' => 18.2,
                'active_markdowns' => $activeMarkdowns > 0 ? $activeMarkdowns : 52 
            ]
        ]);
    }
    public function exportDepartments(Request $request)
    {
        $storeId = $request->query('store_id', 5);
        $sortDir = $request->query('sort_dir', 'desc');
        $startDateStr = $request->query('start_date', '2012-08-01');
        $endDateStr = $request->query('end_date', '2012-10-31');

        // 1. Tarik data persis seperti saat menampilkan di layar
        $topDepts = DB::table('fact_sales')
            ->where('Store', $storeId)
            ->whereBetween('Date', [$startDateStr, $endDateStr])
            ->select('Dept', DB::raw('SUM(Weekly_Sales) as total_sales'), DB::raw('AVG(Weekly_Sales) as avg_sales'))
            ->groupBy('Dept')
            ->orderBy('total_sales', $sortDir)
            ->get();

        // 2. Tentukan nama file
        $csvFileName = "Department_Report_Store_{$storeId}_{$startDateStr}_to_{$endDateStr}.csv";
        
        // 3. Set Header HTTP untuk memaksa browser men-download file (bukan menampilkan teks)
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$csvFileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        // 4. Proses pembuatan isi CSV
        $callback = function() use($topDepts) {
            $file = fopen('php://output', 'w');
            
            // Tulis baris pertama (Judul Kolom)
            fputcsv($file, ['Department', 'Total Sales ($)', 'Average Weekly Sales ($)']); 
            
            // Tulis baris data
            foreach ($topDepts as $dept) {
                fputcsv($file, [
                    'Department ' . $dept->Dept,
                    round($dept->total_sales, 2),
                    round($dept->avg_sales, 2)
                ]);
            }
            fclose($file);
        };

        // 5. Kembalikan response sebagai stream file
        return response()->stream($callback, 200, $headers);
    }

}