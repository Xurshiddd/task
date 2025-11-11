<?php

namespace App\Services;

use App\Models\Promocode;
use DB;

class OrderService
{
    public function createOrder(array $data): void
    {
        $user = auth()->user();
        $collectionIds = $data['collection_ids'] ?? [];
        $promocode = Promocode::where('code',$data['promocode'])->first() ?? null;
        $productsTotal = 0;
        try {
            DB::beginTransaction();
        if (!empty($collectionIds)) {
            // Try fast DB sum (works if products table has collection_id)
            try {
                $productsTotal = DB::table('products')
                    ->join('collection_products', 'products.id', '=', 'collection_products.product_id')
                    ->whereIn('collection_products.collection_id', $collectionIds)
                    ->sum('products.price');
            } catch (\Throwable $e) {
                $collections = \App\Models\Collection::whereIn('id', $collectionIds)
                    ->with('products')
                    ->get();

                $productsTotal = $collections->flatMap(function ($c) {
                    return $c->products ?? collect();
                })->sum(function ($p) {
                    return (float) ($p->price ?? 0);
                });
            }
            if ($promocode != null) {
                if (!$promocode->is_active ||
                    ($promocode->expires_at != null && $promocode->expires_at < now())) {
                    $promocode = null;
                }else {
                    // discount_percent
                    $productsTotal = $productsTotal - ($productsTotal * $promocode->discount_percent / 100);
                }
            }
        }
        if ($user->subscriptions()->exists()) {
            $subscription = DB::table('subscriptions')
                ->join('user_subscriptions', 'subscriptions.id', '=', 'user_subscriptions.subscription_id')
                ->where('user_subscriptions.user_id', $user->id)
                ->select('subscriptions.discount_percent', 'user_subscriptions.duration_months')
                ->first();
            if ($subscription && $subscription->discount_percent > 0) {
                $productsTotal = $productsTotal - ($productsTotal * $subscription->discount_percent / 100);
                DB::table('user_subscriptions')
                     ->where('user_id', $user->id)
                     ->decrement('duration_months', 1);

            }

        }
        DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('Order creation failed: ' . $e->getMessage());
            throw $e;
        }
    }
}
