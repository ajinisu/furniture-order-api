<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MonthlyClosure;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{/**
     * 受注一覧取得（GET /api/orders）
     * クエリパラメータ: target_month, status, customer_name
     */
    public function index(Request $request)
    {
        $query = Order::query();

        if ($request->filled('target_month')) {
            $query->where('target_month', $request->input('target_month'));
        }

        if ($request->has('status') && $request->input('status') !== '' && $request->input('status') !== null) {
            $query->where('status', (int) $request->input('status'));
        }

        if ($request->filled('customer_name')) {
            $query->where('customer_name', 'like', '%' . $request->input('customer_name') . '%');
        }

        $orders = $query->orderBy('order_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return response()->json($orders);
    }

    /**
     * 受注詳細取得（GET /api/orders/{order}）
     */
    public function show(Order $order)
    {
        return response()->json($order);
    }

    /**
     * 新規受注登録（POST /api/orders）
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'    => ['required', 'string', 'max:255'],
            'product_name'     => ['required', 'string', 'max:255'],
            'quantity'         => ['required', 'integer', 'min:1'],
            'order_date'       => ['required', 'date'],
            'has_arrival_date' => ['required', 'boolean'],
            'arrival_date'     => ['nullable', 'date', 'required_if:has_arrival_date,true'],
            'shipping_date'    => ['required', 'date'],
            'status'           => ['sometimes', 'integer', 'in:0,1'],
        ]);

        $targetMonth = Carbon::parse($validated['order_date'])->format('Y-m');

        if ($this->isMonthClosed($targetMonth)) {
            return response()->json([
                'message' => "{$targetMonth} は月次締め済みのため、新規登録できません。",
            ], 403);
        }

        $order = Order::create([
            ...$validated,
            'arrival_date' => $validated['has_arrival_date'] ? ($validated['arrival_date'] ?? null) : null,
            'status'       => $validated['status'] ?? 0,
            'target_month' => $targetMonth,
            'created_by'   => $request->user()?->id ?? 1, // TODO:認証実装後に $request->user()->id へ統一
        ]);

        return response()->json($order, 201);
    }

    /**
     * 受注更新（PUT /api/orders/{order}）
     */
    public function update(Request $request, Order $order)
    {
        if ($this->isMonthClosed($order->target_month)) {
            return response()->json([
                'message' => "{$order->target_month} は月次締め済みのため、編集できません。",
            ], 403);
        }

        $validated = $request->validate([
            'customer_name'    => ['required', 'string', 'max:255'],
            'product_name'     => ['required', 'string', 'max:255'],
            'quantity'         => ['required', 'integer', 'min:1'],
            'order_date'       => ['required', 'date'],
            'has_arrival_date' => ['required', 'boolean'],
            'arrival_date'     => ['nullable', 'date', 'required_if:has_arrival_date,true'],
            'shipping_date'    => ['required', 'date'],
            'status'           => ['required', 'integer', 'in:0,1'],
        ]);

        $newTargetMonth = Carbon::parse($validated['order_date'])->format('Y-m');

        if ($this->isMonthClosed($newTargetMonth)) {
            return response()->json([
                'message' => "{$newTargetMonth} は月次締め済みのため、日付を変更できません。",
            ], 403);
        }

        $order->update([
            ...$validated,
            'arrival_date' => $validated['has_arrival_date'] ? ($validated['arrival_date'] ?? null) : null,
            'target_month' => $newTargetMonth,
        ]);

        return response()->json($order);
    }

    /**
     * 受注削除（DELETE /api/orders/{order}）
     */
    public function destroy(Order $order)
    {
        if ($this->isMonthClosed($order->target_month)) {
            return response()->json([
                'message' => "{$order->target_month} は月次締め済みのため、削除できません。",
            ], 403);
        }

        $order->delete();

        return response()->json(['message' => '受注データを削除しました。']);
    }

    /**
     * 出荷予定日の計算API（POST /api/calculate-shipping-date）
     */
    public function calculateShippingDate(Request $request)
    {
        $startDateStr = $request->input('date');
        $days = $request->input('days', 2);
        $direction = $request->input('direction', 'forward');

        if (!$startDateStr) {
            return response()->json(['shipping_date' => null], 400);
        }

        $currentDate = Carbon::parse($startDateStr);
        $count = 0;

        $holidays = DB::table('holidays')->pluck('holiday_date')->toArray();

        while ($count < $days) {
            if ($direction === 'forward') {
                $currentDate->addDay();
            } else {
                $currentDate->subDay();
            }

            if ($currentDate->isWeekend()) {
                continue;
            }

            if (in_array($currentDate->format('Y-m-d'), $holidays)) {
                continue;
            }

            $count++;
        }

        return response()->json([
            'shipping_date' => $currentDate->format('Y-m-d')
        ]);
    }

    /**
     * 指定された対象月が月次締め済みかどうかを判定
     */
    private function isMonthClosed(string $targetMonth): bool
    {
        return MonthlyClosure::where('target_month', $targetMonth)->exists();
    }
}
