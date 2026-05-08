<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderStatusRequest;
use App\Http\Requests\OrderStoreRequest;
use App\Models\Customer;
use App\Models\Courier;
use App\Models\Order;
use App\Models\Product;
use App\Models\WhatsAppTemplate;
use App\Services\OrderService;
use App\Services\WhatsAppService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly WhatsAppService $whatsAppService,
    ) {
    }

    public function index(Request $request): View
    {
        $query = Order::forBusiness($this->business()->id)
            ->with(['customer', 'courier', 'creator'])
            ->latest('order_date');

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($customerQuery) => $customerQuery
                        ->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('whatsapp_number', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('order_status', $request->string('status'));
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->integer('customer_id'));
        }

        if ($request->filled('city')) {
            $query->where('shipping_city', $request->string('city'));
        }

        if ($request->filled('from_date')) {
            $query->whereDate('order_date', '>=', $request->date('from_date')->toDateString());
        }

        if ($request->filled('to_date')) {
            $query->whereDate('order_date', '<=', $request->date('to_date')->toDateString());
        }

        return view('orders.index', [
            'orders' => $query->paginate(12)->withQueryString(),
            'customers' => Customer::forBusiness($this->business()->id)->orderBy('customer_name')->get(),
            'filters' => $request->only(['search', 'status', 'customer_id', 'city', 'from_date', 'to_date']),
        ]);
    }

    public function create(): View
    {
        return view('orders.form', [
            'order' => new Order([
                'order_date' => now()->toDateString(),
                'order_status' => optional($this->business()->settings)->default_order_status ?? 'New',
                'payment_method' => 'COD',
            ]),
            'customers' => Customer::forBusiness($this->business()->id)->orderBy('customer_name')->get(),
            'products' => Product::forBusiness($this->business()->id)->where('status', 'active')->orderBy('product_name')->get(),
            'couriers' => Courier::forBusiness($this->business()->id)->where('status', 'active')->orderBy('courier_name')->get(),
        ]);
    }

    public function store(OrderStoreRequest $request): RedirectResponse
    {
        $order = $this->orderService->create($this->business(), $request->validated(), $this->user());

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Order created successfully.');
    }

    public function show(Order $order): View
    {
        $this->ensureBusinessOwnership($order);
        $order->load([
            'customer',
            'items.product',
            'payments.creator',
            'statusHistories.changedBy',
            'courier',
            'creator',
        ]);

        return view('orders.show', [
            'order' => $order,
            'templates' => WhatsAppTemplate::forBusiness($this->business()->id)->where('status', 'active')->orderBy('template_name')->get(),
        ]);
    }

    public function edit(Order $order): View
    {
        $this->ensureBusinessOwnership($order);
        $order->load(['customer', 'courier']);

        return view('orders.edit', [
            'order' => $order,
            'couriers' => Courier::forBusiness($this->business()->id)->where('status', 'active')->orderBy('courier_name')->get(),
        ]);
    }

    public function update(OrderStatusRequest $request, Order $order): RedirectResponse
    {
        $this->ensureBusinessOwnership($order);
        $order = $this->orderService->updateStatus($order, $request->validated(), $this->user());

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Order updated successfully.');
    }

    public function invoice(Order $order): View
    {
        $this->ensureBusinessOwnership($order);
        $order->load(['business.settings', 'customer', 'items.product', 'courier']);

        return view('orders.invoice', compact('order'));
    }

    public function invoicePdf(Order $order)
    {
        $this->ensureBusinessOwnership($order);
        $order->load(['business.settings', 'customer', 'items.product', 'courier']);

        return Pdf::loadView('orders.invoice-pdf', compact('order'))
            ->setPaper('a4')
            ->download("{$order->order_number}.pdf");
    }

    public function whatsapp(Request $request, Order $order): RedirectResponse
    {
        $this->ensureBusinessOwnership($order);

        $template = null;

        if ($request->filled('template_id')) {
            $template = WhatsAppTemplate::forBusiness($this->business()->id)
                ->findOrFail($request->integer('template_id'));
        } else {
            $template = $this->resolveDefaultTemplate($order);
        }

        $messageBody = $request->string('message')->toString() ?: null;
        $payload = $this->whatsAppService->prepareOrderMessage($order, $template, $messageBody);
        $this->whatsAppService->logClickToSend($order, $template, $payload['message_body'], $this->user());

        return redirect()->away($payload['link']);
    }

    private function resolveDefaultTemplate(Order $order): ?WhatsAppTemplate
    {
        $settings = $this->business()->settings;

        if ($settings?->default_whatsapp_template_id) {
            return WhatsAppTemplate::forBusiness($this->business()->id)
                ->find($settings->default_whatsapp_template_id);
        }

        $typeMap = [
            'Confirmed' => 'Order Confirmation',
            'Packed' => 'Order Packed',
            'Shipped' => 'Order Shipped',
            'Delivered' => 'Order Delivered',
        ];

        $templateType = $typeMap[$order->order_status] ?? 'Custom';

        return $this->whatsAppService->defaultTemplateForBusiness($this->business(), $templateType);
    }
}
