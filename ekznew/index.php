<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=ekz;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$services = $pdo->query("SELECT * FROM services ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Пример</title>
<style>
:root {
  --main:  #1b5e7b;
  --hover: #134455;
  --accent: #e8f4f8;
}
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Segoe UI', Tahoma, sans-serif; font-weight: 500; color: #1a1a2e; background: #eef2f5; }

/* ШАПКА */
header {
  background: linear-gradient(135deg, var(--main) 0%, #2980b9 100%);
  color: #fff;
  padding: 20px 30px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 12px;
}
.logo-block { display: flex; align-items: center; gap: 14px; }
.logo {
  background: #fff;
  color: var(--main);
  padding: 8px 18px;
  font-weight: 700;
  border-radius: 4px;
  font-size: 14px;
  letter-spacing: 1px;
  text-transform: uppercase;
}
header h1 { font-size: 20px; font-weight: 500; letter-spacing: 0.5px; }
nav { display: flex; gap: 6px; flex-wrap: wrap; }
nav a {
  color: rgba(255,255,255,.9);
  padding: 7px 18px;
  border: 1px solid rgba(255,255,255,.35);
  border-radius: 4px;
  text-decoration: none;
  font-size: 13px;
  transition: all 0.2s;
}
nav a:hover { background: rgba(255,255,255,.2); border-color: rgba(255,255,255,.6); }

/* ОСНОВНОЙ БЛОК */
main { max-width: 880px; margin: 28px auto; padding: 0 20px; }

/* СЛАЙДЕР */
.slider-wrap {
  position: relative;
  border-radius: 6px;
  overflow: hidden;
  margin-bottom: 28px;
  height: 300px;
  background: #ccd;
  box-shadow: 0 4px 16px rgba(0,0,0,.14);
}
.slider-wrap img.slide {
  position: absolute; inset: 0;
  width: 100%; height: 100%;
  object-fit: cover;
  opacity: 0;
  transition: opacity 0.6s ease;
}
.slider-wrap img.slide.active { opacity: 1; }
.dots { text-align: center; margin: -14px 0 24px; position: relative; z-index: 2; }
.dot {
  display: inline-block; width: 8px; height: 8px;
  border-radius: 2px; background: rgba(255,255,255,.5); margin: 0 3px; cursor: pointer;
  transition: background 0.3s;
}
.dot.on { background: #fff; width: 22px; }
.arr {
  position: absolute; top: 50%; transform: translateY(-50%);
  background: rgba(27,94,123,.6); color: #fff;
  border: none; cursor: pointer; font-size: 20px;
  padding: 8px 14px; border-radius: 4px; z-index: 3;
  transition: background 0.2s;
}
.arr:hover { background: rgba(27,94,123,.9); }
.arr.prev { left: 12px; }
.arr.next { right: 12px; }

/* КАРТОЧКИ УСЛУГ */
.cards { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 28px; }
.card {
  flex: 1 1 180px;
  background: #fff;
  border-radius: 6px;
  padding: 22px 18px;
  box-shadow: 0 1px 4px rgba(0,0,0,.08);
  text-align: center;
  border-top: 3px solid var(--main);
}
.card b { display: block; font-size: 14px; margin-bottom: 10px; color: #444; font-weight: 600; }
.card span { color: var(--main); font-size: 20px; font-weight: 700; }

/* ТЕКСТОВЫЙ БЛОК */
.info-block {
  background: #fff;
  border-radius: 6px;
  padding: 26px 28px;
  box-shadow: 0 1px 4px rgba(0,0,0,.08);
  margin-bottom: 28px;
  border-bottom: 3px solid var(--main);
}
.info-block h2 { font-size: 18px; margin-bottom: 12px; color: var(--main); }
.info-block p  { line-height: 1.75; color: #555; font-size: 14px; }

/* КНОПКИ */
.btn {
  display: inline-block;
  background: var(--main);
  color: #fff;
  padding: 10px 24px;
  border-radius: 4px;
  text-decoration: none;
  font-size: 14px;
  font-weight: 500;
  transition: background 0.2s, transform 0.15s;
  letter-spacing: 0.3px;
}
.btn:hover { background: var(--hover); transform: translateY(-1px); }
.btns { margin-top: 18px; display: flex; gap: 10px; flex-wrap: wrap; }

/* ПОЛОСКА АВТОРИЗАЦИИ */
.user-bar {
  background: #e1f0f7;
  border-left: 4px solid var(--main);
  color: #1b5e7b;
  padding: 10px 16px;
  border-radius: 0 6px 6px 0;
  margin-bottom: 20px;
  font-size: 14px;
}
.user-bar a { color: var(--main); }

/* ГАЛЕРЕЯ */
.gallery-head {
  font-size: 16px;
  font-weight: 600;
  margin-bottom: 14px;
  color: #333;
  display: flex;
  align-items: center;
  gap: 10px;
}
.gallery-head::before {
  content: '';
  display: inline-block;
  width: 4px; height: 18px;
  background: var(--main);
  border-radius: 2px;
}
.gallery {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 10px;
  margin-bottom: 30px;
}
.gallery img {
  width: 100%; height: 175px;
  object-fit: cover;
  border-radius: 6px;
  transition: transform 0.25s, box-shadow 0.25s;
  filter: brightness(0.97);
}
.gallery img:hover { transform: scale(1.02); box-shadow: 0 8px 20px rgba(0,0,0,.18); filter: brightness(1); }

/* ФУТЕР */
footer {
  background: #1a1a2e;
  color: rgba(255,255,255,.65);
  text-align: center;
  padding: 20px;
  margin-top: 40px;
  font-size: 13px;
  letter-spacing: 0.3px;
}
</style>
</head>
<body>

<header>
  <div class="logo-block">
    <div class="logo">ЛОГОТИП</div>
    <h1>Заголовок сайта</h1>
  </div>
  <nav>
    <a href="index.php">Главная</a>
    <a href="auth.php">Вход</a>
    <a href="cabinet.php">Кабинет</a>
    <a href="admin.php">Админ</a>
  </nav>
</header>

<main>

<?php if (!empty($_SESSION['user'])): ?>
<div class="user-bar">Вы вошли как <b><?= htmlspecialchars($_SESSION['user']) ?></b> — <a href="cabinet.php">Личный кабинет</a></div>
<?php endif; ?>

<div class="slider-wrap" id="sl">
  <img class="slide active" src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=900&auto=format&fit=crop" alt="Слайд 1">
  <img class="slide"        src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=900&auto=format&fit=crop" alt="Слайд 2">
  <img class="slide"        src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=900&auto=format&fit=crop" alt="Слайд 3">
  <button class="arr prev" onclick="move(-1)">&#8592;</button>
  <button class="arr next" onclick="move(1)">&#8594;</button>
</div>
<div class="dots" id="dots"></div>

<?php if ($services): ?>
<div class="cards">
  <?php foreach ($services as $s): ?>
  <div class="card">
    <b><?= htmlspecialchars($s['name']) ?></b>
    <span><?= number_format($s['price'], 0, '.', ' ') ?> руб.</span>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="info-block">
  <h2>Текст один</h2>
  <p>Текст два. Здесь можно написать описание компании, услуг или любую другую информацию под тему проекта.</p>
  <div class="btns">
    <a class="btn" href="cabinet.php">Оставить заявку</a>
    <a class="btn" href="auth.php">Зарегистрироваться</a>
  </div>
</div>

<div class="gallery-head">Фотогалерея</div>
<div class="gallery">
  <img src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=400&auto=format&fit=crop" alt="">
  <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=400&auto=format&fit=crop" alt="">
  <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=400&auto=format&fit=crop" alt="">
  <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=400&auto=format&fit=crop" alt="">
  <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=400&auto=format&fit=crop" alt="">
  <img src="https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?w=400&auto=format&fit=crop" alt="">
</div>

</main>

<footer>Название &copy; <?= date('Y') ?></footer>

<script>
const slides = document.querySelectorAll('.slide');
const dotsBox = document.getElementById('dots');
let cur = 0, timer;
slides.forEach((_, i) => {
  const d = document.createElement('span');
  d.className = 'dot' + (i === 0 ? ' on' : '');
  d.onclick = () => go(i);
  dotsBox.appendChild(d);
});
function go(n) {
  slides[cur].classList.remove('active');
  dotsBox.children[cur].classList.remove('on');
  cur = (n + slides.length) % slides.length;
  slides[cur].classList.add('active');
  dotsBox.children[cur].classList.add('on');
}
function move(d) { go(cur + d); resetTimer(); }
function resetTimer() { clearInterval(timer); timer = setInterval(() => go(cur + 1), 3000); }
resetTimer();
</script>

</body>
</html>
