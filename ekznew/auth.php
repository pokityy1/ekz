<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=ekz;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['register'])) {
    $check = $pdo->prepare("SELECT id FROM users WHERE login = ?");
    $check->execute([$_POST['login']]);
    if ($check->fetch()) {
      $msg = 'Логин уже занят';
    } elseif (strlen($_POST['password']) < 6) {
      $msg = 'Пароль минимум 6 символов';
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
      $msg = 'Некорректный email';
    } else {
      $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
      $stmt = $pdo->prepare("INSERT INTO users (login, password, fio, phone, email) VALUES (?, ?, ?, ?, ?)");
      $stmt->execute([$_POST['login'], $hash, $_POST['fio'], $_POST['phone'], $_POST['email']]);
      $msg = 'Регистрация успешна';
    }
  }
  if (isset($_POST['enter'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->execute([$_POST['login']]);
    $u = $stmt->fetch();
    if ($u && password_verify($_POST['password'], $u['password'])) {
      $_SESSION['user'] = $u['login'];
      header('Location: cabinet.php');
      exit;
    }
    $msg = 'Неверный логин или пароль';
  }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Вход</title>
<style>
body {
  font-family: 'Segoe UI', Tahoma, sans-serif; font-weight: 500;
  background: #eef2f5;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}
.page-wrap {
  width: 100%;
  max-width: 440px;
}
.back {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  color: #1b5e7b;
  text-decoration: none;
  font-size: 13px;
  margin-bottom: 18px;
  opacity: .8;
  transition: opacity .2s;
}
.back:hover { opacity: 1; }
.card {
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 2px 12px rgba(0,0,0,.1);
  overflow: hidden;
  margin-bottom: 16px;
}
.card-head {
  background: linear-gradient(135deg, #1b5e7b 0%, #2980b9 100%);
  color: #fff;
  padding: 14px 22px;
  font-size: 15px;
  font-weight: 600;
}
.card-body { padding: 20px 22px; }
input {
  display: block; width: 100%; margin-bottom: 10px;
  padding: 9px 12px;
  border: 1px solid #d0d8e0;
  border-radius: 5px;
  font-size: 14px;
  font-family: inherit;
  outline: none;
  transition: border .2s;
}
input:focus { border-color: #1b5e7b; }
button {
  width: 100%; padding: 10px;
  background: #1b5e7b;
  color: #fff;
  border: none;
  border-radius: 5px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  font-family: inherit;
  transition: background .2s;
}
button:hover { background: #134455; }
.msg {
  background: #fdecea;
  color: #c0392b;
  border-left: 4px solid #c0392b;
  padding: 9px 14px;
  border-radius: 0 5px 5px 0;
  font-size: 13px;
  margin-bottom: 14px;
}
</style>
</head>
<body>
<div class="page-wrap">
  <a class="back" href="index.php">&#8592; На главную</a>

  <?php if ($msg): ?>
  <div class="msg"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <div class="card">
    <div class="card-head">Регистрация</div>
    <div class="card-body">
      <form method="post">
        <input name="login" placeholder="Логин" required>
        <input name="password" type="password" placeholder="Пароль" pattern=".{6,}" title="Минимум 6 символов" required>
        <input name="fio" placeholder="ФИО" pattern="[А-Яа-яЁё ]+" title="Только кириллица и пробелы" required>
        <input name="phone" placeholder="+7(XXX)-XXX-XX-XX" pattern="\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}" title="+7(XXX)-XXX-XX-XX" required>
        <input name="email" type="email" placeholder="Email" required>
        <button name="register">Зарегистрироваться</button>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-head">Авторизация</div>
    <div class="card-body">
      <form method="post">
        <input name="login" placeholder="Логин" required>
        <input name="password" type="password" placeholder="Пароль" required>
        <button name="enter">Войти</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
