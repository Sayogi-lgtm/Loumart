<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class StoreModel
{
    public function __construct(private PDO $db) {}
    public function getStoreConfig(): array
    {
        $settings=$this->db->query('SELECT setting_key,setting_value FROM store_settings')->fetchAll(PDO::FETCH_KEY_PAIR);
        $settings['banners']=$this->db->query('SELECT * FROM promo_banners')->fetchAll();
        return $settings;
    }
    public function updateHeroNav(array $data): bool { return $this->setting('hero_nav',$data); }
    public function updateBanners(array $banners): bool
    {
        $this->db->beginTransaction();
        try {
            $this->db->exec('DELETE FROM promo_banners');
            $s=$this->db->prepare('INSERT INTO promo_banners (id,tag,title,subtitle,cta_text,badge_text,target_category,image_url) VALUES (?,?,?,?,?,?,?,?)');
            foreach ($banners as $i=>$b) $s->execute([$b['id']??'promo-'.($i+1),$b['tag']??'',$b['title']??'',$b['subtitle']??'',$b['cta_text']??'Lihat promo',$b['badge_text']??'',$b['target_category']??'',$b['image_url']??'']);
            $this->db->commit(); return true;
        } catch (\Throwable $e) { $this->db->rollBack(); throw $e; }
    }
    private function setting(string $key,array $data): bool
    {
        $s=$this->db->prepare('INSERT INTO store_settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
        return $s->execute([$key,json_encode($data,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);
    }
}
