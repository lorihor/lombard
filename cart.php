<?php
require_once __DIR__.'/config/database.php';
if(session_status()===PHP_SESSION_NONE)session_start();
if(!isset($_SESSION['cart']))$_SESSION['cart']=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 $productId=(int)($_POST['product_id']??0); $action=$_POST['action']??'';
 if($action==='add') $_SESSION['cart'][$productId]=($_SESSION['cart'][$productId]??0)+1;
 if($action==='remove') unset($_SESSION['cart'][$productId]);
 if($action==='clear') $_SESSION['cart']=[];
 header('Location: /cart.php');exit;
}
$cartItems=[];$cartTotal=0;
if($_SESSION['cart']){
 $productIds=array_keys($_SESSION['cart']);$placeholders=implode(',',array_fill(0,count($productIds),'?'));
 $productStatement=$pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");$productStatement->execute($productIds);
 foreach($productStatement as $product){$product['quantity']=$_SESSION['cart'][$product['id']];$product['sum']=$product['price']*$product['quantity'];$cartTotal+=$product['sum'];$cartItems[]=$product;}
}
$pageTitle='Корзина';require __DIR__.'/includes/header.php';
?>
<h1>Корзина</h1>
<?php if(!$cartItems): ?><div class="alert alert-info">Корзина пуста.</div>
<?php else: ?>
<?php foreach($cartItems as $product): ?><div class="card mb-3"><div class="card-body d-flex justify-content-between align-items-center gap-3">
<div><h5><?=htmlspecialchars($product['name'])?></h5><span><?=number_format($product['price'],0,' ',' ')?> ₽ × <?=$product['quantity']?></span></div>
<div class="fw-bold"><?=number_format($product['sum'],0,' ',' ')?> ₽</div>
<form method="post"><input type="hidden" name="product_id" value="<?=$product['id']?>"><input type="hidden" name="action" value="remove"><button class="btn btn-outline-danger">Удалить</button></form>
</div></div><?php endforeach; ?>
<div class="text-end"><h3>Итого: <?=number_format($cartTotal,0,' ',' ')?> ₽</h3>
<form method="post"><input type="hidden" name="action" value="clear"><button class="btn btn-outline-secondary">Очистить</button></form></div>
<?php endif; ?>
<?php require __DIR__.'/includes/footer.php'; ?>
