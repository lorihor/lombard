<?php
require_once __DIR__.'/config/database.php';if(session_status()===PHP_SESSION_NONE)session_start();$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $userStatement=$pdo->prepare("SELECT * FROM users WHERE email=?");$userStatement->execute([trim($_POST['email']??'')]);$user=$userStatement->fetch();
 if($user&&password_verify($_POST['password']??'',$user['password'])){$_SESSION['user']=$user;header('Location: /');exit;}else$error='Неверный email или пароль.';
}
$pageTitle='Вход';require __DIR__.'/includes/header.php';
?>
<h1>Вход</h1><?php if(isset($_GET['registered'])):?><div class="alert alert-success">Регистрация успешна. Войдите.</div><?php endif;?><?php if($error):?><div class="alert alert-danger"><?=$error?></div><?php endif;?>
<form method="post" class="form-card"><input class="form-control mb-3" type="email" name="email" placeholder="Email" required><input class="form-control mb-3" type="password" name="password" placeholder="Пароль" required><button class="btn btn-dark">Войти</button></form>
<?php require __DIR__.'/includes/footer.php'; ?>
