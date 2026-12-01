<?php $navUser=current_user(); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($pageTitle ?? SITE_NAME) ?> · <?= SITE_NAME ?></title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">✦</span> PerkPoint</a><nav>
<a href="index.php">Shop</a><?php if($navUser): ?><a href="dashboard.php">My rewards</a><?php if($navUser['role']==='admin'): ?><a href="admin.php">Admin</a><?php endif; ?><a href="logout.php">Logout</a><?php else: ?><a href="login.php">Login</a><a class="nav-cta" href="register.php">Join free</a><?php endif; ?></nav></header><main class="container"><?php show_flash(); ?>
