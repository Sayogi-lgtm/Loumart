<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\SellerGuard;
use App\Models\StoreModel;

final class StoreController
{
    public function __construct(private StoreModel $model) {}
    public function index(): never { Response::json($this->model->getStoreConfig()); }
    public function updateHero(Request $r): never { SellerGuard::requireSeller($r); $this->model->updateHeroNav($r->input()); Response::json(['message'=>'Hero diperbarui.']); }
    public function updateBanners(Request $r): never
    {
        SellerGuard::requireSeller($r);
        $d=$r->input(); if (!isset($d['banners']) || !is_array($d['banners'])) Response::error('banners harus berupa array.',422);
        $this->model->updateBanners($d['banners']); Response::json(['message'=>'Banner diperbarui.']);
    }
    public function uploadImage(Request $r): never
    {
        SellerGuard::requireSeller($r);
        if (!isset($_FILES['image']) || $_FILES['image']['error']!==UPLOAD_ERR_OK) Response::error('File gambar gagal diunggah.',422);
        $f=$_FILES['image']; $mime=(new \finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'][$mime]??null;
        if (!$ext || $f['size']>5*1024*1024) Response::error('Gunakan JPG, PNG, WEBP, atau GIF maksimal 5MB.',422);
        $dir=dirname(__DIR__,2).'/public/uploads'; if (!is_dir($dir)) mkdir($dir,0775,true);
        $name=bin2hex(random_bytes(16)).'.'.$ext;
        if (!move_uploaded_file($f['tmp_name'],$dir.'/'.$name)) Response::error('Gagal menyimpan gambar.',500);
        Response::json(['url'=>'/uploads/'.$name],201);
    }
}
