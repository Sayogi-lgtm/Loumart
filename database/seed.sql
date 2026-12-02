USE loumart_v2;

INSERT INTO users (id,name,email,password_hash,role,phone,default_address) VALUES
(1,'Admin LouMart','admin.cilandak@loumart.id','$2y$10$Bu.WvVp.dCnKx3ZaMzHj7ec7O4d84xPk5/k/n458dAf3vMi0slMm.','seller','081234567890','LouMart Cilandak'),
(2,'Budi Pembeli','budi.pembeli@loumart.id','$2y$10$Bu.WvVp.dCnKx3ZaMzHj7ec7O4d84xPk5/k/n458dAf3vMi0slMm.','buyer','081298765432','Jl. Cilandak No. 10')
ON DUPLICATE KEY UPDATE name=VALUES(name);

INSERT INTO products (id,name,category,weight,price,old_price,discount_label,stock,rating,sold_count,is_flash,image_url) VALUES
(1,'Beras Putih Pulen Premium','Sembako','5kg',74500,82000,'-9%',45,4.9,128,1,'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=800&q=80'),
(2,'Minyak Goreng Kelapa Sawit','Sembako','2L',34500,38000,'-9%',50,4.8,96,0,'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=800&q=80'),
(3,'Susu Segar Full Cream Botol','Dairy','1L',21500,24000,'-10%',40,4.9,84,0,'https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=800&q=80'),
(4,'Keripik Kentang Renyah Original','Snack','75g',11500,16500,'-30%',60,4.8,210,1,'https://images.unsplash.com/photo-1566478989037-eec170784d0b?auto=format&fit=crop&w=800&q=80'),
(5,'Paket Bumbu Rempah Dapur','Bumbu','250g',18500,24500,'-25%',35,4.9,73,0,'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=800&q=80'),
(6,'Roti Tawar Gandum Utuh Segar','Roti','400g',16500,19000,'-13%',30,4.7,65,0,'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=800&q=80'),
(7,'Sabun Mandi Cair Moisturizing','Perawatan','450ml',22900,26000,'-12%',55,4.8,92,0,'https://images.unsplash.com/photo-1600428853876-fb5a850b444f?auto=format&fit=crop&w=800&q=80'),
(8,'Tisu Gulung Serbaguna 4 Roll 2-Ply','Rumah Tangga','4 roll',14500,17000,'-15%',50,4.9,111,0,'https://images.unsplash.com/photo-1584556812952-905ffd0c611a?auto=format&fit=crop&w=800&q=80'),
(9,'Paket Hemat Dapur','Paket','Bundling',99000,120000,'Hemat 18%',25,4.9,34,0,'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80'),
(10,'Paket Hemat Sarapan','Paket','Bundling',45000,54000,'Hemat 17%',30,4.8,28,0,'https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=800&q=80'),
(11,'Paket Hemat Camilan','Paket','Bundling',32000,40000,'Hemat 20%',40,4.9,51,0,'https://images.unsplash.com/photo-1621939514649-280e2aa9f2a7?auto=format&fit=crop&w=800&q=80'),
(12,'Paket Hemat Keluarga','Paket','Bundling',149000,175000,'Hemat 15%',20,5.0,19,0,'https://images.unsplash.com/photo-1606787366850-de6330128bfc?auto=format&fit=crop&w=800&q=80')
ON DUPLICATE KEY UPDATE name=VALUES(name);

INSERT INTO promo_banners (id,tag,title,subtitle,cta_text,badge_text,target_category,image_url) VALUES
('promo-1','Camilan Favorit','Snack Hemat','Temani waktu santai dengan camilan pilihan.','Belanja Snack','-30%','Snack','https://images.unsplash.com/photo-1566478989037-eec170784d0b?auto=format&fit=crop&w=1200&q=80'),
('promo-2','Dapur Praktis','Bumbu Dapur','Racik hidangan lezat dengan bumbu pilihan.','Lihat Bumbu','-25%','Bumbu','https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=1200&q=80'),
('promo-3','Mulai Hari Ceria','Sarapan Praktis','Pilihan sarapan praktis untuk keluarga.','Pilih Sarapan','B1G1','Roti','https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=1200&q=80')
ON DUPLICATE KEY UPDATE title=VALUES(title);

INSERT INTO store_settings (setting_key,setting_value) VALUES
('hero_nav',JSON_OBJECT('announcement',JSON_OBJECT('enabled',true,'text','Belanja kebutuhan harian lebih mudah bersama LouMart'),'hero',JSON_OBJECT('title','Belanja Harian, Lebih Praktis','subtitle','Produk segar dan kebutuhan pilihan untuk keluarga Anda.','image_url','https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1600&q=80')))
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);

INSERT INTO `orders` (id,user_id,customer_name,customer_phone,shipping_address,payment_method,subtotal,discount_amount,shipping_cost,grand_total,status,created_at) VALUES
('LM-2026-881',2,'Budi Pembeli','081298765432','Jl. Cilandak No. 10','QRIS Instan',109000,10900,0,98100,'Pesanan Baru','2026-11-25 10:00:00'),
('LM-2026-882',2,'Budi Pembeli','081298765432','Jl. Cilandak No. 10','Transfer Bank BCA',46000,0,10000,56000,'Dikemas Toko','2026-11-25 11:00:00'),
('LM-2026-883',2,'Budi Pembeli','081298765432','Jl. Cilandak No. 10','COD (Bayar di Tempat)',74500,0,10000,84500,'Diproses Kurir','2026-11-26 09:30:00'),
('LM-2026-884',2,'Budi Pembeli','081298765432','Jl. Cilandak No. 10','QRIS Instan',116000,11600,0,104400,'Selesai Diantar','2026-11-26 12:00:00'),
('LM-2026-885',2,'Budi Pembeli','081298765432','Jl. Cilandak No. 10','Transfer Bank Mandiri',99000,0,10000,109000,'Dibatalkan','2026-11-27 15:00:00')
ON DUPLICATE KEY UPDATE customer_name=VALUES(customer_name);

INSERT INTO order_items (order_id,product_id,product_name_snapshot,unit_price,quantity,line_total) VALUES
('LM-2026-881',1,'Beras Putih Pulen Premium',74500,1,74500),('LM-2026-881',4,'Keripik Kentang Renyah Original',11500,3,34500),
('LM-2026-882',2,'Minyak Goreng Kelapa Sawit',34500,1,34500),('LM-2026-882',6,'Roti Tawar Gandum Utuh Segar',16500,1,16500),
('LM-2026-883',1,'Beras Putih Pulen Premium',74500,1,74500),
('LM-2026-884',3,'Susu Segar Full Cream Botol',21500,2,43000),('LM-2026-884',5,'Paket Bumbu Rempah Dapur',18500,2,37000),('LM-2026-884',7,'Sabun Mandi Cair Moisturizing',22900,1,22900),('LM-2026-884',8,'Tisu Gulung Serbaguna 4 Roll 2-Ply',14500,1,14500),
('LM-2026-885',9,'Paket Hemat Dapur',99000,1,99000)
ON DUPLICATE KEY UPDATE quantity=VALUES(quantity);
