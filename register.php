<?php
require_once __DIR__.'/config/database.php'; if(session_status()===PHP_SESSION_NONE)session_start();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $surname=trim($_POST['surname']??'');$name=trim($_POST['name']??'');$patronymic=trim($_POST['patronymic']??'');$email=trim($_POST['email']??'');$pass=$_POST['password']??'';
 if(($_POST['captcha']??'')!=='7')$error='Неверная CAPTCHA. Решите пример: 3 + 4 = ?';
 elseif(!$surname||!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<6)$error='Заполните поля корректно. Пароль — минимум 6 символов.';
 else{
  $s=$pdo->prepare("SELECT id FROM users WHERE email=?");$s->execute([$email]);
  if($s->fetch())$error='Пользователь с таким email уже существует.';
  else{$s=$pdo->prepare("INSERT INTO users(surname,name,patronymic,email,password,role) VALUES(?,?,?,?,?, 'user')");
  $s->execute([$surname,$name,$patronymic,$email,password_hash($pass,PASSWORD_DEFAULT)]);header('Location: /login.php?registered=1');exit;}
 }
}
$pageTitle='Регистрация';require __DIR__.'/includes/header.php';
?>
<h1>Регистрация</h1><?php if($error):?><div class="alert alert-danger"><?=$error?></div><?php endif;?>
<form method="post" class="form-card"><input class="form-control mb-3" name="surname" placeholder="Фамилия" required><input class="form-control mb-3" name="name" placeholder="Имя" required><input class="form-control mb-3" name="patronymic" placeholder="Отчество"><input class="form-control mb-3" type="email" name="email" placeholder="Email" required><input class="form-control mb-3" type="password" name="password" placeholder="Пароль (мин. 6 символов)" required><label class="mb-1">CAPTCHA: сколько будет 3 + 4?</label><input class="form-control mb-3" name="captcha" required><button class="btn btn-warning">Зарегистрироваться</button></form>
<?php require __DIR__.'/includes/footer.php'; ?>
