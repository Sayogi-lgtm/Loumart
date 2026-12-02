<?php
declare(strict_types=1);

namespace App\Models;

use PDO;
use RuntimeException;

final class PesananModel
{
    public function __construct(private PDO $db) {}
    public function getAll(): array { return $this->db->query('SELECT * FROM `orders` ORDER BY created_at DESC')->fetchAll(); }
    public function getMineWithItems(int $userId): array
    {
        $s = $this->db->prepare('SELECT * FROM `orders` WHERE user_id = :user_id ORDER BY created_at DESC');
        $s->execute(['user_id' => $userId]);
        $orders = $s->fetchAll();
        $items = $this->db->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id');
        foreach ($orders as &$order) {
            $items->execute([$order['id']]);
            $order['items'] = $items->fetchAll();
        }
        unset($order);
        return $orders;
    }
    public function findById(string $id): ?array
    {
        $s=$this->db->prepare('SELECT * FROM `orders` WHERE id=?'); $s->execute([$id]); $order=$s->fetch();
        if (!$order) return null;
        $s=$this->db->prepare('SELECT * FROM order_items WHERE order_id=?'); $s->execute([$id]); $order['items']=$s->fetchAll(); return $order;
    }
    public function createOrderWithTransaction(array $data,array $items): string
    {
        $this->db->beginTransaction();
        try {
            $id=(string)($data['id']??('LM-'.date('Y').'-'.random_int(100,999)));
            $s=$this->db->prepare("INSERT INTO `orders` (id,user_id,customer_name,customer_phone,shipping_address,gps_coords,payment_method,voucher_code,subtotal,discount_amount,shipping_cost,grand_total,status,courier_note) VALUES (:id,:user_id,:customer_name,:customer_phone,:shipping_address,:gps_coords,:payment_method,:voucher_code,:subtotal,:discount_amount,:shipping_cost,:grand_total,'Pesanan Baru',:courier_note)");
            $s->execute(['id'=>$id,'user_id'=>$data['user_id']??null,'customer_name'=>$data['customer_name'],'customer_phone'=>$data['customer_phone'],'shipping_address'=>$data['shipping_address'],'gps_coords'=>$data['gps_coords']??null,'payment_method'=>$data['payment_method'],'voucher_code'=>$data['voucher_code']??null,'subtotal'=>$data['subtotal'],'discount_amount'=>$data['discount_amount'],'shipping_cost'=>$data['shipping_cost'],'grand_total'=>$data['grand_total'],'courier_note'=>'Sedang dikemas di LouMart Cilandak']);
            foreach ($items as $item) {
                $p=$this->db->prepare('SELECT name,price FROM products WHERE id=? FOR UPDATE'); $p->execute([(int)$item['product_id']]); $product=$p->fetch();
                if (!$product) throw new RuntimeException('Produk tidak ditemukan.');
                $qty=(int)$item['qty']; $u=$this->db->prepare('UPDATE products SET stock=stock-:decrease_qty,sold_count=sold_count+:increase_qty WHERE id=:id AND stock>=:check_qty');
                $u->execute(['decrease_qty'=>$qty,'increase_qty'=>$qty,'id'=>(int)$item['product_id'],'check_qty'=>$qty]);
                if ($u->rowCount() !== 1) throw new RuntimeException('Stok produk tidak mencukupi.');
                $i=$this->db->prepare('INSERT INTO order_items (order_id,product_id,product_name_snapshot,unit_price,quantity,line_total) VALUES (?,?,?,?,?,?)');
                $i->execute([$id,(int)$item['product_id'],$product['name'],(int)$product['price'],$qty,(int)$product['price']*$qty]);
            }
            $this->db->commit(); return $id;
        } catch (\Throwable $e) { if ($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
    }
    public function updateStatus(string $id,string $status,?string $courierNote=null): bool
    {
        $this->db->beginTransaction();
        try {
            $s=$this->db->prepare('SELECT status FROM `orders` WHERE id=? FOR UPDATE'); $s->execute([$id]); $old=$s->fetch();
            if (!$old) { $this->db->rollBack(); return false; }
            if ($status==='Dibatalkan' && $old['status']!=='Dibatalkan') {
                $items=$this->db->prepare('SELECT product_id,quantity FROM order_items WHERE order_id=?'); $items->execute([$id]);
                $u=$this->db->prepare('UPDATE products SET stock=stock+:qty,sold_count=GREATEST(0,sold_count-:qty2) WHERE id=:id');
                foreach ($items->fetchAll() as $item) $u->execute(['qty'=>$item['quantity'],'qty2'=>$item['quantity'],'id'=>$item['product_id']]);
            }
            $s=$this->db->prepare('UPDATE `orders` SET status=?,courier_note=COALESCE(?,courier_note) WHERE id=?'); $s->execute([$status,$courierNote,$id]);
            $this->db->commit(); return true;
        } catch (\Throwable $e) { if ($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
    }
}
