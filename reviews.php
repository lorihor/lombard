<?php
require_once __DIR__.'/config/database.php';require_once __DIR__.'/includes/auth.php';require_once __DIR__.'/includes/review_rules.php';requireLogin();$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $pid=(int)$_POST['product_id'];$rating=max(MIN_REVIEW_RATING,min(MAX_REVIEW_RATING,(int)$_POST['rating']));$text=trim($_POST['text']);
 if($text){$s=$pdo->prepare("INSERT INTO reviews(product_id,user_id,rating,text) VALUES(?,?,?,?)");$s->execute([$pid,$_SESSION['user']['id'],$rating,$text]);}
}
$products=$pdo->query("SELECT id,name FROM products ORDER BY name")->fetchAll();
$reviews=$pdo->query("SELECT r.*,p.name,u.name AS user_name,u.surname FROM reviews r JOIN products p ON p.id=r.product_id JOIN users u ON u.id=r.user_id ORDER BY r.created_at DESC")->fetchAll();
$pageTitle='Отзывы';require __DIR__.'/includes/header.php';
?>
<h1>Отзывы</h1><form method="post" class="form-card mb-4"><select name="product_id" class="form-select mb-3" required><?php foreach($products as $p):?><option value="<?=$p['id']?>"><?=htmlspecialchars($p['name'])?></option><?php endforeach;?></select><select name="rating" class="form-select mb-3"><?php for ($ratingOption = MAX_REVIEW_RATING; $ratingOption >= MIN_REVIEW_RATING; $ratingOption--): ?><option><?= $ratingOption ?></option><?php endfor; ?></select><textarea name="text" class="form-control mb-3" placeholder="Ваш отзыв" required></textarea><button class="btn btn-warning">Оставить отзыв</button></form>
<?php foreach($reviews as $r):?><div class="card mb-3"><div class="card-body"><strong><?=htmlspecialchars($r['surname'].' '.$r['user_name'])?></strong> — ⭐ <?=$r['rating']?>/5<div><?=nl2br(htmlspecialchars($r['text']))?></div><small class="text-muted"><?=$r['created_at']?></small></div></div><?php endforeach;?>
<?php require __DIR__.'/includes/footer.php'; ?>
