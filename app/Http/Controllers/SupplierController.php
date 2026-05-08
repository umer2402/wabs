<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(): View
    {
        return view('suppliers.index', [
            'suppliers' => Supplier::forBusiness($this->business()->id)->latest()->paginate(12),
            'supplier' => new Supplier([
                'status' => 'active',
            ]),
        ]);
    }

    public function store(SupplierRequest $request): RedirectResponse
    {
        Supplier::create([
            ...$request->validated(),
            'business_id' => $this->business()->id,
        ]);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier saved successfully.');
    }

    public function edit(Supplier $supplier): View
    {
        $this->ensureBusinessOwnership($supplier);

        return view('suppliers.index', [
            'suppliers' => Supplier::forBusiness($this->business()->id)->latest()->paginate(12),
            'supplier' => $supplier,
        ]);
    }

    public function update(SupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $this->ensureBusinessOwnership($supplier);
        $supplier->update($request->validated());

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        $this->ensureBusinessOwnership($supplier);
        $supplier->delete();

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier deleted successfully.');
    }
}
