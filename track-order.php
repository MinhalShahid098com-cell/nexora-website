<?php require 'includes/functions.php';$o=null;$er='';
if($_SERVER['REQUEST_METHOD']==='POST'){$s=$pdo->prepare("SELECT * FROM orders WHERE order_no=? AND email=?");$s->execute([strtoupper(trim($_POST['no']??'')),strtolower(trim($_POST['email']??''))]);$o=$s->fetch();if(!$o)$er='No order found with those details.';}
$title='Track order';require 'includes/header.php';?><section class="doc"><h1>Track your order</h1>
<form class="af" method="post"><?=csrf_field()?><label>Order number<input name="no" placeholder="ORD1234ABCD" required></label><label>Email used at checkout<input type="email" name="email" required></label><button class="btn">Track</button></form>
<?php if($er)echo '<div class="alert">'.e($er).'</div>';
if($o):$st=['pending','processing','shipped','delivered'];$ix=array_search($o['status'],$st);?>
<h3>Order <?=e($o['order_no'])?></h3>
<?php if($o['status']==='cancelled'):?><p class="err">This order was cancelled.</p>
<?php else:?><div class="tl"><?php foreach($st as $i=>$x)echo '<div class="'.($i<=$ix?'on':'').'"><i></i><span>'.ucfirst($x).'</span></div>';?></div><?php endif;?>
<?php endif;?></section><?php require 'includes/footer.php';
