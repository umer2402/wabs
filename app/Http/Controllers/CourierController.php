<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourierRequest;
use App\Models\Courier;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourierController extends Controller
{
    public function index(): View
    {
        return view('couriers.index', [
            'couriers' => Courier::forBusiness($this->business()->id)->latest()->paginate(12),
            'courier' => new Courier(),
        ]);
    }

    public function store(CourierRequest $request): RedirectResponse
    {
        Courier::create([
            ...$request->validated(),
            'business_id' => $this->business()->id,
        ]);

        return redirect()
            ->route('couriers.index')
            ->with('success', 'Courier saved successfully.');
    }

    public function edit(Courier $courier): View
    {
        $this->ensureBusinessOwnership($courier);

        return view('couriers.index', [
            'couriers' => Courier::forBusiness($this->business()->id)->latest()->paginate(12),
            'courier' => $courier,
        ]);
    }

    public function update(CourierRequest $request, Courier $courier): RedirectResponse
    {
        $this->ensureBusinessOwnership($courier);
        $courier->update($request->validated());

        return redirect()
            ->route('couriers.index')
            ->with('success', 'Courier updated successfully.');
    }

    public function destroy(Courier $courier): RedirectResponse
    {
        $this->ensureBusinessOwnership($courier);
        $courier->delete();

        return redirect()
            ->route('couriers.index')
            ->with('success', 'Courier deleted successfully.');
    }
}
