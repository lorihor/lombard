<?php
require_once __DIR__.'/config/database.php';
if(session_status()===PHP_SESSION_NONE)session_start();
if(!isset($_SESSION['cart']))$_SESSION['cart']=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)($_POST['product_id']??0); $action=$_POST['action']??'';
 if($action==='add') $_SESSION['cart'][$id]=($_SESSION['cart'][$id]??0)+1;
 if($action==='remove') unset($_SESSION['cart'][$id]);
 if($action==='clear') $_SESSION['cart']=[];
 header('Location: /cart.php');exit;
}
$items=[];$total=0;
if($_SESSION['cart']){
 $ids=array_keys($_SESSION['cart']);$q=implode(',',array_fill(0,count($ids),'?'));
 $s=$pdo->prepare("SELECT * FROM products WHERE id IN ($q)");$s->execute($ids);
 foreach($s as $p){$p['quantity']=$_SESSION['cart'][$p['id']];$p['sum']=$p['price']*$p['quantity'];$total+=$p['sum'];$items[]=$p;}
}
$pageTitle='Корзина';require __DIR__.'/includes/header.php';
?>
<h1>Корзина</h1>
<?php if(!$items): ?><div class="alert alert-info">Корзина пуста.</div>
<?php else: ?>
<?php foreach($items as $p): ?><div class="card mb-3"><div class="card-body d-flex justify-content-between align-items-center gap-3">
<div><h5><?=htmlspecialchars($p['name'])?></h5><span><?=number_format($p['price'],0,' ',' ')?> ₽ × <?=$p['quantity']?></span></div>
<div class="fw-bold"><?=number_format($p['sum'],0,' ',' ')?> ₽</div>
<form method="post"><input type="hidden" name="product_id" value="<?=$p['id']?>"><input type="hidden" name="action" value="remove"><button class="btn btn-outline-danger">Удалить</button></form>
</div></div><?php endforeach; ?>
<div class="text-end"><h3>Итого: <?=number_format($total,0,' ',' ')?> ₽</h3>
<form method="post"><input type="hidden" name="action" value="clear"><button class="btn btn-outline-secondary">Очистить</button></form></div>
<?php endif; ?>
<?php require __DIR__.'/includes/footer.php'; ?>
