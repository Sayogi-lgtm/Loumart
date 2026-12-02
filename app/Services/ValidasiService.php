<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\ProdukModel;

final class ValidasiService
{
    public function __construct(private ProdukModel $products, private array $config = []) {}
    public function validasiCheckout(array $data): array
    {
        $errors = [];
        $items = $data['items'] ?? [];
        if (!is_array($items) || $items === []) $errors['items'] = 'Keranjang tidak boleh kosong.';
        foreach (is_array($items) ? $items : [] as $i => $item) {
            $qty = $item['qty'] ?? $item['quantity'] ?? null;
            if (filter_var($qty, FILTER_VALIDATE_INT) === false || (int)$qty < 1) $errors["items.$i.qty"] = 'Jumlah harus bilangan bulat minimal 1.';
            $product = $this->products->findById((int)($item['product_id'] ?? $item['id'] ?? 0));
            if (!$product) { $errors["items.$i.product_id"] = 'Produk tidak ditemukan atau tidak aktif.'; continue; }
            if ((int)$qty > (int)$product['stock']) $errors["items.$i.qty"] = 'Jumlah melebihi stok produk.';
        }
        if (mb_strlen(trim((string)($data['customer_name'] ?? ''))) < 3) $errors['customer_name'] = 'Nama minimal 3 karakter.';
        if (!preg_match('/^\d{10,15}$/', (string)($data['customer_phone'] ?? ''))) $errors['customer_phone'] = 'Nomor WA harus 10-15 digit angka.';
        if (trim((string)($data['shipping_address'] ?? '')) === '') $errors['shipping_address'] = 'Alamat wajib diisi.';
        $payments = $this->config['business']['allowed_payments'] ?? [];
        if (!in_array($data['payment_method'] ?? '', $payments, true)) $errors['payment_method'] = 'Metode pembayaran tidak terdaftar.';
        return $errors;
    }
    public function validasiProduk(array $data): array
    {
        $errors = [];
        foreach (['name','category','weight','image_url'] as $key) if (trim((string)($data[$key] ?? '')) === '') $errors[$key] = "Field $key wajib diisi.";
        foreach (['price','stock'] as $key) if (!isset($data[$key]) || filter_var($data[$key], FILTER_VALIDATE_INT) === false || (int)$data[$key] < 0) $errors[$key] = "Field $key harus bilangan bulat positif.";
        return $errors;
    }
}
