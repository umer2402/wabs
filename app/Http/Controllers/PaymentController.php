<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;

class PaymentController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
    ) {
    }

    public function store(PaymentRequest $request, Order $order): RedirectResponse
    {
        $this->ensureBusinessOwnership($order);
        $data = $request->validated();

        if ($request->hasFile('payment_proof')) {
            $data['payment_proof'] = $request->file('payment_proof')->store('payments', 'public');
        }

        $this->orderService->recordPayment($order, $data, $this->user());

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Payment recorded successfully.');
    }
}
