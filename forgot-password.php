<?php require 'includes/functions.php';$msg='';$link='';
if($_SERVER['REQUEST_METHOD']==='POST'&&csrf_ok()){$em=strtolower(trim($_POST['email']??''));$k='r:'.$em;
 if(filter_var($em,FILTER_VALIDATE_EMAIL)&&!locked($k)){fail($k);$s=$pdo->prepare("SELECT id FROM users WHERE email=?");$s->execute([$em]);$uid=$s->fetchColumn();
  if($uid){$t=bin2hex(random_bytes(32));$pdo->prepare("INSERT INTO password_resets(user_id,token_hash,expires_at) VALUES(?,?,NOW()+INTERVAL 1 HOUR)")->execute([$uid,hash('sha256',$t)]);
   $link=base_url().'reset-password.php?token='.$t;@mail($em,'Reset your '.setting('store_name','NEXORA').' password',"Open this link to choose a new password (valid for 1 hour):\n".$link,'From: '.(setting('email')?:'noreply@localhost'));}}
 $msg='If that email is registered, a reset link has been sent.';}
$title='Forgot password';require 'includes/header.php';?>
<section class="doc narrow box"><h1>Forgot password</h1><p>Enter your email and we will send you a reset link.</p><?php if($msg)echo '<div class="okb">'.e($msg).'</div>';if(DEBUG_RESET_LINK&&$link)echo '<div class="alert">DEBUG (local only): <a href="'.e($link).'">'.e($link).'</a></div>';?>
<form class="af" method="post"><?=csrf_field()?><label>Email<input type="email" name="email" required></label><button class="btn wide">Send reset link</button></form><p class="alt"><a href="login.php">← Back to sign in</a></p></section><?php require 'includes/footer.php';
