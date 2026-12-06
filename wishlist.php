<?php require 'includes/functions.php';require_user();$title='Wishlist';require 'includes/header.php';
$r=pq("JOIN wishlists w ON w.product_id=p.id WHERE w.user_id=? ORDER BY w.id DESC",[$_SESSION['uid']]);?>
<h1>My wishlist</h1><?php if(!$r):?><div class="empty"><p>Nothing saved yet. Tap the heart on any product.</p><a class="btn" href="shop.php">Browse products</a></div><?php else:?><div class="grid"><?php foreach($r as $p)echo card($p);?></div><?php endif;?><?php require 'includes/footer.php';
