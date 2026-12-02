<?php
declare(strict_types=1);

namespace App\Services;

final class HitungService
{
    public function __construct(private array $config = []) {}
    public function hitung(array $items, ?string $voucher = null): array
    {
        $subtotal = 0;
        foreach ($items as $item) $subtotal += (int)($item['price'] ?? 0) * (int)($item['qty'] ?? $item['quantity'] ?? 0);
        $business = $this->config['business'] ?? [];
        $voucherCode = (string)($business['voucher_code'] ?? 'LOUMARTHEMAT');
        $discount = $voucher !== null && strcasecmp(trim($voucher), $voucherCode) === 0
            ? (int)ceil($subtotal * (float)($business['voucher_discount_rate'] ?? 0.10)) : 0;
        $freeMin = (int)($business['free_shipping_min'] ?? 100000);
        $shipping = ($subtotal >= $freeMin || $subtotal === 0) ? 0 : (int)($business['shipping_cost'] ?? 10000);
        return ['subtotal'=>$subtotal,'discount_amount'=>$discount,'shipping_cost'=>$shipping,'grand_total'=>$subtotal-$discount+$shipping];
    }
}
