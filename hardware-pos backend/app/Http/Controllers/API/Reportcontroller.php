<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    private function dateRange(Request $request): array
    {
        $range = $request->get('range', 'today');

        return match ($range) {
            'today'  => [now()->startOfDay(),   now()->endOfDay()],
            'week'   => [now()->startOfWeek(),  now()->endOfWeek()],
            'month'  => [now()->startOfMonth(), now()->endOfMonth()],
            'custom' => [
                $request->filled('date_from') ? now()->parse($request->date_from)->startOfDay() : now()->startOfMonth(),
                $request->filled('date_to')   ? now()->parse($request->date_to)->endOfDay()     : now()->endOfDay(),
            ],
            default  => [now()->startOfDay(), now()->endOfDay()],
        };
    }

    public function summary(Request $request)
    {
        [$from, $to] = $this->dateRange($request);

        $transactions = Transaction::whereBetween('created_at', [$from, $to])
            ->where('status', 'completed');

        $totalRevenue     = $transactions->sum('total');
        $totalTax         = $transactions->sum('tax_amount');
        $transactionCount = $transactions->count();
        $averageOrder     = $transactionCount > 0 ? $totalRevenue / $transactionCount : 0;

        // Daily breakdown for chart
        $dailySales = Transaction::whereBetween('created_at', [$from, $to])
            ->where('status', 'completed')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'total_revenue'     => round($totalRevenue, 2),
            'total_tax'         => round($totalTax, 2),
            'transaction_count' => $transactionCount,
            'average_order'     => round($averageOrder, 2),
            'daily_sales'       => $dailySales,
        ]);
    }

    public function topProducts(Request $request)
    {
        [$from, $to] = $this->dateRange($request);

        $products = DB::table('transaction_items')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->whereBetween('transactions.created_at', [$from, $to])
            ->where('transactions.status', 'completed')
            ->select(
                'transaction_items.product_name',
                DB::raw('SUM(transaction_items.quantity) as total_quantity'),
                DB::raw('SUM(transaction_items.subtotal) as total_revenue')
            )
            ->groupBy('transaction_items.product_name')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->get();

        return response()->json($products);
    }

    public function byCashier(Request $request)
    {
        [$from, $to] = $this->dateRange($request);

        $cashiers = Transaction::whereBetween('created_at', [$from, $to])
            ->where('status', 'completed')
            ->join('users', 'transactions.cashier_id', '=', 'users.id')
            ->select(
                'users.name as cashier_name',
                DB::raw('SUM(transactions.total) as total_revenue'),
                DB::raw('COUNT(transactions.id) as transaction_count')
            )
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total_revenue')
            ->get();

        return response()->json($cashiers);
    }

    public function byCategory(Request $request)
    {
        [$from, $to] = $this->dateRange($request);

        $categories = DB::table('transaction_items')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->whereBetween('transactions.created_at', [$from, $to])
            ->where('transactions.status', 'completed')
            ->select(
                'categories.name as category_name',
                DB::raw('SUM(transaction_items.subtotal) as total_revenue'),
                DB::raw('SUM(transaction_items.quantity) as total_quantity')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_revenue')
            ->get();

        return response()->json($categories);
    }

    public function lowStock()
    {
        $products = Product::with('category')
            ->whereColumn('stock', '<=', 'low_stock_threshold')
            ->where('is_active', true)
            ->orderBy('stock')
            ->get()
            ->map(fn($p) => [
                'id'                  => $p->id,
                'name'                => $p->name,
                'sku'                 => $p->sku,
                'stock'               => $p->stock,
                'low_stock_threshold' => $p->low_stock_threshold,
                'category'            => $p->category?->name,
            ]);

        return response()->json($products);
    }
}