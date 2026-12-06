<?php require_once 'includes/functions.php';
$title='Shop';$desc='Browse all products.';$h1='All products';
if(!empty($_GET['cat'])){$x=$pdo->prepare("SELECT name,blurb FROM categories WHERE id=?");$x->execute([(int)$_GET['cat']]);if($r=$x->fetch()){$title=$h1=$r['name'];$desc=($r['blurb']?:'Shop '.$r['name']).' at '.setting('store_name','NEXORA').'.';}}
elseif(!empty($_GET['brand'])){$x=$pdo->prepare("SELECT name FROM brands WHERE id=?");$x->execute([(int)$_GET['brand']]);if($r=$x->fetchColumn()){$title=$h1=$r;$desc='Shop '.$r.' products.';}}
elseif(!empty($_GET['q'])){$title='Search: '.mb_substr($_GET['q'],0,40);$h1='Results for “'.mb_substr($_GET['q'],0,40).'”';}
elseif(($_GET['sort']??'')==='new'){$title=$h1='New arrivals';}
elseif(($_GET['sort']??'')==='low'){$title=$h1='Best prices';}
if(!empty($_GET['sort'])||!empty($_GET['stock'])||(isset($_GET['max'])&&$_GET['max']!=='')||!empty($_GET['p'])||!empty($_GET['q']))$robots='noindex,follow';
require 'includes/header.php';
function u($o){$q=array_merge($_GET,$o,['p'=>'']);$q=array_filter($q,fn($v)=>$v!=='');return 'shop.php'.($q?'?'.http_build_query($q):'');}
$w=['1=1'];$a=[];
if(!empty($_GET['q'])){$w[]='(p.name LIKE ? OR p.description LIKE ?)';$a[]=$a[]='%'.$_GET['q'].'%';}
if(!empty($_GET['cat'])){$w[]='p.category_id=?';$a[]=(int)$_GET['cat'];}
if(!empty($_GET['brand'])){$w[]='p.brand_id=?';$a[]=(int)$_GET['brand'];}
if(!empty($_GET['stock']))$w[]='p.stock>0';
if(isset($_GET['max'])&&$_GET['max']!==''){$w[]='COALESCE(p.sale_price,p.price)<=?';$a[]=(float)$_GET['max'];}
$sort=$_GET['sort']??'new';$ord=['new'=>'p.id DESC','low'=>'COALESCE(p.sale_price,p.price) ASC','high'=>'COALESCE(p.sale_price,p.price) DESC','pop'=>'(SELECT COALESCE(SUM(qty),0) FROM order_items WHERE product_id=p.id) DESC,p.id DESC','rating'=>'rt DESC,rc DESC'][$sort]??'p.id DESC';
$per=9;$pg=max(1,(int)($_GET['p']??1));$cn=$pdo->prepare("SELECT COUNT(*) FROM products p WHERE ".implode(' AND ',$w));$cn->execute($a);$total=(int)$cn->fetchColumn();
$rows=pq("WHERE ".implode(' AND ',$w)." ORDER BY $ord LIMIT $per OFFSET ".(($pg-1)*$per),$a);
$cats=$pdo->query("SELECT * FROM categories")->fetchAll();$brands=$pdo->query("SELECT * FROM brands")->fetchAll();
$hid=function($skip){foreach($_GET as $k=>$v)if(!in_array($k,$skip)&&$v!=='')echo '<input type="hidden" name="'.e($k).'" value="'.e($v).'">';};?>
<div class="pghead"><h1><?=e($h1)?></h1><p><?=$total?> product<?=$total==1?'':'s'?> found</p></div>
<?php foreach(ads("banner","shop_top") as $a)echo ad_html($a);?>
<div class="shop"><details class="fil box" id="fd" open><summary class="fsum">Filters</summary><h4>Brand</h4><a class="fi <?=empty($_GET['brand'])?'on':''?>" href="<?=e(u(['brand'=>'']))?>">All brands</a><?php foreach($brands as $c)echo '<a class="fi '.(($_GET['brand']??0)==$c['id']?'on':'').'" href="'.e(u(['brand'=>$c['id']])).'">'.e($c['name']).'</a>';?>
<h4>Availability</h4><a class="fi <?=!empty($_GET['stock'])?'on':''?>" href="<?=e(u(['stock'=>!empty($_GET['stock'])?'':1]))?>">In stock only</a><h4>Max price</h4><form method="get" class="mp"><?php $hid(['max','p']);?><input class="sel" aria-label="Maximum price" type="number" name="max" min="0" placeholder="e.g. 500" value="<?=e($_GET['max']??'')?>"><button class="btn">Go</button></form><a class="fi" href="shop.php">Clear all filters</a></details>
<div><div class="tool"><span class="mut"><?=$total?> results</span><form method="get"><?php $hid(['sort','p']);?><select class="sel" aria-label="Sort products" name="sort" onchange="this.form.submit()"><option value="new" <?=$sort==='new'?'selected':''?>>Newest</option><option value="low" <?=$sort==='low'?'selected':''?>>Price: low to high</option><option value="high" <?=$sort==='high'?'selected':''?>>Price: high to low</option><option value="pop" <?=$sort==='pop'?'selected':''?>>Popularity</option><option value="rating" <?=$sort==='rating'?'selected':''?>>Top rated</option></select></form></div>
<?php if(!$rows):?><div class="empty"><p>No products match your filters.</p><a class="btn" href="shop.php">Clear filters</a></div><?php else:?><div class="grid g3"><?php foreach($rows as $p)echo card($p);?></div><?php endif;?>
<div class="pgn"><?php for($i=1;$i<=ceil($total/$per);$i++)echo '<a class="'.($i==$pg?'on':'').'" href="'.e(u(['p'=>$i])).'">'.$i.'</a>';?></div></div></div><?php require 'includes/footer.php';
