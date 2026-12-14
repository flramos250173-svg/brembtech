<?php

namespace App\Support;

use App\Models\Order;
use Carbon\CarbonImmutable;

class SellerOrderTrendReport
{
    public static function periods(): array
    {
        $now = CarbonImmutable::now('Asia/Manila');
        return [
            'current' => [$now->subDays(30), $now],
            'previous' => [$now->subDays(60), $now->subDays(30)],
        ];
    }

    public static function forSeller(int $sellerId, ?array $periods = null): array
    {
        $periods ??= self::periods();
        $result = [];

        foreach ($periods as $key => [$from, $to]) {
            $query = Order::whereHas('items', fn ($items) => $items->where('seller_id', $sellerId))
                ->where('created_at', '>=', $from->utc()->toDateTimeString())
                ->where('created_at', '<', $to->utc()->toDateTimeString());
            $result[$key] = [
                'orders' => (clone $query)->count(),
                'buyers' => (clone $query)->distinct()->count('buyer_id'),
                'cancelled' => (clone $query)->where('status', 'cancelled')->count(),
            ];
        }

        foreach (['orders', 'buyers', 'cancelled'] as $metric) {
            $previous = $result['previous'][$metric];
            $current = $result['current'][$metric];
            $result['change'][$metric] = $previous === 0
                ? ($current === 0 ? 0 : null)
                : (($current - $previous) / $previous) * 100;
        }

        foreach (['current', 'previous'] as $period) {
            $orders = $result[$period]['orders'];
            $result[$period]['cancellation_rate'] = $orders > 0
                ? ($result[$period]['cancelled'] / $orders) * 100
                : 0;
        }

        return $result;
    }

    public static function periodLabels(?array $periods = null): array
    {
        $periods ??= self::periods();
        return [
            'current' => $periods['current'][0]->format('M d, Y') . ' – ' . $periods['current'][1]->format('M d, Y'),
            'previous' => $periods['previous'][0]->format('M d, Y') . ' – ' . $periods['previous'][1]->format('M d, Y'),
        ];
    }
}
