<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ТЕХУЧЕТ • Система учета техники</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="dashboard-header">
        <div class="header-content">
            <a href="index.php" aria-label="На главную">
                <div class="header-left">
                    <div class="logo-image">
                        <img src="img/logo-white.png" alt="ТЕХУЧЕТ" class="logo-img">
                    </div>
                    <div class="logo-text">
                        <span class="logo-title">ТЕХУЧЕТ</span>
                    </div>
                </div>
            </a>

            <div class="header-nav-container" id="compactNavContainer"></div>

            <div class="header-right">
                <div class="user-info">
                    <div class="user-profile-simple">
                        <span class="user-name">Иванов Иван</span>
                        <span class="user-role">Администратор</span>
                    </div>
                    <a href="login.php" class="logout-btn" title="Выйти из системы">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="logout-text">Выход</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <nav class="dashboard-nav" id="mainNav" aria-label="Основная навигация">
        <div class="nav-content">
            <?php $current_page = basename($_SERVER['PHP_SELF']); ?>

            <a href="index.php" class="nav-link <?= ($current_page === 'index.php') ? 'active' : '' ?>">
                <i class="fas fa-laptop" aria-hidden="true"></i>
                <span class="nav-text">Оборудование</span>
            </a>
            <a href="request.php" class="nav-link <?= in_array($current_page, ['request.php', 'details-request.php']) ? 'active' : '' ?>">
                <i class="fas fa-tools" aria-hidden="true"></i>
                <span class="nav-text">Обслуживание</span>
            </a>
            <a href="reports.php" class="nav-link <?= ($current_page === 'reports.php') ? 'active' : '' ?>">
                <i class="fas fa-chart-pie" aria-hidden="true"></i>
                <span class="nav-text">Отчеты</span>
            </a>
            <a href="users.php" class="nav-link <?= ($current_page === 'users.php') ? 'active' : '' ?>">
                <i class="fas fa-user-friends" aria-hidden="true"></i>
                <span class="nav-text">Команда</span>
            </a>
            <a href="history.php" class="nav-link <?= ($current_page === 'history.php') ? 'active' : '' ?>">
                <i class="fas fa-history" aria-hidden="true"></i>
                <span class="nav-text">История</span>
            </a>
        </div>
    </nav>