<?php require 'includes/functions.php';$s=$pdo->prepare("SELECT id,url FROM ads WHERE id=?");$s->execute([(int)($_GET['id']??0)]);$a=$s->fetch();
if($a){$pdo->prepare("UPDATE ads SET clicks=clicks+1 WHERE id=?")->execute([$a['id']]);$u=$a['url'];if(preg_match('#^https?://#i',$u)||preg_match('/^[a-z0-9\-]+\.php(\?[a-zA-Z0-9=&_.%-]*)?$/i',$u)){header('Location: '.$u);exit;}}
header('Location: index.php');
