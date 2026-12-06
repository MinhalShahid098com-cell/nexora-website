<?php require 'includes/functions.php';
$next=safe_next($_GET['next']??$_POST['next']??'index.php');$tab=($_GET['tab']??$_POST['mode']??'login')==='register'?'register':'login';$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_ok())$err='Session expired, please try again.';
 elseif($tab==='login'){$em=strtolower(trim($_POST['email']??''));$k='u:'.$em;
  if(locked($k))$err='Too many attempts. Please try again in 10 minutes.';
  else{$s=$pdo->prepare("SELECT * FROM users WHERE email=?");$s->execute([$em]);$u=$s->fetch();
   if($u&&password_verify($_POST['password']??'',$u['password'])){clear_fail($k);session_regenerate_id(true);$_SESSION['uid']=$u['id'];header('Location: '.$next);exit;}
   fail($k);$err='Invalid email or password.';}}
 else{$n=trim($_POST['name']??'');$m=strtolower(trim($_POST['email']??''));$p=$_POST['password']??'';
  if(mb_strlen($n)<2||mb_strlen($n)>100)$err='Enter your name (2 to 100 characters).';elseif(!filter_var($m,FILTER_VALIDATE_EMAIL)||mb_strlen($m)>120)$err='Enter a valid email address.';elseif(strlen($p)<8||strlen($p)>72)$err='Use a password of 8 to 72 characters.';
  else{try{$pdo->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)")->execute([$n,$m,password_hash($p,PASSWORD_DEFAULT)]);session_regenerate_id(true);$_SESSION['uid']=$pdo->lastInsertId();header('Location: '.$next);exit;}catch(PDOException $x){$err='This email is already registered.';}}}}
$title='Sign in';require 'includes/header.php';?>
<section class="auth2"><div class="av"><b class="logo"><?=logo_mark()?><span>NEXORA</span></b><div><h2>Premium tech,<br>one account away.</h2><ul><li>Track every order in one place</li><li>Save products to your wishlist</li><li>Faster checkout, every time</li></ul></div><img class="avimg" src="assets/images/p1.svg" alt=""></div>
<div class="ap"><h1 id="at"><?=$tab==='register'?'Create your account':'Welcome back'?></h1><p class="sub2" id="as"><?=$tab==='register'?'Join NEXORA in a few seconds.':'Sign in to continue.'?></p>
<div class="tabs"><button type="button" data-t="login" class="<?=$tab==='login'?'on':''?>">Sign in</button><button type="button" data-t="register" class="<?=$tab==='register'?'on':''?>">Create account</button><i></i></div>
<?php if($err):?><div class="alert"><?=e($err)?></div><?php endif;?>
<form method="post" class="af fp <?=$tab==='login'?'on':''?>" id="f-login"><?=csrf_field()?><input type="hidden" name="mode" value="login"><input type="hidden" name="next" value="<?=e($next)?>">
<label>Email<input name="email" type="email" autocomplete="email" placeholder="you@example.com" required></label>
<label>Password<span class="pw"><input name="password" type="password" autocomplete="current-password" placeholder="Your password" required><button type="button" class="eye">Show</button></span></label><a class="fgt" href="forgot-password.php">Forgot password?</a><button class="btn wide">Sign in</button></form>
<form method="post" class="af fp <?=$tab==='register'?'on':''?>" id="f-register"><?=csrf_field()?><input type="hidden" name="mode" value="register"><input type="hidden" name="next" value="<?=e($next)?>">
<label>Full name<input name="name" autocomplete="name" placeholder="Your name" required></label><label>Email<input name="email" type="email" autocomplete="email" placeholder="you@example.com" required></label>
<label>Password<span class="pw"><input id="np" name="password" type="password" autocomplete="new-password" placeholder="At least 8 characters" required><button type="button" class="eye">Show</button></span><span class="meter"><i id="mt"></i></span></label><button class="btn wide">Create account</button></form>
<p class="alt"><a href="index.php">← Back to store</a></p></div></section>
<script>const T=document.querySelector('.tabs'),H={login:['Welcome back','Sign in to continue.'],register:['Create your account','Join NEXORA in a few seconds.']};
T.querySelectorAll('button').forEach(b=>b.onclick=()=>{T.querySelectorAll('button').forEach(x=>x.classList.toggle('on',x===b));document.querySelectorAll('.fp').forEach(f=>f.classList.toggle('on',f.id==='f-'+b.dataset.t));T.classList.toggle('r',b.dataset.t==='register');document.getElementById('at').textContent=H[b.dataset.t][0];document.getElementById('as').textContent=H[b.dataset.t][1]});if(<?=$tab==='register'?'true':'false'?>)T.classList.add('r');
document.getElementById('np').oninput=e=>{const v=e.target.value;let s=(v.length>=8)+(/[A-Z]/.test(v))+(/[0-9]/.test(v))+(/[^A-Za-z0-9]/.test(v));const m=document.getElementById('mt');m.style.width=s*25+'%';m.style.background=['#ef4444','#ef4444','#f59e0b','#16a34a','#0ea5e9'][s]}</script>
<?php require 'includes/footer.php';
