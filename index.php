<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=390">
    <title>ТранзитПасс - Пассажирские перевозки</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<!-- Шапка сайта -->
<header class="site-header">
    <div class="header-container">
        <div class="logo">
            <span class="logo-icon">🚌</span>
            <span class="logo-text">ТранзитПасс</span>
        </div>
        <nav class="main-nav">
            <?php if(isset($_SESSION['id'])): ?>
                <a href="?p=<?= $_SESSION['role']=='admin'?'adm':'dash' ?>" class="nav-link">Кабинет</a>
                <form method="POST" class="inline-form">
                    <button name="out" class="btn-logout">Выход</button>
                </form>
            <?php else: ?>
                <a href="?p=login" class="nav-link btn-login">Вход</a>
                <a href="?p=reg" class="nav-link btn-register">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<div class="main-content">
    <!-- Сообщения -->
    <?php if($err): ?><div class="alert alert-error"><?= htmlspecialchars($err) ?></div><?php endif; ?>
    <?php if(isset($_GET['ok'])): ?><div class="alert alert-success">Регистрация успешна! Теперь войдите.</div><?php endif; ?>

    <!-- Страница: Главная -->
    <?php if($page == 'home'): ?>
        <div class="hero-section">
            <div class="slider" id="slider">
                <img src="images/image1.jpg" alt="Slide 1">
                <img src="images/image2.jpg" alt="Slide 2">
                <img src="images/image3.jpg" alt="Slide 3">
                <img src="images/image4.jpg" alt="Slide 4">
                <button class="slider-btn prev" onclick="moveSlide(-1)">❮</button>
                <button class="slider-btn next" onclick="moveSlide(1)">❯</button>
            </div>
            <div class="hero-text">
                <h1>Комфортные пассажирские перевозки</h1>
                <p>Бронируйте поездки онлайн быстро и удобно</p>
                <a href="?p=reg"><button class="btn-primary btn-large">Начать путешествие</button></a>
            </div>
        </div>

        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">🎫</div>
                <h3>Быстрое оформление</h3>
                <p>Заявка за 2 минуты</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💳</div>
                <h3>Удобная оплата</h3>
                <p>Наличные или перевод</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⭐</div>
                <h3>Отзывы</h3>
                <p>Делитесь впечатлениями</p>
            </div>
        </div>

    <!-- Страница: Регистрация -->
    <?php elseif($page == 'reg'): ?>
        <div class="auth-card">
            <h2>Регистрация</h2>
            <p class="subtitle">Создайте аккаунт для бронирования</p>
            <form method="POST" class="validation-form">
                <div class="form-group">
                    <input type="text" name="login" pattern="^[a-zA-Z0-9]{6,}$" placeholder="Логин (латиница и цифры, от 6 символов)" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" minlength="8" placeholder="Пароль (минимум 8 символов)" required>
                </div>
                <div class="form-group">
                    <input type="text" name="fullname" pattern="^[а-яА-ЯёЁ\s]+$" placeholder="ФИО (только кириллица)" required>
                </div>
                <div class="form-group">
                    <input type="tel" name="phone" pattern="^[\d\+\(\)\-\s]{10,18}$" placeholder="Телефон" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <button type="submit" name="reg" class="btn-primary">Зарегистрироваться</button>
            </form>
            <p class="text-center mt-3"><a href="?p=login">Уже есть аккаунт? Войти</a></p>
        </div>

    <!-- Страница: Вход -->
    <?php elseif($page == 'login'): ?>
        <div class="auth-card">
            <h2>Вход в систему</h2>
            <p class="subtitle">Введите свои данные</p>
            <form method="POST">
                <div class="form-group">
                    <input type="text" name="login" placeholder="Логин" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Пароль" required>
                </div>
                <button type="submit" name="auth" class="btn-primary">Войти</button>
            </form>
            <p class="text-center mt-3"><a href="?p=reg">Еще не зарегистрированы? Регистрация</a></p>
        </div>

    <!-- Страница: Новая заявка -->
    <?php elseif($page == 'req' && $_SESSION['role'] != 'admin'): ?>
        <div class="form-card">
            <h2>Новая заявка на поездку</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Направление</label>
                    <select name="route" required>
                        <option value="">Выберите маршрут</option>
                        <option>Москва - Санкт-Петербург</option>
                        <option>Москва - Казань</option>
                        <option>Москва - Сочи</option>
                        <option>Санкт-Петербург - Москва</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Дата поездки</label>
                    <input type="text" name="date" pattern="^\d{2}\.\d{2}\.\d{4}$" placeholder="ДД.ММ.ГГГГ" required>
                </div>
                <div class="form-group">
                    <label>Способ оплаты</label>
                    <select name="pay" required>
                        <option value="">Выберите способ</option>
                        <option>Наличные</option>
                        <option>Перевод по номеру телефона</option>
                    </select>
                </div>
                <button type="submit" name="req" class="btn-primary">Отправить заявку</button>
            </form>
        </div>

    <!-- Страница: Кабинет пользователя -->
    <?php elseif($page == 'dash' && $_SESSION['role'] != 'admin'): ?>
        <div class="dashboard-header">
            <h2>Мои поездки</h2>
            <a href="?p=req" class="btn-small btn-success">+ Новая заявка</a>
        </div>
        <?php 
        $reqs = $app->getReqs($_SESSION['id'], 0);
        if(empty($reqs)): 
        ?>
            <div class="empty-state">
                <p>У вас пока нет заявок</p>
                <a href="?p=req"><button class="btn-primary">Создать первую заявку</button></a>
            </div>
        <?php else: ?>
            <?php foreach($reqs as $r): ?>
            <div class="request-card">
                <div class="request-header">
                    <div class="route-info">
                        <h3><?= htmlspecialchars($r['route']) ?></h3>
                        <span class="date">📅 <?= htmlspecialchars($r['travel_date']) ?></span>
                    </div>
                    <span class="badge badge-<?= $r['status']=='Поездка завершена'?'success':($r['status']=='В пути'?'warning':'info') ?>">
                        <?= htmlspecialchars($r['status']) ?>
                    </span>
                </div>
                <div class="request-body">
                    <p><strong>Оплата:</strong> <?= htmlspecialchars($r['payment']) ?></p>
                </div>
                
                <?php if($r['status']=='Поездка завершена' && !$r['rev']): ?>
                    <div class="review-section">
                        <form method="POST">
                            <input type="hidden" name="rid" value="<?= $r['id'] ?>">
                            <label>Оставьте отзыв о поездке:</label>
                            <textarea name="text" placeholder="Расскажите о вашем опыте..." required></textarea>
                            <button type="submit" name="rev" class="btn-small">Отправить отзыв</button>
                        </form>
                    </div>
                <?php elseif($r['rev']): ?>
                    <div class="review-box">
                        <strong>Ваш отзыв:</strong>
                        <p><?= htmlspecialchars($r['rev']) ?></p>
                    </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <!-- Страница: Админ-панель -->
    <?php elseif($page == 'adm' && $_SESSION['role'] == 'admin'): ?>
        <div class="admin-header">
            <h2>Панель администратора</h2>
            <p>Управление заявками на перевозки</p>
        </div>
        
        <div class="filter-section">
            <form method="GET" class="filter-form">
                <input type="hidden" name="p" value="adm">
                <label>Фильтр по статусу:</label>
                <select name="f" onchange="this.form.submit()">
                    <option value="">Все заявки</option>
                    <option value="Новая заявка" <?= ($_GET['f']??'')=='Новая заявка'?'selected':'' ?>>Новые заявки</option>
                    <option value="В пути" <?= ($_GET['f']??'')=='В пути'?'selected':'' ?>>В пути</option>
                    <option value="Поездка завершена" <?= ($_GET['f']??'')=='Поездка завершена'?'selected':'' ?>>Завершенные</option>
                </select>
            </form>
        </div>
        
        <?php 
        $q = "SELECT r.*,u.login, u.fullname FROM requests r JOIN users u ON r.user_id=u.id"; 
        if(!empty($_GET['f'])) $q .= " WHERE r.status='".$_GET['f']."'"; 
        $q .= " ORDER BY r.id DESC";
        $requests = $pdo->query($q)->fetchAll();
        
        if(empty($requests)):
        ?>
            <div class="empty-state">
                <p>Заявок не найдено</p>
            </div>
        <?php else: ?>
            <div class="admin-stats">
                <div class="stat-card">
                    <span class="stat-number"><?= count($requests) ?></span>
                    <span class="stat-label">Заявок показано</span>
                </div>
            </div>
            
            <?php foreach($requests as $req): ?>
            <div class="admin-card">
                <div class="admin-card-header">
                    <div class="user-info">
                        <strong><?= htmlspecialchars($req['fullname']) ?></strong>
                        <span class="text-muted">(@<?= htmlspecialchars($req['login']) ?>)</span>
                    </div>
                    <span class="badge badge-<?= $req['status']=='Поездка завершена'?'success':($req['status']=='В пути'?'warning':'info') ?>">
                        <?= htmlspecialchars($req['status']) ?>
                    </span>
                </div>
                <div class="admin-card-body">
                    <p><strong>Маршрут:</strong> <?= htmlspecialchars($req['route']) ?></p>
                    <p><strong>Дата:</strong> <?= htmlspecialchars($req['travel_date']) ?></p>
                    <p><strong>Оплата:</strong> <?= htmlspecialchars($req['payment']) ?></p>
                </div>
                <form method="POST" class="status-form">
                    <input type="hidden" name="id" value="<?= $req['id'] ?>">
                    <select name="new_status" required>
                        <option value="Новая заявка" <?= $req['status']=='Новая заявка'?'selected':'' ?>>Новая заявка</option>
                        <option value="В пути" <?= $req['status']=='В пути'?'selected':'' ?>>В пути</option>
                        <option value="Поездка завершена" <?= $req['status']=='Поездка завершена'?'selected':'' ?>>Поездка завершена</option>
                    </select>
                    <button type="submit" name="change_status" class="btn-small btn-primary">Обновить статус</button>
                </form>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php endif; ?>
</div>

<!-- Подвал сайта -->
<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-section">
            <h4>🚌 ТранзитПасс</h4>
            <p>Сервис бронирования пассажирских перевозок</p>
        </div>
        <div class="footer-section">
            <h4>Контакты</h4>
            <p>📧 admin@transit.ru</p>
            <p>📞 8(800)555-35-35</p>
        </div>
        <div class="footer-section">
            <h4>Режим работы</h4>
            <p>Круглосуточно, без выходных</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2024 ТранзитПасс. Все права защищены.</p>
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>