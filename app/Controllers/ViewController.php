<?php
declare(strict_types=1);

namespace App\Controllers;

final class ViewController
{
    public function buyer(): void { require dirname(__DIR__,2).'/views/buyer/index.php'; }
    public function seller(): void { require dirname(__DIR__,2).'/views/seller/index.php'; }
}
