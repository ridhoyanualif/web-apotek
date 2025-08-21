<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use app\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HistoryController extends Controller
{
    //
    public function index()
    {
        $month = request('month', now()->format('Y-m'));
        $week = request('week');

        $user = User::find(Auth::id());

        $query = Transaction::query();

        if ($user->role === 'kasir') {
            $query->where('user_id', $user->id);
        }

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

        $query->whereBetween('created_at', [$startDate, $endDate]);

        $transactions = $query->latest('id')->get();

        $totalTransactions = $transactions->count();
        $totalRevenue = 0;
        $totalModal = 0;
        $totalProfit = 0;

        foreach ($transactions as $transaction) {
            $totalCost = TransactionDetail::where('transaction_id', $transaction->id)
                ->join('products', 'transaction_details.product_id', '=', 'products.id')
                ->selectRaw('SUM(transaction_details.quantity * products.modal) as total_modal')
                ->value('total_modal');

            $transaction->total_modal = $totalCost ?? 0;
            $transaction->net_profit = $transaction->total_price_after - $transaction->total_modal;

            $totalRevenue += $transaction->total_price_after;
            $totalModal += $transaction->total_modal;
            $totalProfit += $transaction->net_profit;
        }

        return view('history.index', [
            'transactions' => $transactions,
            'month' => $month,
            'week' => $week,
            'totalRevenue' => $totalRevenue,
            'totalModal' => $totalModal,
            'totalProfit' => $totalProfit,
            'totalTransactions' => $totalTransactions,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

    public function show($id)
    {
        $transaction = Transaction::findOrFail($id);
        if (Auth::user()->role === 'admin') {
            $items = TransactionDetail::where('transaction_id', $id)->get();
        } elseif($transaction->user_id !== Auth::user()->id) {
            return redirect()->route('history.index')->with('error', 'Rincian invoice terbatas');
        } else {
            $items = TransactionDetail::where('transaction_id', $id)->get();
        }
        return view('history.show', compact('transaction', 'items'));
    }
}
