<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWasteTypeRequest;
use App\Http\Requests\UpdateWasteTypeRequest;
use App\Models\WasteType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class WasteTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $wasteTypes = WasteType::query()
            ->when($request->string('search')->trim()->value(), function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn (Builder $query) => $query->where('is_active', $request->boolean('status')))
            ->latest()
            ->paginate(10)
            ->withQueryString();
        $activeCount = WasteType::active()->count();
        $totalCount = WasteType::query()->count();
        $lastUpdated = WasteType::query()->latest('updated_at')->value('updated_at');
        $lastUpdated = $lastUpdated ? Carbon::parse($lastUpdated) : null;
        $editingWasteType = $request->filled('edit')
            ? WasteType::query()->findOrFail($request->integer('edit'))
            : null;

        return view('prices.index', compact('wasteTypes', 'activeCount', 'totalCount', 'lastUpdated', 'editingWasteType'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWasteTypeRequest $request): RedirectResponse
    {
        WasteType::create($request->validated());

        return to_route('prices.index')->with('success', 'Jenis sampah berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWasteTypeRequest $request, WasteType $wasteType): RedirectResponse
    {
        $wasteType->update($request->validated());

        return to_route('prices.index')->with('success', 'Jenis sampah berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WasteType $wasteType): RedirectResponse
    {
        $wasteType->delete();

        return to_route('prices.index')->with('success', 'Jenis sampah berhasil dihapus.');
    }
}
