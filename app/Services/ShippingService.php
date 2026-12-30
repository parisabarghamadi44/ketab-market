<?php

namespace App\Services;

use App\Models\Order;

class ShippingService
{
    /**
     * محاسبه هزینه پست جداگانه برای هر فروشنده در سفارش
     */
    public function recalculateForOrder(Order $order, string $destinationProvince): void
    {
        $order->loadMissing(['items.book.user', 'shipments']);

        $destination = $this->normalizeProvince($destinationProvince);

        $itemsBySeller = $order->items->groupBy(function ($item) {
            return $item->book?->user_id ?? 0;
        });

        $shipments = [];
        $totalShipping = 0;

        foreach ($itemsBySeller as $sellerId => $sellerItems) {
            $origin = $this->resolveOriginProvince($sellerItems);
            [$distance, $cost] = $this->calculateCost($origin, $destination);

            $shipments[] = [
                'seller_id' => $sellerId ?: null,
                'origin_province' => $origin,
                'destination_province' => $destination,
                'distance_km' => $distance,
                'shipping_cost' => $cost,
            ];

            $totalShipping += $cost;
        }

        $order->shipments()->delete();

        foreach ($shipments as $shipment) {
            $order->shipments()->create($shipment);
        }

        $subtotal = $order->items->sum(function ($item) {
            return (float) $item->price * (int) $item->quantity;
        });

        $data = [
            'shipping_cost' => $totalShipping,
            'total_price' => $subtotal + $totalShipping,
        ];

        // با تغییر مبلغ، درخواست پرداخت قبلی باید باطل شود تا با مبلغ جدید ساخته شود
        if ($order->payment_authority) {
            $data['payment_authority'] = null;
        }

        $order->update($data);
    }

    /**
     * تعیین استان مبدأ: استان کتاب، سپس استان پروفایل فروشنده، در نهایت استان پیش‌فرض
     */
    private function resolveOriginProvince($items): string
    {
        foreach ($items as $item) {
            $bookProvince = trim((string) ($item->book?->province ?? ''));

            if ($this->isValidProvince($bookProvince)) {
                return $bookProvince;
            }
        }

        foreach ($items as $item) {
            $sellerProvince = trim((string) ($item->book?->user?->province ?? ''));

            if ($this->isValidProvince($sellerProvince)) {
                return $sellerProvince;
            }
        }

        return $this->defaultProvince();
    }

    /**
     * محاسبه فاصله (کیلومتر) و هزینه پست بین دو استان
     *
     * @return array{0: float, 1: int}
     */
    public function calculateCost(string $originProvince, string $destinationProvince): array
    {
        $origin = $this->normalizeProvince($originProvince);
        $destination = $this->normalizeProvince($destinationProvince);

        if ($origin === $destination) {
            $distance = 0.0;
        } else {
            $order = config('shipping.province_order', []);
            $matrix = config('shipping.distance_matrix', []);

            $originIndex = array_search($origin, $order, true);
            $destinationIndex = array_search($destination, $order, true);

            if (
                $originIndex !== false &&
                $destinationIndex !== false &&
                isset($matrix[$originIndex][$destinationIndex])
            ) {
                // فاصله جاده‌ای واقعی از جدول بین‌استانی
                $distance = (float) $matrix[$originIndex][$destinationIndex];
            } else {
                // حالت پشتیبان: فاصله خط مستقیم × ضریب جاده‌ای
                $originCoords = config("shipping.coordinates.{$origin}");
                $destinationCoords = config("shipping.coordinates.{$destination}");

                $straightDistance = $this->haversineKm($originCoords, $destinationCoords);
                $distance = round($straightDistance * (float) config('shipping.road_factor', 1), 1);
            }
        }

        $cost = config('shipping.base_fee') + ($distance * config('shipping.per_km'));

        return [$distance, (int) round($cost)];
    }

    private function haversineKm(array $from, array $to): float
    {
        $earthRadius = 6371;

        $latFrom = deg2rad((float) $from[0]);
        $lonFrom = deg2rad((float) $from[1]);
        $latTo = deg2rad((float) $to[0]);
        $lonTo = deg2rad((float) $to[1]);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) ** 2
            + cos($latFrom) * cos($latTo) * sin($lonDelta / 2) ** 2;

        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    private function normalizeProvince(string $province): string
    {
        $province = trim($province);

        return $this->isValidProvince($province) ? $province : $this->defaultProvince();
    }

    private function isValidProvince(string $province): bool
    {
        return $province !== '' && config("shipping.coordinates.{$province}") !== null;
    }

    private function defaultProvince(): string
    {
        $default = config('shipping.default_province', 'تهران');

        return config("shipping.coordinates.{$default}") !== null ? $default : 'تهران';
    }
}
