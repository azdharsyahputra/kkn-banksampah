<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCashTransactionRequest;
use App\Models\CashTransaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CashTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();
        $type = $request->string('type')->trim()->value();
        $date = $request->string('date')->trim()->value();
        $validDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) === 1;

        $cashTransactions = CashTransaction::query()
            ->select(['id', 'transaction_code', 'description', 'category', 'type', 'amount', 'transaction_date', 'waste_transaction_id'])
            ->when($search, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('transaction_code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when(in_array($type, ['income', 'expense'], true), fn (Builder $query) => $query->where('type', $type))
            ->when($validDate, fn (Builder $query) => $query->whereDate('transaction_date', $date))
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $income = (int) CashTransaction::query()->where('type', 'income')->sum('amount');
        $expense = (int) CashTransaction::query()->where('type', 'expense')->sum('amount');
        $monthIncome = (int) CashTransaction::query()->where('type', 'income')->whereBetween('transaction_date', [now()->startOfMonth(), now()->endOfMonth()])->sum('amount');
        $monthExpense = (int) CashTransaction::query()->where('type', 'expense')->whereBetween('transaction_date', [now()->startOfMonth(), now()->endOfMonth()])->sum('amount');
        $categories = CashTransaction::query()->select('category')->distinct()->orderBy('category')->pluck('category');

        return view('cash.index', compact('cashTransactions', 'income', 'expense', 'monthIncome', 'monthExpense', 'categories'));
    }

    public function store(StoreCashTransactionRequest $request): RedirectResponse
    {
        CashTransaction::create([
            ...$request->validated(),
            'transaction_code' => 'KAS-'.now()->format('ymdHis').'-'.Str::upper(Str::random(4)),
        ]);

        return to_route('cash.index')->with('success', 'Transaksi kas berhasil disimpan.');
    }
}
