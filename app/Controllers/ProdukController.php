<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\SellerGuard;
use App\Models\ProdukModel;
use App\Services\ValidasiService;

final class ProdukController
{
    public function __construct(private ProdukModel $model,private ValidasiService $validator) {}
    public function index(): never { Response::json($this->model->getAll()); }
    public function store(Request $r): never
    {
        SellerGuard::requireSeller($r);
        $d=$r->input(); $e=$this->validator->validasiProduk($d); if ($e) Response::error('Validasi produk gagal.',422,$e);
        Response::json(['id'=>$this->model->create($d)],201);
    }
    public function update(string $id,Request $r): never
    {
        SellerGuard::requireSeller($r);
        $d=$r->input(); $e=$this->validator->validasiProduk($d); if ($e) Response::error('Validasi produk gagal.',422,$e);
        if (!$this->model->update((int)$id,$d)) Response::error('Produk tidak ditemukan.',404);
        Response::json(['message'=>'Produk diperbarui.']);
    }
    public function destroy(string $id, Request $r): never
    {
        SellerGuard::requireSeller($r);
        try { if (!$this->model->delete((int)$id)) Response::error('Produk tidak ditemukan.',404); }
        catch (\PDOException) { Response::error('Produk telah digunakan dalam pesanan dan tidak dapat dihapus.',409); }
        Response::json(['message'=>'Produk dihapus.']);
    }

    public function quickRestock(Request $req, int $id): never
    {
        SellerGuard::requireSeller($req);
        $data = $req->input();
        $amount = filter_var($data['amount'] ?? 20, FILTER_VALIDATE_INT);
        if ($amount === false || $amount < 1 || $amount > 10000) {
            Response::error('Jumlah restock harus bilangan bulat antara 1 dan 10.000.', 422);
        }
        $product = $this->model->findById($id);
        if (!$product) Response::error('Produk tidak ditemukan.', 404);
        $this->model->addStock($id, $amount);
        $updated = $this->model->findById($id);
        Response::json(['message' => "Stok {$product['name']} berhasil ditambah {$amount}.", 'product' => $updated]);
    }
}
