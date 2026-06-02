<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=ekz;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if (isset($_GET['logout'])) {
  session_destroy();
  header('Location: index.php');
  exit;
}
if (empty($_SESSION['user'])) {
  header('Location: auth.php');
  exit;
}
if (isset($_POST['create'])) {
  $stmt = $pdo->prepare("INSERT INTO requests (user_login, address, phone, service, pay, wish_date) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->execute([$_SESSION['user'], $_POST['address'], $_POST['phone'], $_POST['service'], $_POST['pay'], $_POST['wish_date']]);
}
$stmt = $pdo->prepare("SELECT * FROM requests WHERE user_login = ? ORDER BY id DESC");
$stmt->execute([$_SESSION['user']]);
$requests = $stmt->fetchAll();
$services = $pdo->query("SELECT name FROM services ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Кабинет</title>
<style>
body { font-family: 'Segoe UI', Tahoma, sans-serif; font-weight: 500; background: #eef2f5; color: #1a1a2e; margin: 0; padding: 0; }
.topbar {
  background: linear-gradient(135deg, #1b5e7b 0%, #2980b9 100%);
  color: #fff; padding: 14px 28px;
  display: flex; align-items: center; justify-content: space-between;
}
.topbar-title { font-size: 16px; font-weight: 600; }
.topbar-links { display: flex; gap: 14px; }
.topbar-links a { color: rgba(255,255,255,.85); text-decoration: none; font-size: 13px; transition: color .2s; }
.topbar-links a:hover { color: #fff; }

.wrap { max-width: 660px; margin: 28px auto; padding: 0 20px; }

.section-title {
  font-size: 16px; font-weight: 600; color: #1b5e7b;
  margin-bottom: 14px;
  display: flex; align-items: center; gap: 8px;
}
.section-title::before {
  content: ''; display: inline-block;
  width: 4px; height: 18px; background: #1b5e7b; border-radius: 2px;
}

.card {
  background: #fff; border-radius: 8px;
  box-shadow: 0 1px 6px rgba(0,0,0,.09);
  padding: 22px 24px; margin-bottom: 24px;
}

input, select, button {
  display: block; width: 100%; margin-bottom: 10px;
  padding: 9px 12px;
  border: 1px solid #d0d8e0; border-radius: 5px;
  font-size: 14px; font-family: inherit; outline: none;
  box-sizing: border-box;
  transition: border .2s;
}
input:focus, select:focus { border-color: #1b5e7b; }
button {
  background: #1b5e7b; color: #fff; border: none;
  font-weight: 600; cursor: pointer;
  transition: background .2s;
}
button:hover { background: #134455; }

table { border-collapse: collapse; width: 100%; font-size: 13px; }
th { background: #f0f4f7; padding: 9px 12px; text-align: left; font-weight: 600; color: #555; border-bottom: 2px solid #d8e4ec; }
td { padding: 8px 12px; border-bottom: 1px solid #eef0f2; color: #333; }
tr:last-child td { border-bottom: none; }
tr:hover td { background: #f8fafc; }
</style>
</head>
<body>

<div class="topbar">
  <div class="topbar-title">Личный кабинет — <?= htmlspecialchars($_SESSION['user']) ?></div>
  <div class="topbar-links">
    <a href="index.php">&#8592; Главная</a>
    <a href="cabinet.php?logout=1">Выйти</a>
  </div>
</div>

<div class="wrap">

  <div class="section-title">Новая заявка</div>
  <div class="card">
    <form method="post">
      <input name="address" placeholder="Адрес" required>
      <input name="phone" placeholder="+7(XXX)-XXX-XX-XX" pattern="\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}" required>
      <select name="service" required>
        <option value="">Выберите услугу</option>
        <?php foreach ($services as $s): ?>
        <option><?= htmlspecialchars($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="pay" required>
        <option value="">Тип оплаты</option>
        <option>Наличные</option>
        <option>Карта</option>
      </select>
      <input name="wish_date" type="datetime-local" required>
      <button name="create">Создать заявку</button>
    </form>
  </div>

  <div class="section-title">Мои заявки</div>
  <div class="card" style="padding:0;overflow:hidden;">
    <table>
      <tr><th>Услуга</th><th>Дата</th><th>Оплата</th><th>Статус</th></tr>
      <?php foreach ($requests as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['service']) ?></td>
        <td><?= htmlspecialchars($r['wish_date']) ?></td>
        <td><?= htmlspecialchars($r['pay']) ?></td>
        <td><?= htmlspecialchars($r['status']) ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>

</div>
</body>
</html>
