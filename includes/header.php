<?php
require_once __DIR__.'/functions.php';
$pageTitle = $pageTitle ?? APP_NAME;
$u=current_user();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=e($pageTitle)?> · <?=e(APP_NAME)?></title><link rel="stylesheet" href="<?=e(app_url('assets/style.css'))?>">
</head><body>
<header class="topbar"><a class="brand" href="<?=e(app_url('index.php'))?>"><span class="brand-icon">C</span><span>Campus<span class="brand-light">Connect</span><small>UNIVERSITY CLUB MANAGEMENT</small></span></a>
<nav>
<a href="<?=e(app_url('clubs.php'))?>">Explore clubs</a><a href="<?=e(app_url('events.php'))?>">Events</a>
<?php if($u): ?>
<a href="<?=e(app_url('dashboard.php'))?>">Dashboard</a><a href="<?=e(app_url('notifications.php'))?>">Notifications<?php $nq=db()->prepare('SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0');$nq->execute([$u['id']]);$un=(int)$nq->fetchColumn(); if($un): ?><span class="nav-count"><?=e($un)?></span><?php endif; ?></a>
<div class="nav-user"><?=e($u['name'])?> <span class="role-pill"><?=e(str_replace('_',' ',$u['role']))?></span></div><a class="nav-button" href="<?=e(app_url('logout.php'))?>">Log out</a>
<?php else: ?><a href="<?=e(app_url('login.php'))?>">Log in</a><a class="nav-button" href="<?=e(app_url('register.php'))?>">Create account</a><?php endif; ?>
</nav></header><main class="container">
<?php if(!empty($_SESSION['flash'])): $f=$_SESSION['flash']; unset($_SESSION['flash']); ?><div class="alert <?=e($f['type'])?>"><?=e($f['message'])?></div><?php endif; ?>
