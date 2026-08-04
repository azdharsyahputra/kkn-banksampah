<?php

namespace App\Http\Controllers;

use App\Models\CashTransaction;
use App\Models\Customer;
use App\Models\WasteTransaction;
use App\Models\WasteTransactionItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now();
        $cashIncome = (int) CashTransaction::query()->where('type', 'income')->sum('amount');
        $cashExpense = (int) CashTransaction::query()->where('type', 'expense')->sum('amount');
        $totalWeight = (float) WasteTransaction::query()->where('status', 'completed')->sum('total_weight');
        $activeCustomers = Customer::active()->count();
        $totalTransactions = WasteTransaction::query()->count();
        $stats = [
            ['label' => 'Total Kas Bank Sampah', 'value' => 'Rp '.number_format($cashIncome - $cashExpense, 0, ',', '.'), 'change' => 'Saldo neto', 'icon' => 'bank', 'tone' => 'green'],
            ['label' => 'Total Sampah Terkumpul (Kg)', 'value' => number_format($totalWeight, 1, ',', '.'), 'change' => 'Akumulasi selesai', 'icon' => 'recycle', 'tone' => 'emerald'],
            ['label' => 'Nasabah Aktif', 'value' => number_format($activeCustomers, 0, ',', '.'), 'change' => 'Status aktif', 'icon' => 'users', 'tone' => 'amber'],
            ['label' => 'Total Transaksi', 'value' => number_format($totalTransactions, 0, ',', '.'), 'change' => 'Semua status', 'icon' => 'receipt', 'tone' => 'slate'],
        ];

        $latestTransactions = WasteTransaction::query()
            ->select(['id', 'transaction_code', 'customer_id', 'total_weight', 'total_amount', 'status', 'created_at'])
            ->with(['customer:id,name,member_code', 'items:id,waste_transaction_id,waste_type_id', 'items.wasteType:id,name,category'])
            ->latest('created_at')
            ->limit(5)
            ->get();

        $periodStart = $today->copy()->startOfMonth()->subMonths(6);
        $periodEnd = $today->copy()->endOfMonth();
        $periodTransactions = WasteTransaction::query()
            ->select(['total_weight', 'created_at'])
            ->where('status', 'completed')
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->get();
        $monthlyCollection = collect(range(6, 0))->map(function (int $offset) use ($today, $periodTransactions): array {
            $month = $today->copy()->subMonths($offset);

            return [
                'label' => $month->format('M'),
                'total' => (float) $periodTransactions->filter(fn (WasteTransaction $transaction): bool => $transaction->created_at->isSameMonth($month))->sum('total_weight'),
            ];
        });
        $maxMonthlyCollection = max(1, $monthlyCollection->max('total'));

        $distributionItems = WasteTransactionItem::query()
            ->select(['id', 'waste_transaction_id', 'waste_type_id', 'weight'])
            ->with('wasteType:id,name,category')
            ->whereHas('transaction', fn (Builder $query) => $query->where('status', 'completed')->whereBetween('created_at', [$periodStart, $periodEnd]))
            ->get();
        $distributionTotal = max(1, (float) $distributionItems->sum('weight'));
        $distribution = $distributionItems->groupBy(fn (WasteTransactionItem $item): string => $item->wasteType?->category ?? 'Lainnya')
            ->map(fn ($items, string $category): array => ['label' => $category, 'percentage' => (int) round(($items->sum('weight') / $distributionTotal) * 100)])
            ->sortByDesc('percentage')
            ->take(4)
            ->values();

        $cashPeriod = CashTransaction::query()
            ->select(['type', 'amount', 'transaction_date'])
            ->whereBetween('transaction_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->get();
        $cashChart = collect(range(6, 0))->map(function (int $offset) use ($today, $cashPeriod): array {
            $month = $today->copy()->subMonths($offset);

            return [
                'label' => $month->format('M'),
                'income' => (int) $cashPeriod->where('type', 'income')->filter(fn (CashTransaction $transaction): bool => $transaction->transaction_date->isSameMonth($month))->sum('amount'),
                'expense' => (int) $cashPeriod->where('type', 'expense')->filter(fn (CashTransaction $transaction): bool => $transaction->transaction_date->isSameMonth($month))->sum('amount'),
            ];
        });

        return view('dashboard', compact('stats', 'latestTransactions', 'monthlyCollection', 'maxMonthlyCollection', 'distribution', 'cashChart'));
    }
}
