<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class ProdukModel
{
    public function __construct(private PDO $db) {}
    public function getAll(): array { return $this->db->query('SELECT * FROM products ORDER BY created_at DESC')->fetchAll(); }
    public function findById(int $id): ?array
    {
        $s=$this->db->prepare('SELECT * FROM products WHERE id=:id'); $s->execute(['id'=>$id]); return $s->fetch() ?: null;
    }
    public function create(array $data): int
    {
        $s=$this->db->prepare('INSERT INTO products (name,category,weight,price,old_price,discount_label,stock,rating,sold_count,is_flash,image_url) VALUES (:name,:category,:weight,:price,:old_price,:discount_label,:stock,:rating,:sold_count,:is_flash,:image_url)');
        $s->execute($this->values($data)); return (int)$this->db->lastInsertId();
    }
    public function update(int $id,array $data): bool
    {
        $values=$this->values($data); $values['id']=$id;
        $s=$this->db->prepare('UPDATE products SET name=:name,category=:category,weight=:weight,price=:price,old_price=:old_price,discount_label=:discount_label,stock=:stock,rating=:rating,sold_count=:sold_count,is_flash=:is_flash,image_url=:image_url WHERE id=:id');
        return $s->execute($values);
    }
    public function addStock(int $id, int $amount): bool
    {
        $s = $this->db->prepare('UPDATE products SET stock = stock + :amount WHERE id = :id');
        $s->execute(['amount' => $amount, 'id' => $id]);
        return $s->rowCount() > 0;
    }
    public function delete(int $id): bool { $s=$this->db->prepare('DELETE FROM products WHERE id=:id'); return $s->execute(['id'=>$id]); }
    private function values(array $d): array
    {
        return ['name'=>$d['name']??'','category'=>$d['category']??'','weight'=>$d['weight']??'','price'=>(int)($d['price']??0),'old_price'=>$d['old_price']??null,'discount_label'=>$d['discount_label']??null,'stock'=>(int)($d['stock']??50),'rating'=>(float)($d['rating']??4.9),'sold_count'=>(int)($d['sold_count']??0),'is_flash'=>(int)($d['is_flash']??0),'image_url'=>$d['image_url']??''];
    }
}
