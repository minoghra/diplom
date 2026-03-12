<?php require_once 'header.php'; ?>

<main class="dashboard-main">

    <div class="page-header">
        <div class="page-title">
            <a href="request.php" class="back-button" aria-label="Вернуться к списку заявок">
                <i class="fas fa-arrow-left" aria-hidden="true"></i>
            </a>
            <div class="title-content">
                <h1 class="title-main">
                    Заявка #045
                    <span class="title-sub">Ремонт принтера HP</span>
                </h1>
            </div>
        </div>

        <div class="action-bar">
            <button class="btn btn-secondary" type="button">Начать</button>
            <button class="btn btn-primary" type="button">Завершить</button>
            <button class="btn btn-danger" type="button">Списать</button>
        </div>
    </div>

    <div class="request-details-grid">

        <div class="request-info-section">

            <section class="detail-card">
                <h2 class="detail-title">Основная информация</h2>
                <dl class="details-list">
                    <div class="detail-row">
                        <dt class="detail-label">Статус</dt>
                        <dd class="detail-value"><span class="status-badge in-work">В работе</span></dd>
                    </div>
                    <div class="detail-row">
                        <dt class="detail-label">Тип заявки</dt>
                        <dd class="detail-value"><span class="request-type-badge">Ремонт</span></dd>
                    </div>
                    <div class="detail-row">
                        <dt class="detail-label">Дата создания</dt>
                        <dd class="detail-value"><time datetime="2024-03-25T14:30">25.03.2024, 14:30</time></dd>
                    </div>
                    <div class="detail-row">
                        <dt class="detail-label">Дата начала</dt>
                        <dd class="detail-value"><time datetime="2024-03-25T15:15">25.03.2024, 15:15</time></dd>
                    </div>
                    <div class="detail-row">
                        <dt class="detail-label">Дата завершения</dt>
                        <dd class="detail-value">—</dd>
                    </div>
                    <div class="detail-row">
                        <dt class="detail-label">Стоимость</dt>
                        <dd class="detail-value">—</dd>
                    </div>
                </dl>
            </section>

            <section class="detail-card">
                <h2 class="detail-title">Техника</h2>
                <article>
                    <h3 class="equipment-title">Принтер HP LaserJet</h3>
                    <dl class="specs-list">
                        <div class="spec-item">
                            <dt class="spec-label">Инв. номер:</dt>
                            <dd class="spec-value" style="font-family:var(--font-mono);font-size:13px">PR-2022-045</dd>
                        </div>
                        <div class="spec-item">
                            <dt class="spec-label">Модель:</dt>
                            <dd class="spec-value">HP LaserJet Pro M404dn</dd>
                        </div>
                        <div class="spec-item">
                            <dt class="spec-label">Расположение:</dt>
                            <dd class="spec-value">Кабинет 205</dd>
                        </div>
                    </dl>
                </article>
            </section>

            <section class="detail-card">
                <h2 class="detail-title">Сотрудник</h2>
                <article>
                    <h3 class="employee-name">Петрова Мария Сергеевна</h3>
                    <dl class="employee-meta">
                        <div class="meta-item">
                            <dt class="meta-label">Должность:</dt>
                            <dd class="meta-value">Главный бухгалтер</dd>
                        </div>
                        <div class="meta-item">
                            <dt class="meta-label">Отдел:</dt>
                            <dd class="meta-value">Бухгалтерия</dd>
                        </div>
                        <div class="meta-item">
                            <dt class="meta-label">Телефон:</dt>
                            <dd class="meta-value">
                                <a href="tel:+79991234567">+7 (999) 123-45-67</a>
                            </dd>
                        </div>
                        <div class="meta-item">
                            <dt class="meta-label">Email:</dt>
                            <dd class="meta-value">
                                <a href="mailto:petrova@company.ru">petrova@company.ru</a>
                            </dd>
                        </div>
                    </dl>
                </article>
            </section>

        </div>

        <div class="request-chat-section">
            <section class="chat-card">
                <h2 class="detail-title">Обсуждение заявки</h2>

                <div class="chat-container" aria-label="Переписка по заявке">

                    <article class="chat-message creator">
                        <header class="message-header">
                            <h3 class="message-sender">Петрова М.С.</h3>
                            <time class="message-time" datetime="2024-03-25T14:35">25.03 14:35</time>
                        </header>
                        <div class="message-content">
                            <p>Добрый день! Принтер в кабинете 205 перестал печатать.
                                При отправке на печать мигает красным индикатором.
                                Пробовали перезагружать — не помогает.</p>
                        </div>
                    </article>

                    <article class="chat-message executor">
                        <header class="message-header">
                            <h3 class="message-sender">Иванов И.И.</h3>
                            <time class="message-time" datetime="2024-03-25T15:20">25.03 15:20</time>
                        </header>
                        <div class="message-content">
                            <p>Принял заявку в работу. Подойду в течение часа для диагностики.</p>
                        </div>
                    </article>

                    <article class="chat-message executor">
                        <header class="message-header">
                            <h3 class="message-sender">Иванов И.И.</h3>
                            <time class="message-time" datetime="2024-03-25T16:45">25.03 16:45</time>
                        </header>
                        <div class="message-content">
                            <p>Диагностика показала замятие бумаги в механизме.
                                Устранил проблему, проверил печать — работает нормально.</p>
                        </div>
                    </article>

                    <article class="chat-message creator">
                        <header class="message-header">
                            <h3 class="message-sender">Петрова М.С.</h3>
                            <time class="message-time" datetime="2024-03-25T17:10">25.03 17:10</time>
                        </header>
                        <div class="message-content">
                            <p>Спасибо! Проверила — печатает отлично.</p>
                        </div>
                    </article>

                </div>

                <form class="chat-input" action="#" method="post">
                    <div class="form-group">
                        <label for="message-text" class="visually-hidden">Новое сообщение</label>
                        <textarea id="message-text" name="message" placeholder="Введите сообщение…" rows="3"
                            required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane" aria-hidden="true"></i>
                        Отправить
                    </button>
                </form>
            </section>
        </div>

    </div>
</main>
</body>

</html>