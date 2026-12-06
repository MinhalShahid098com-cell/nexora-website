<?php require_once 'includes/functions.php';$title='All brands';$desc='Shop by brand at '.setting('store_name','NEXORA').'.';require 'includes/header.php';$B=brands_nav();?>
<div class="pghead"><h1>All brands</h1><p><?=count($B)?> brand<?=count($B)==1?'':'s'?>. Pick one to see only its products.</p></div>
<div class="bgrid"><?php foreach($B as $b):$im=$b['logo']?:$b['pimg'];?><a class="bt reveal" href="shop.php?brand=<?=(int)$b['id']?>"><?php if($im):?><img loading="lazy" src="<?=e($im)?>" alt=""><?php endif;?><div><h3><?=e($b['name'])?></h3><small><?=(int)$b['c']?> product<?=$b['c']==1?'':'s'?></small><span class="go">→</span></div></a><?php endforeach;?></div>
<?php if(!$B)echo '<div class="empty"><p>No brands yet.</p></div>';?><?php require 'includes/footer.php';
