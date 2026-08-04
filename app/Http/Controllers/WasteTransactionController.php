<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWasteTransactionRequest;
use App\Models\CashTransaction;
use App\Models\Customer;
use App\Models\WasteTransaction;
use App\Models\WasteType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WasteTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();
        $status = $request->string('status')->trim()->value();
        $category = $request->string('category')->trim()->value();
        $date = $request->string('date')->trim()->value();
        $validDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) === 1;
        $parsedDate = null;

        if ($validDate) {
            try {
                $parsedDate = Carbon::createFromFormat('!Y-m-d', $date);
            } catch (\Throwable) {
                $parsedDate = null;
            }
        }

        $transactions = WasteTransaction::query()
            ->select(['id', 'transaction_code', 'customer_id', 'total_weight', 'total_amount', 'status', 'created_at'])
            ->with([
                'customer:id,name,member_code',
                'items:id,waste_transaction_id,waste_type_id,weight,unit_price,subtotal',
                'items.wasteType:id,name,category',
            ])
            ->when($search, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('transaction_code', 'like', "%{$search}%")
                        ->orWhereHas('customer', function (Builder $query) use ($search): void {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('member_code', 'like', "%{$search}%");
                        });
                });
            })
            ->when(in_array($status, ['completed', 'pending', 'cancelled'], true), fn (Builder $query) => $query->where('status', $status))
            ->when($category, fn (Builder $query) => $query->whereHas('items.wasteType', fn (Builder $query) => $query->where('category', $category)))
            ->when($parsedDate, fn (Builder $query) => $query->whereDate('created_at', $parsedDate))
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        $totalTransactions = WasteTransaction::query()->count();
        $monthTransactions = WasteTransaction::query()->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count();
        $totalWeight = (float) WasteTransaction::query()->sum('total_weight');
        $totalAmount = (int) WasteTransaction::query()->sum('total_amount');
        $selectedTransaction = $request->filled('detail')
            ? WasteTransaction::query()->with(['customer', 'items.wasteType'])->findOrFail($request->integer('detail'))
            : null;
        $categories = WasteType::query()->select('category')->distinct()->orderBy('category')->pluck('category');

        return view('transactions.history', compact(
            'transactions',
            'totalTransactions',
            'monthTransactions',
            'totalWeight',
            'totalAmount',
            'selectedTransaction',
            'categories',
        ));
    }

    public function create(): View
    {
        $customers = Customer::active()->orderBy('name')->get();
        $wasteTypes = WasteType::active()->orderBy('name')->get();
        $selectedCustomer = $customers->first();

        return view('transactions.create', compact('customers', 'wasteTypes', 'selectedCustomer'));
    }

    public function store(StoreWasteTransactionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated): void {
            $customer = Customer::query()
                ->whereKey($validated['customer_id'])
                ->where('is_active', true)
                ->lockForUpdate()
                ->firstOrFail();

            $items = collect($validated['items']);
            $wasteTypes = WasteType::active()
                ->whereKey($items->pluck('waste_type_id'))
                ->get()
                ->keyBy('id');

            if ($wasteTypes->count() !== $items->pluck('waste_type_id')->unique()->count()) {
                throw (new ModelNotFoundException)->setModel(WasteType::class);
            }

            $lineItems = $items->map(function (array $item) use ($wasteTypes): array {
                $wasteType = $wasteTypes->get($item['waste_type_id']);
                $weight = round((float) $item['weight'], 2);
                $unitPrice = (int) $wasteType->buying_price;

                return [
                    'waste_type_id' => $wasteType->id,
                    'weight' => $weight,
                    'unit_price' => $unitPrice,
                    'subtotal' => (int) round($weight * $unitPrice),
                ];
            });

            $transaction = WasteTransaction::create([
                'transaction_code' => 'TRX-'.now()->format('ymdHis').'-'.Str::upper(Str::random(4)),
                'customer_id' => $customer->id,
                'total_weight' => $lineItems->sum('weight'),
                'total_amount' => $lineItems->sum('subtotal'),
                'status' => 'completed',
            ]);

            $transaction->items()->createMany($lineItems->all());
            $customer->increment('balance', $transaction->total_amount);

            CashTransaction::create([
                'transaction_code' => 'KAS-'.now()->format('ymdHis').'-'.Str::upper(Str::random(4)),
                'description' => 'Pembelian sampah nasabah '.$customer->name,
                'category' => 'Pembelian Sampah Nasabah',
                'type' => 'expense',
                'amount' => $transaction->total_amount,
                'transaction_date' => today(),
                'waste_transaction_id' => $transaction->id,
            ]);
        });

        return to_route('transactions.create')->with('success', 'Transaksi berhasil disimpan.');
    }
}
