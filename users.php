<?php require_once 'header.php'; ?>

<main class="dashboard-main">

    <!-- Action bar -->
    <div class="page-header">
        <div class="action-bar">
            <button class="btn btn-primary" type="button">
                <i class="fas fa-plus" aria-hidden="true"></i>
                Добавить пользователя
            </button>
            <div class="search-box">
                <i class="fas fa-search search-icon" aria-hidden="true"></i>
                <input type="search" placeholder="Поиск по ФИО или должности…" aria-label="Поиск">
            </div>
        </div>
    </div>

    <!-- Role filters -->
    <div class="category-filters" role="group" aria-label="Фильтр по роли">
        <button class="filter-btn active" type="button">Все пользователи <span class="filter-count">8</span></button>
        <button class="filter-btn" type="button">Администраторы <span class="filter-count">2</span></button>
        <button class="filter-btn" type="button">Сотрудники IT <span class="filter-count">3</span></button>
        <button class="filter-btn" type="button">Пользователи <span class="filter-count">3</span></button>
    </div>

    <!-- Table -->
    <div class="equipment-table-container">
        <table class="equipment-table">
            <thead>
                <tr>
                    <th>ФИО</th>
                    <th>Должность</th>
                    <th>Отдел</th>
                    <th>Роль</th>
                    <th>Телефон</th>
                    <th>Email</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Иванов Иван Иванович</strong></td>
                    <td>Руководитель IT отдела</td>
                    <td><span class="department-badge it">IT отдел</span></td>
                    <td><span class="role-badge admin">Администратор</span></td>
                    <td>+7 (999) 111-22-33</td>
                    <td><a href="mailto:ivanov@company.ru" style="color:var(--brand)">ivanov@company.ru</a></td>
                    <td><span class="status-badge status-active">Активен</span></td>
                    <td>
                        <a href="user-edit.php?id=1" class="action-btn" title="Редактировать"><i class="fas fa-edit"></i></a>
                        <a href="#" class="action-btn delete-btn" title="Удалить"><i class="fas fa-trash-alt"></i></a>
                    </td>
                </tr>
                <tr>
                    <td><strong>Петрова Мария Сергеевна</strong></td>
                    <td>Главный бухгалтер</td>
                    <td><span class="department-badge accounting">Бухгалтерия</span></td>
                    <td><span class="role-badge user">Пользователь</span></td>
                    <td>+7 (999) 222-33-44</td>
                    <td><a href="mailto:petrova@company.ru" style="color:var(--brand)">petrova@company.ru</a></td>
                    <td><span class="status-badge status-active">Активен</span></td>
                    <td>
                        <a href="user-edit.php?id=2" class="action-btn" title="Редактировать"><i class="fas fa-edit"></i></a>
                        <a href="#" class="action-btn delete-btn" title="Удалить"><i class="fas fa-trash-alt"></i></a>
                    </td>
                </tr>
                <tr>
                    <td><strong>Сидоров Алексей Владимирович</strong></td>
                    <td>Менеджер по продажам</td>
                    <td><span class="department-badge sales">Отдел продаж</span></td>
                    <td><span class="role-badge user">Пользователь</span></td>
                    <td>+7 (999) 333-44-55</td>
                    <td><a href="mailto:sidorov@company.ru" style="color:var(--brand)">sidorov@company.ru</a></td>
                    <td><span class="status-badge status-active">Активен</span></td>
                    <td>
                        <a href="user-edit.php?id=3" class="action-btn" title="Редактировать"><i class="fas fa-edit"></i></a>
                        <a href="#" class="action-btn delete-btn" title="Удалить"><i class="fas fa-trash-alt"></i></a>
                    </td>
                </tr>
                <tr>
                    <td><strong>Козлова Елена Петровна</strong></td>
                    <td>Специалист по кадрам</td>
                    <td><span class="department-badge hr">Отдел кадров</span></td>
                    <td><span class="role-badge user">Пользователь</span></td>
                    <td>+7 (999) 444-55-66</td>
                    <td><a href="mailto:kozlova@company.ru" style="color:var(--brand)">kozlova@company.ru</a></td>
                    <td><span class="status-badge status-active">Активен</span></td>
                    <td>
                        <a href="user-edit.php?id=4" class="action-btn" title="Редактировать"><i class="fas fa-edit"></i></a>
                        <a href="#" class="action-btn delete-btn" title="Удалить"><i class="fas fa-trash-alt"></i></a>
                    </td>
                </tr>
                <tr>
                    <td><strong>Волков Константин Дмитриевич</strong></td>
                    <td>Системный администратор</td>
                    <td><span class="department-badge it">IT отдел</span></td>
                    <td><span class="role-badge it">IT специалист</span></td>
                    <td>+7 (999) 555-66-77</td>
                    <td><a href="mailto:volkov@company.ru" style="color:var(--brand)">volkov@company.ru</a></td>
                    <td><span class="status-badge status-active">Активен</span></td>
                    <td>
                        <a href="user-edit.php?id=5" class="action-btn" title="Редактировать"><i class="fas fa-edit"></i></a>
                        <a href="#" class="action-btn delete-btn" title="Удалить"><i class="fas fa-trash-alt"></i></a>
                    </td>
                </tr>
                <tr>
                    <td><strong>Захарова Анна Игоревна</strong></td>
                    <td>Технический специалист</td>
                    <td><span class="department-badge it">IT отдел</span></td>
                    <td><span class="role-badge it">IT специалист</span></td>
                    <td>+7 (999) 666-77-88</td>
                    <td><a href="mailto:zakharova@company.ru" style="color:var(--brand)">zakharova@company.ru</a></td>
                    <td><span class="status-badge status-inactive">Неактивен</span></td>
                    <td>
                        <a href="user-edit.php?id=6" class="action-btn" title="Редактировать"><i class="fas fa-edit"></i></a>
                        <a href="#" class="action-btn delete-btn" title="Удалить"><i class="fas fa-trash-alt"></i></a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <nav class="pagination" aria-label="Пагинация">
        <span class="pagination-info">Показано 6 из 8 пользователей</span>
        <div class="pagination-pages">
            <a href="?page=1" class="page-btn active">1</a>
            <a href="?page=2" class="page-btn">2</a>
            <button class="page-btn" type="button" aria-label="Следующая страница">
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    </nav>

</main>
</body>
</html>