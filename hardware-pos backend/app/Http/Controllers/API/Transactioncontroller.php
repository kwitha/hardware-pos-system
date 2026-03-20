<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['cashier:id,name', 'items'])
            ->orderBy('created_at', 'desc');

        if ($request->user()->role === 'cashier') {
            $query->where('cashier_id', $request->user()->id);
        }
        if ($request->filled('cashier_id') && $request->user()->role === 'admin') {
            $query->where('cashier_id', $request->cashier_id);
        }
        if ($request->filled('status'))         $query->where('status', $request->status);
        if ($request->filled('payment_method')) $query->where('payment_method', $request->payment_method);
        if ($request->filled('date_from'))      $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to'))        $query->whereDate('created_at', '<=', $request->date_to);

        return response()->json($query->get());
    }

    public function show(Request $request, Transaction $transaction)
    {
        if ($request->user()->role === 'cashier' &&
            $transaction->cashier_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }
        $transaction->load(['cashier:id,name,email', 'items.product:id,name,sku']);
        return response()->json($transaction);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'payment_method'     => 'required|in:cash,card,mpesa',
            'amount_paid'        => 'required|numeric|min:0',
            'notes'              => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request) {
            $taxRate  = 16.00;
            $subtotal = 0;
            $items    = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                if ($product->stock < $item['quantity']) {
                    abort(422, "Insufficient stock for {$product->name}. Available: {$product->stock}");
                }
                $lineSubtotal = $product->price * $item['quantity'];
                $subtotal    += $lineSubtotal;
                $items[]      = [
                    'product'    => $product,
                    'quantity'   => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal'   => $lineSubtotal,
                ];
            }

            $taxAmount   = round($subtotal * ($taxRate / 100), 2);
            $total       = round($subtotal + $taxAmount, 2);
            $changeGiven = max(0, $request->amount_paid - $total);

            if ($request->amount_paid < $total) {
                abort(422, 'Amount paid is less than the total.');
            }

            $transaction = Transaction::create([
                'receipt_number' => 'RCP-' . strtoupper(Str::random(8)),
                'cashier_id'     => $request->user()->id,
                'subtotal'       => $subtotal,
                'tax_rate'       => $taxRate,
                'tax_amount'     => $taxAmount,
                'total'          => $total,
                'amount_paid'    => $request->amount_paid,
                'change_given'   => $changeGiven,
                'payment_method' => $request->payment_method,
                'status'         => 'completed',
                'notes'          => $request->notes,
            ]);

            foreach ($items as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $item['product']->id,
                    'product_name'   => $item['product']->name,
                    'unit_price'     => $item['unit_price'],
                    'quantity'       => $item['quantity'],
                    'subtotal'       => $item['subtotal'],
                ]);
                $item['product']->decrement('stock', $item['quantity']);
            }

            $transaction->load(['cashier:id,name', 'items']);
            return response()->json($transaction, 201);
        });
    }
}