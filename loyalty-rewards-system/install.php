<?php
require 'config.php';
try {
 $sql=file_get_contents(__DIR__.'/schema.sql');
 // Create the database first because schema.sql contains USE loyalty_rewards.
 $root=new PDO('mysql:host='.DB_HOST.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 foreach(array_filter(array_map('trim',explode(';',$sql))) as $statement){$root->exec($statement);}
 $pdo=db();
 $check=$pdo->prepare('SELECT id FROM users WHERE email=?');$check->execute(['admin@perkpoint.test']);
 if(!$check->fetch()){$s=$pdo->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)');$s->execute(['Factory Owner','admin@perkpoint.test',password_hash('Admin@123',PASSWORD_DEFAULT),'admin']);}
 $count=(int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
 if($count===0){$items=[
 ['Everyday Steel Bottle','Reusable insulated bottle for daily use.',499,60,'🥤'],
 ['Premium Storage Box','Durable multipurpose storage box.',799,45,'📦'],
 ['Kitchen Essentials Set','A practical set for everyday cooking.',1199,30,'🍳'],
 ['Home Comfort Pack','A curated pack for a comfortable home.',1599,25,'🏡'],
 ['Travel Organizer','Keep your travel essentials organized.',349,80,'🧳'],
 ['Fresh Food Container','Food-safe container set with secure lids.',599,50,'🥗']];
 $s=$pdo->prepare('INSERT INTO products(name,description,price,stock,emoji) VALUES(?,?,?,?,?)');foreach($items as $it)$s->execute($it);
 }
 $ok=true;
} catch(Throwable $e){$ok=false;$error=$e->getMessage();}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/style.css"><title>Install PerkPoint</title></head><body><main class="container"><div class="auth-card"><h1><?= $ok?'PerkPoint is ready!':'Installation error' ?></h1><?php if($ok): ?><p>Database tables, demo products and admin account have been created.</p><p><b>Admin login</b><br>Email: admin@perkpoint.test<br>Password: Admin@123</p><a class="btn" href="index.php">Open website →</a><p class="muted">For security, delete or rename install.php after setup.</p><?php else: ?><div class="alert error"><?= e($error) ?></div><p>Check that MySQL is running and config.php has the correct credentials.</p><?php endif; ?></div></main></body></html>
