<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\SellerGuard;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Services\HitungService;
use App\Services\ValidasiService;

final class PesananController
{
    public function __construct(private PesananModel $model,private ProdukModel $products,private ValidasiService $validator,private HitungService $calculator) {}
    public function index(Request $r): never
    {
        if (($r->query()['mine'] ?? null) === '1') {
            $user = $r->user();
            if ($user === null) Response::error('Silakan masuk untuk melihat riwayat pesanan.', 401);
            if (($user['role'] ?? null) !== 'buyer') Response::error('Riwayat ini khusus akun pembeli.', 403);
            Response::json($this->model->getMineWithItems((int)$user['id']));
        }
        SellerGuard::requireSeller($r);
        Response::json($this->model->getAll());
    }
    public function show(string $id, Request $r): never
    {
        $user = $r->user();
        if ($user === null) Response::error('Silakan masuk untuk melihat pesanan.', 401);
        $order = $this->model->findById($id);
        if (!$order) Response::error('Pesanan tidak ditemukan.',404);
        if (($user['role'] ?? null) !== 'seller' && (int)($order['user_id'] ?? 0) !== (int)$user['id']) {
            Response::error('Akses ditolak: pesanan ini bukan milik akun Anda.', 403);
        }
        Response::json($order);
    }
    public function store(Request $r): never
    {
        $d=$r->input(); $errors=$this->validator->validasiCheckout($d); if ($errors) Response::error('Data checkout tidak valid.',422,$errors);
        $items=[];
        foreach ($d['items'] as $item) {
            $id=(int)($item['product_id']??$item['id']); $product=$this->products->findById($id);
            $items[]=['product_id'=>$id,'qty'=>(int)($item['qty']??$item['quantity']),'price'=>(int)$product['price']];
        }
        $totals=$this->calculator->hitung($items,$d['voucher_code']??null);
        try {
            $user = $r->user();
            $userId = ($user['role'] ?? null) === 'buyer' ? (int)$user['id'] : null;
            $id=$this->model->createOrderWithTransaction(array_merge($d,$totals,['user_id'=>$userId]),$items);
            Response::json(['id'=>$id,'totals'=>$totals,'order'=>$this->model->findById($id)],201);
        } catch (\Throwable $e) { Response::error($e->getMessage(),422); }
    }
    public function updateStatus(string $id,Request $r): never
    {
        SellerGuard::requireSeller($r);
        $d=$r->input(); $statuses=require dirname(__DIR__,2).'/config/app.php'; $allowed=$statuses['business']['allowed_order_statuses'];
        if (!in_array($d['status']??null,$allowed,true)) Response::error('Status pesanan tidak valid.',422);
        if (!$this->model->updateStatus($id,$d['status'],$d['courier_note']??null)) Response::error('Pesanan tidak ditemukan.',404);
        Response::json(['message'=>'Status pesanan diperbarui.']);
    }
}
