<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=ekz;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$msg = '';
if (isset($_GET['logout'])) { unset($_SESSION['admin']); header('Location: admin.php'); exit; }
if (isset($_POST['enter'])) {
  if ($_POST['login'] === 'adminka' && $_POST['password'] === 'password') {
    $_SESSION['admin'] = true;
  } else { $msg = 'Неверный логин или пароль'; }
}
if (!empty($_SESSION['admin'])) {
  if (isset($_POST['add_service']))  { $pdo->prepare("INSERT INTO services (name, price) VALUES (?, ?)")->execute([$_POST['name'], $_POST['price']]); }
  if (isset($_POST['edit_service'])) { $pdo->prepare("UPDATE services SET name=?, price=? WHERE id=?")->execute([$_POST['name'], $_POST['price'], $_POST['id']]); }
  if (isset($_POST['del_service']))  { $pdo->prepare("DELETE FROM services WHERE id=?")->execute([$_POST['id']]); }
  if (isset($_POST['add_user'])) {
    $check = $pdo->prepare("SELECT id FROM users WHERE login=?"); $check->execute([$_POST['login']]);
    if ($check->fetch()) { $msg = 'Логин уже занят'; }
    else { $hash = password_hash($_POST['password'], PASSWORD_DEFAULT); $pdo->prepare("INSERT INTO users (login,password,fio,phone,email) VALUES (?,?,?,?,?)")->execute([$_POST['login'],$hash,$_POST['fio'],$_POST['phone'],$_POST['email']]); }
  }
  if (isset($_POST['edit_user']))    { $pdo->prepare("UPDATE users SET fio=?,phone=?,email=? WHERE id=?")->execute([$_POST['fio'],$_POST['phone'],$_POST['email'],$_POST['id']]); }
  if (isset($_POST['del_user']))     { $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$_POST['id']]); }
  if (isset($_POST['add_request']))  { $pdo->prepare("INSERT INTO requests (user_login,address,phone,service,pay,wish_date) VALUES (?,?,?,?,?,?)")->execute([$_POST['user_login'],$_POST['address'],$_POST['phone'],$_POST['service'],$_POST['pay'],$_POST['wish_date']]); }
  if (isset($_POST['edit_request'])) { $pdo->prepare("UPDATE requests SET status=?,reason=? WHERE id=?")->execute([$_POST['status'],$_POST['reason'],$_POST['id']]); }
  if (isset($_POST['del_request']))  { $pdo->prepare("DELETE FROM requests WHERE id=?")->execute([$_POST['id']]); }
  $services = $pdo->query("SELECT * FROM services ORDER BY id")->fetchAll();
  $users    = $pdo->query("SELECT * FROM users ORDER BY id")->fetchAll();
  $requests = $pdo->query("SELECT * FROM requests ORDER BY id DESC")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Панель администратора</title>
<style>
:root { --main:#1b5e7b; --hover:#134455; --danger:#c0392b; --danger-h:#96281b; }
* { box-sizing:border-box; margin:0; padding:0; }
body { font-family:'Segoe UI',Tahoma,sans-serif; font-weight:500; background:#eef2f5; color:#1a1a2e; }

.topbar {
  background: linear-gradient(135deg, #1b5e7b 0%, #2980b9 100%);
  color:#fff; padding:15px 28px;
  display:flex; align-items:center; justify-content:space-between;
}
.topbar h1 { font-size:17px; font-weight:600; }
.logout {
  color:rgba(255,255,255,.85); padding:6px 16px;
  border:1px solid rgba(255,255,255,.35); border-radius:4px;
  text-decoration:none; font-size:13px; transition:all .2s;
}
.logout:hover { background:rgba(255,255,255,.15); color:#fff; }

.wrap { max-width:1000px; margin:26px auto; padding:0 20px; }

.section { background:#fff; border-radius:8px; box-shadow:0 1px 6px rgba(0,0,0,.08); margin-bottom:24px; overflow:hidden; }
.section-head {
  background:var(--main); color:#fff;
  padding:11px 20px; font-size:14px; font-weight:600;
  display:flex; align-items:center; gap:10px;
}
.section-head .cnt {
  background:rgba(255,255,255,.22); font-size:11px;
  padding:2px 8px; border-radius:20px;
}

table { width:100%; border-collapse:collapse; font-size:13px; }
th { background:#f0f4f7; padding:9px 12px; text-align:left; font-weight:600; color:#555; border-bottom:2px solid #d8e4ec; }
td { padding:7px 12px; border-bottom:1px solid #eef0f2; vertical-align:middle; }
tr:last-child td { border-bottom:none; }
tr:hover td { background:#f8fafc; }
tr.add-row td { background:#f5f8fa; }

input[type=text], input[type=password], input[type=email],
input[type=number], input[type=datetime-local], select, input:not([type]) {
  padding:6px 10px; border:1px solid #d0d8e0; border-radius:5px;
  font-size:13px; background:#fff; outline:none; font-family:inherit;
  transition:border .2s;
}
input:focus, select:focus { border-color:var(--main); }

.btn { padding:6px 14px; border:none; border-radius:5px; cursor:pointer; font-size:13px; font-family:inherit; transition:background .2s; }
.btn-save  { background:var(--main); color:#fff; }
.btn-save:hover  { background:var(--hover); }
.btn-del   { background:#fdecea; color:var(--danger); border:1px solid #f5c6c2; }
.btn-del:hover   { background:var(--danger); color:#fff; border-color:var(--danger); }
.btn-add   { background:#1a7a4a; color:#fff; }
.btn-add:hover   { background:#145c37; }

.badge { display:inline-block; padding:3px 10px; border-radius:4px; font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.4px; }
.b-new    { background:#dbeeff; color:#1a5e9a; }
.b-work   { background:#fff4ce; color:#7a5e00; }
.b-done   { background:#d9f0e3; color:#1a6b3c; }
.b-cancel { background:#fde8e8; color:#8b1a1a; }

.login-wrap { min-height:100vh; display:flex; align-items:center; justify-content:center; }
.login-card {
  background:#fff; padding:36px 32px; border-radius:10px;
  box-shadow:0 4px 20px rgba(0,0,0,.12); width:320px;
}
.login-card h2 { text-align:center; margin-bottom:20px; font-size:18px; color:var(--main); }
.login-card input { display:block; width:100%; margin-bottom:12px; padding:10px 12px; border:1px solid #d0d8e0; border-radius:5px; font-size:14px; font-family:inherit; outline:none; }
.login-card input:focus { border-color:var(--main); }
.login-card .btn { display:block; width:100%; padding:10px; font-size:14px; }
.msg { color:var(--danger); font-size:13px; margin-bottom:12px; text-align:center; }

.row-form { display:flex; gap:6px; align-items:center; flex-wrap:wrap; }
</style>
</head>
<body>

<?php if (empty($_SESSION['admin'])): ?>
<div class="login-wrap">
  <div class="login-card">
    <h2>&#128274; Вход в панель</h2>
    <?php if ($msg): ?><p class="msg"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
    <form method="post">
      <input name="login" placeholder="Логин" required>
      <input name="password" type="password" placeholder="Пароль" required>
      <button class="btn btn-save" name="enter">Войти</button>
    </form>
  </div>
</div>

<?php else: ?>

<div class="topbar">
  <h1>&#9881; Панель администратора</h1>
  <a class="logout" href="admin.php?logout=1">Выйти</a>
</div>

<div class="wrap">
<?php if ($msg): ?><p class="msg" style="margin-bottom:16px"><?= htmlspecialchars($msg) ?></p><?php endif; ?>

<!-- Блок с данными для входа -->
<div style="background:#fffbe6;border:1px solid #ffe082;border-left:4px solid #f0a500;border-radius:6px;padding:12px 18px;margin-bottom:22px;font-size:13px;color:#5a4000;">
  <b>&#128273; Данные для входа в админ-панель:</b>
  Логин: <code style="background:#fff3cd;padding:1px 6px;border-radius:3px;">adminka</code> &nbsp;
  Пароль: <code style="background:#fff3cd;padding:1px 6px;border-radius:3px;">password</code>
  &nbsp;—&nbsp; чтобы изменить, откройте <code>admin.php</code> и найдите строку:<br>
  <code style="display:inline-block;margin-top:6px;background:#fff3cd;padding:3px 8px;border-radius:3px;">if ($_POST['login'] === 'adminka' &amp;&amp; $_POST['password'] === 'password')</code>
  &nbsp;— замените значения на свои.
</div>

<!-- УСЛУГИ -->
<div class="section">
  <div class="section-head">&#127381; Услуги <span class="cnt"><?= count($services) ?></span></div>
  <table>
    <tr><th style="width:40px">ID</th><th>Название</th><th>Цена, руб.</th><th style="width:80px">Удалить</th></tr>
    <?php foreach ($services as $s): ?>
    <tr>
      <td><?= $s['id'] ?></td>
      <td colspan="2">
        <form method="post" class="row-form">
          <input type="hidden" name="id" value="<?= $s['id'] ?>">
          <input name="name" value="<?= htmlspecialchars($s['name']) ?>" style="flex:2;min-width:140px" required>
          <input name="price" type="number" step="0.01" value="<?= htmlspecialchars($s['price']) ?>" style="width:100px" required>
          <button class="btn btn-save" name="edit_service">Сохранить</button>
        </form>
      </td>
      <td>
        <form method="post" onsubmit="return confirm('Удалить услугу?')">
          <input type="hidden" name="id" value="<?= $s['id'] ?>">
          <button class="btn btn-del" name="del_service">Удалить</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    <tr class="add-row">
      <td>+</td>
      <td colspan="3">
        <form method="post" class="row-form">
          <input name="name" placeholder="Название новой услуги" style="flex:2;min-width:160px" required>
          <input name="price" type="number" step="0.01" placeholder="Цена" style="width:100px" required>
          <button class="btn btn-add" name="add_service">+ Добавить</button>
        </form>
      </td>
    </tr>
  </table>
</div>

<!-- ПОЛЬЗОВАТЕЛИ -->
<div class="section">
  <div class="section-head">&#128100; Пользователи <span class="cnt"><?= count($users) ?></span></div>
  <table>
    <tr><th style="width:40px">ID</th><th style="width:90px">Логин</th><th>ФИО / Телефон / Email</th><th style="width:80px">Удалить</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
      <td><?= $u['id'] ?></td>
      <td><?= htmlspecialchars($u['login']) ?></td>
      <td>
        <form method="post" class="row-form">
          <input type="hidden" name="id" value="<?= $u['id'] ?>">
          <input name="fio"   value="<?= htmlspecialchars($u['fio'])   ?>" placeholder="ФИО"     style="flex:2;min-width:120px" required>
          <input name="phone" value="<?= htmlspecialchars($u['phone']) ?>" placeholder="Телефон" style="width:140px" required>
          <input name="email" value="<?= htmlspecialchars($u['email']) ?>" placeholder="Email"   style="width:160px" required>
          <button class="btn btn-save" name="edit_user">Сохранить</button>
        </form>
      </td>
      <td>
        <form method="post" onsubmit="return confirm('Удалить пользователя?')">
          <input type="hidden" name="id" value="<?= $u['id'] ?>">
          <button class="btn btn-del" name="del_user">Удалить</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    <tr class="add-row">
      <td>+</td>
      <td colspan="3">
        <form method="post" class="row-form">
          <input name="login"    placeholder="Логин"   style="width:100px" required>
          <input name="password" placeholder="Пароль"  style="width:100px" required>
          <input name="fio"      placeholder="ФИО"     style="flex:1;min-width:120px" required>
          <input name="phone"    placeholder="Телефон" style="width:140px" required>
          <input name="email" type="email" placeholder="Email" style="width:150px" required>
          <button class="btn btn-add" name="add_user">+ Добавить</button>
        </form>
      </td>
    </tr>
  </table>
</div>

<!-- ЗАЯВКИ -->
<div class="section">
  <div class="section-head">&#128203; Заявки <span class="cnt"><?= count($requests) ?></span></div>
  <table>
    <tr><th style="width:40px">ID</th><th>Клиент</th><th>Адрес</th><th>Услуга</th><th>Статус</th><th>Изменить статус</th><th style="width:80px">Удалить</th></tr>
    <?php $badge = ['новая'=>'b-new','в работе'=>'b-work','выполнено'=>'b-done','отменено'=>'b-cancel']; ?>
    <?php foreach ($requests as $r): ?>
    <tr>
      <td><?= $r['id'] ?></td>
      <td><?= htmlspecialchars($r['user_login']) ?></td>
      <td><?= htmlspecialchars($r['address']) ?></td>
      <td><?= htmlspecialchars($r['service']) ?></td>
      <td><span class="badge <?= $badge[$r['status']] ?? '' ?>"><?= htmlspecialchars($r['status']) ?></span></td>
      <td>
        <form method="post" class="row-form">
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <select name="status" style="width:110px">
            <?php foreach(['новая','в работе','выполнено','отменено'] as $st): ?>
            <option <?= $r['status']===$st?'selected':'' ?>><?= $st ?></option>
            <?php endforeach; ?>
          </select>
          <input name="reason" placeholder="Причина" value="<?= htmlspecialchars($r['reason']) ?>" style="flex:1;min-width:100px">
          <button class="btn btn-save" name="edit_request">Сохранить</button>
        </form>
      </td>
      <td>
        <form method="post" onsubmit="return confirm('Удалить заявку?')">
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="btn btn-del" name="del_request">Удалить</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    <tr class="add-row">
      <td>+</td>
      <td colspan="6">
        <form method="post" class="row-form">
          <input name="user_login" placeholder="Логин клиента" style="width:120px" required>
          <input name="address"    placeholder="Адрес"         style="flex:1;min-width:120px" required>
          <input name="phone"      placeholder="Телефон"       style="width:140px" required>
          <select name="service" style="width:130px" required>
            <option value="">Услуга</option>
            <?php foreach ($services as $s): ?><option><?= htmlspecialchars($s['name']) ?></option><?php endforeach; ?>
          </select>
          <select name="pay" style="width:100px" required>
            <option value="">Оплата</option>
            <option>Наличные</option>
            <option>Карта</option>
          </select>
          <input name="wish_date" type="datetime-local" style="width:165px" required>
          <button class="btn btn-add" name="add_request">+ Добавить</button>
        </form>
      </td>
    </tr>
  </table>
</div>

</div>
<?php endif; ?>
</body>
</html>
