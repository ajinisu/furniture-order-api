<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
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
}
