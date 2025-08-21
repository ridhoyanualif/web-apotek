<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\TransactionDetail;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\Member;
use App\Models\Category;
use Carbon\Carbon;
use Spatie\Browsershot\Browsershot;

class AdminDashboard extends Controller
{
    //
    public function index(Request $request)
    {
        $month = $request->query('month');
        $week = $request->query('week');

        if (!$month && !$week) {
            $month = now()->format('Y-m');
        }

        if ($week) {
            $startDate = Carbon::parse($week)->startOfWeek(Carbon::MONDAY);
            $endDate = Carbon::parse($week)->endOfWeek(Carbon::SUNDAY);
        } else {
            $startDate = Carbon::parse($month)->startOfMonth();
            $endDate = Carbon::parse($month)->endOfMonth();
        }

        $salesPerDay = Transaction::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(total_price) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $dates = [];
        $totals = [];

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $formatted = $date->format('Y-m-d');
            $dates[] = $formatted;
            $match = $salesPerDay->firstWhere('date', $formatted);
            $totals[] = $match ? $match->total : 0;
        }

        // Total Penjualan (Laba Kotor)
        $grossProfit = Transaction::whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_price_after');

        // Ambil ID transaksi dalam range
        $transactionIds = Transaction::whereBetween('created_at', [$startDate, $endDate])
            ->pluck('id');

        $countTransaction = Transaction::whereBetween('created_at', [$startDate, $endDate])
            ->count('id');

        // Total Modal dari transaksi detail
        $totalCost = TransactionDetail::whereIn('transaction_id', $transactionIds)
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->selectRaw('SUM(transaction_details.quantity * products.modal) as total_modal')
            ->value('total_modal');

        // Keuntungan = total - total modal
        $netProfit = $grossProfit - $totalCost;
        if ($totalCost != null) {
            $profitLevel = ($netProfit / $totalCost) * 100;

            if ($profitLevel < 10) {
                $profitLabel = '= Sangat Rendah';
                $profitColor = 'text-red-600 dark:text-red-400';
            } elseif ($profitLevel <= 30) {
                $profitLabel = '= Rendah';
                $profitColor = 'text-yellow-600 dark:text-yellow-400';
            } elseif ($profitLevel <= 60) {
                $profitLabel = '= Menengah';
                $profitColor = 'text-blue-600 dark:text-blue-400';
            } elseif ($profitLevel <= 100) {
                $profitLabel = '= Tinggi';
                $profitColor = 'text-green-600 dark:text-green-400';
            } else {
                $profitLabel = '= Sangat Tinggi';
                $profitColor = 'text-green-600 dark:text-green-400';
            }
        } else {
            $profitLevel = 0;
            $profitLabel = '= Belum Ada Data';
            $profitColor = 'text-gray-400 dark:text-gray-400';
        }

        return view('admin.dashboard', [
            'totalProducts' => Product::count(),
            'totalMembers' => Member::count(),
            'totalCategories' => Category::count(),
            'totalCashiers' => User::where('role', 'kasir')->count(),
            'countTransaction' => $countTransaction,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'grossProfit' => $grossProfit,
            'netProfit' => $netProfit,
            'totalCost' => $totalCost,
            'profitLevel' => $profitLevel,
            'profitLabel' => $profitLabel,
            'profitColor' => $profitColor,
            // data untuk grafik penjualan
            'dates' => $dates ?? [],
            'totals' => $totals ?? [],
            'month' => $month,
            'week' => $week,
        ]);
    }

    public function generatePdf(Request $request)
    {
        $htmlContent = $request->input('html');
        $datePeriod = $request->input('datePeriod');

        $receiptFolder = storage_path("app/public/selling-report");
        if (!file_exists($receiptFolder)) {
            mkdir($receiptFolder, 0755, true);
        }

        $pdfPath = "{$receiptFolder}/{$datePeriod}_Selling_Report.pdf";

        Browsershot::html($htmlContent)
            ->format('A4')
            ->margins(10, 10, 10, 10)
            ->waitUntilNetworkIdle()
            ->savePdf($pdfPath);

        return response()->file($pdfPath);
    }
}
