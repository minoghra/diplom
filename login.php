<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ТЕХУЧЕТ • Вход в систему</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="login-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-logo">
                <div class="auth-logo-image">
                    <img src="img/logo-white.png" alt="ТЕХУЧЕТ" class="auth-logo-img">
                </div>
            </div>

            <div class="auth-header">
                <h1 class="auth-title">ТЕХУЧЕТ</h1>
                <p class="auth-subtitle">Вход в систему учета техники</p>
            </div>

            <form class="auth-form" id="loginForm" action="dashboard.php" method="post">
                <div class="input-group">
                    <label class="input-label" for="username">Логин</label>
                    <div class="input-field">
                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Введите ваш логин"
                            autocomplete="username"
                            required>
                    </div>
                </div>

                <div class="input-group">
                    <label class="input-label" for="password">Пароль</label>
                    <div class="input-field">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Введите ваш пароль"
                            autocomplete="current-password"
                            required>
                    </div>
                </div>

                <button type="submit" class="auth-button">
                    <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                    Войти
                </button>
            </form>
        </div>
    </div>
</body>

</html>