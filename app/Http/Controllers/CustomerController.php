<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Customer::forBusiness($this->business()->id)->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('whatsapp_number', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        return view('customers.index', [
            'customers' => $query->paginate(12)->withQueryString(),
            'filters' => $request->only('search'),
        ]);
    }

    public function create(): View
    {
        return view('customers.form', [
            'customer' => new Customer(),
        ]);
    }

    public function store(CustomerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['business_id'] = $this->business()->id;
        $data['whatsapp_normalized'] = app(\App\Services\PhoneNumberService::class)->normalize($data['whatsapp_number']);
        $data['is_vip'] = (bool) ($data['is_vip'] ?? false);

        Customer::create($data);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer): View
    {
        $this->ensureBusinessOwnership($customer);
        $customer->load(['orders' => fn ($query) => $query->latest('order_date')]);

        return view('customers.show', [
            'customer' => $customer,
            'totalOrders' => $customer->orders->count(),
            'totalPurchaseAmount' => (float) $customer->orders
                ->whereNotIn('order_status', ['Cancelled', 'Returned'])
                ->sum('total_amount'),
        ]);
    }

    public function edit(Customer $customer): View
    {
        $this->ensureBusinessOwnership($customer);

        return view('customers.form', compact('customer'));
    }

    public function update(CustomerRequest $request, Customer $customer): RedirectResponse
    {
        $this->ensureBusinessOwnership($customer);
        $data = $request->validated();
        $data['whatsapp_normalized'] = app(\App\Services\PhoneNumberService::class)->normalize($data['whatsapp_number']);
        $data['is_vip'] = (bool) ($data['is_vip'] ?? false);

        $customer->update($data);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $this->ensureBusinessOwnership($customer);
        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }
}
