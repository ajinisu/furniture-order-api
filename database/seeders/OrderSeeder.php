<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {

        DB::table('orders')->insert([
            [
                // 10月・出荷済・着日指定あり（2026-10-27着 → 2営業日前は10-23）
                'customer_name'    => '株式会社インテリア山田',
                'product_name'     => 'カスタムダイニングテーブル',
                'quantity'         => 1,
                'order_date'       => '2026-10-20',
                'has_arrival_date' => true,
                'arrival_date'     => '2026-10-27',
                'shipping_date'    => '2026-10-23',
                'status'           => 1,
                'target_month'     => '2026-10',
                'created_by'       => 1,
            ],
            [
                // 10月・出荷済・着日指定なし（2026-10-28受注 → 2営業日後は10-30）
                'customer_name'    => '佐藤デザイン事務所',
                'product_name'     => 'オーク材ワークデスク',
                'quantity'         => 3,
                'order_date'       => '2026-10-28',
                'has_arrival_date' => false,
                'arrival_date'     => null,
                'shipping_date'    => '2026-10-30',
                'status'           => 1,
                'target_month'     => '2026-10',
                'created_by'       => 1,
            ],
            [
                // 11月・未出荷・着日指定なし（11/3文化の日スキップ → 11/5出荷）
                'customer_name'    => '高橋建築設計株式会社',
                'product_name'     => 'オーダーメイド本棚',
                'quantity'         => 2,
                'order_date'       => '2026-11-02',
                'has_arrival_date' => false,
                'arrival_date'     => null,
                'shipping_date'    => '2026-11-05',
                'status'           => 0,
                'target_month'     => '2026-11',
                'created_by'       => 1,
            ],
            [
                // 11月・出荷済・着日指定あり（11/10着 → 土日スキップで11/6出荷）
                'customer_name'    => '株式会社インテリア山田',
                'product_name'     => 'オーク材ワークデスク',
                'quantity'         => 2,
                'order_date'       => '2026-11-02',
                'has_arrival_date' => true,
                'arrival_date'     => '2026-11-10',
                'shipping_date'    => '2026-11-06',
                'status'           => 1,
                'target_month'     => '2026-11',
                'created_by'       => 2,
            ],
            [
                // 12月・未出荷・着日指定なし（12/4受注 → 土日スキップで12/8出荷）
                'customer_name'    => '鈴木リビングスタジオ',
                'product_name'     => 'カスタムダイニングテーブル',
                'quantity'         => 1,
                'order_date'       => '2026-12-04',
                'has_arrival_date' => false,
                'arrival_date'     => null,
                'shipping_date'    => '2026-12-08',
                'status'           => 0,
                'target_month'     => '2026-12',
                'created_by'       => 1,
            ],
        ]);
    }
}