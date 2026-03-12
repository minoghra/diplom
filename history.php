<?php require_once 'header.php'; ?>

<main class="dashboard-main">

    <!-- Action bar -->
    <div class="page-header">
        <div class="action-bar">
            <div class="search-box">
                <i class="fas fa-search search-icon" aria-hidden="true"></i>
                <input type="search" placeholder="Поиск по событию, устройству или пользователю…" aria-label="Поиск">
            </div>
            <input type="date" class="date-filter" aria-label="Дата с">
            <input type="date" class="date-filter" aria-label="Дата по">
            <button class="btn btn-secondary" type="button">Применить</button>
        </div>
    </div>

    <!-- Event type filters -->
    <div class="category-filters" role="group" aria-label="Фильтр по типу события">
        <button class="filter-btn active" type="button">Все <span class="filter-count">248</span></button>
        <button class="filter-btn" type="button">Создание <span class="filter-count">64</span></button>
        <button class="filter-btn" type="button">Редактирование <span class="filter-count">89</span></button>
        <button class="filter-btn" type="button">Смена статуса <span class="filter-count">47</span></button>
        <button class="filter-btn" type="button">Обслуживание <span class="filter-count">30</span></button>
        <button class="filter-btn" type="button">Отчеты <span class="filter-count">12</span></button>
        <button class="filter-btn" type="button">Удаление <span class="filter-count">6</span></button>
    </div>

    <!-- Additional filters -->
    <div class="simple-filters">
        <div class="filter-group">
            <select class="filter-select" aria-label="Пользователь">
                <option value="">Все пользователи</option>
                <option value="ivanov">Иванов И.И.</option>
                <option value="volkov">Волков К.Д.</option>
                <option value="zakharova">Захарова А.И.</option>
                <option value="petrova">Петрова М.С.</option>
            </select>
        </div>
        <div class="filter-group">
            <select class="filter-select" aria-label="Раздел">
                <option value="">Все разделы</option>
                <option value="equipment">Оборудование</option>
                <option value="requests">Обслуживание</option>
                <option value="users">Пользователи</option>
                <option value="reports">Отчеты</option>
            </select>
        </div>
        <div class="filter-group">
            <select class="filter-select" aria-label="Отдел">
                <option value="">Все отделы</option>
                <option value="it">IT отдел</option>
                <option value="accounting">Бухгалтерия</option>
                <option value="sales">Отдел продаж</option>
                <option value="hr">Отдел кадров</option>
            </select>
        </div>
        <button class="btn btn-secondary" type="button">
            <i class="fas fa-download" aria-hidden="true"></i>
            Экспорт
        </button>
    </div>

    <!-- Table -->
    <div class="equipment-table-container">
        <table class="equipment-table">
            <thead>
                <tr>
                    <th>Дата и время</th>
                    <th>Тип события</th>
                    <th>Раздел</th>
                    <th>Объект</th>
                    <th>Описание</th>
                    <th>Пользователь</th>
                    <th>Отдел</th>
                </tr>
            </thead>
            <tbody>

                <tr>
                    <td>
                        <div class="equipment-info">
                            <strong>25.03.2024</strong>
                            <span class="equipment-specs">17:10</span>
                        </div>
                    </td>
                    <td><span class="status-badge status-active">Смена статуса</span></td>
                    <td>Обслуживание</td>
                    <td><strong>#045</strong></td>
                    <td>Статус: «В работе» → «Завершена»</td>
                    <td><strong>Иванов И.И.</strong></td>
                    <td><span class="department-badge it">IT отдел</span></td>
                </tr>

                <tr>
                    <td>
                        <div class="equipment-info">
                            <strong>25.03.2024</strong>
                            <span class="equipment-specs">17:08</span>
                        </div>
                    </td>
                    <td><span class="status-badge status-repair">Редактирование</span></td>
                    <td>Обслуживание</td>
                    <td><strong>#045</strong></td>
                    <td>Стоимость: — → 2 500 ₽</td>
                    <td><strong>Иванов И.И.</strong></td>
                    <td><span class="department-badge it">IT отдел</span></td>
                </tr>

                <tr>
                    <td>
                        <div class="equipment-info">
                            <strong>25.03.2024</strong>
                            <span class="equipment-specs">15:30</span>
                        </div>
                    </td>
                    <td><span class="status-badge" style="background:rgba(107,70,193,.1);color:#6b46c1">Отчет</span></td>
                    <td>Отчеты</td>
                    <td><strong>—</strong></td>
                    <td>Сформирован отчет «Все заявки» (01.03–25.03), HTML</td>
                    <td><strong>Иванов И.И.</strong></td>
                    <td><span class="department-badge it">IT отдел</span></td>
                </tr>

                <tr>
                    <td>
                        <div class="equipment-info">
                            <strong>25.03.2024</strong>
                            <span class="equipment-specs">15:15</span>
                        </div>
                    </td>
                    <td><span class="status-badge status-repair">Смена статуса</span></td>
                    <td>Обслуживание</td>
                    <td><strong>#045</strong></td>
                    <td>Статус: «Новая» → «В работе»</td>
                    <td><strong>Иванов И.И.</strong></td>
                    <td><span class="department-badge it">IT отдел</span></td>
                </tr>

                <tr>
                    <td>
                        <div class="equipment-info">
                            <strong>25.03.2024</strong>
                            <span class="equipment-specs">14:30</span>
                        </div>
                    </td>
                    <td><span class="status-badge status-active">Создание</span></td>
                    <td>Обслуживание</td>
                    <td><strong>#045</strong></td>
                    <td>Создана заявка на ремонт принтера HP LaserJet</td>
                    <td><strong>Петрова М.С.</strong></td>
                    <td><span class="department-badge accounting">Бухгалтерия</span></td>
                </tr>

                <tr>
                    <td>
                        <div class="equipment-info">
                            <strong>25.03.2024</strong>
                            <span class="equipment-specs">11:22</span>
                        </div>
                    </td>
                    <td><span class="status-badge status-repair">Редактирование</span></td>
                    <td>Оборудование</td>
                    <td><strong>IT-2024-001</strong></td>
                    <td>Сотрудник: Не назначен → Иванов И.И.; Отдел: Склад → IT</td>
                    <td><strong>Волков К.Д.</strong></td>
                    <td><span class="department-badge it">IT отдел</span></td>
                </tr>

                <tr>
                    <td>
                        <div class="equipment-info">
                            <strong>25.03.2024</strong>
                            <span class="equipment-specs">09:45</span>
                        </div>
                    </td>
                    <td><span class="status-badge status-active">Создание</span></td>
                    <td>Пользователи</td>
                    <td><strong>Захарова А.И.</strong></td>
                    <td>Добавлен новый пользователь (IT специалист)</td>
                    <td><strong>Иванов И.И.</strong></td>
                    <td><span class="department-badge it">IT отдел</span></td>
                </tr>

                <tr>
                    <td>
                        <div class="equipment-info">
                            <strong>24.03.2024</strong>
                            <span class="equipment-specs">17:55</span>
                        </div>
                    </td>
                    <td><span class="status-badge status-repair">Смена статуса</span></td>
                    <td>Оборудование</td>
                    <td><strong>IT-2022-128</strong></td>
                    <td>Статус: «Активен» → «В ремонте»</td>
                    <td><strong>Волков К.Д.</strong></td>
                    <td><span class="department-badge it">IT отдел</span></td>
                </tr>

                <tr>
                    <td>
                        <div class="equipment-info">
                            <strong>24.03.2024</strong>
                            <span class="equipment-specs">14:30</span>
                        </div>
                    </td>
                    <td><span class="status-badge status-active">Смена статуса</span></td>
                    <td>Обслуживание</td>
                    <td><strong>#043</strong></td>
                    <td>Статус: «В работе» → «Готово»; Стоимость: 12 000 ₽</td>
                    <td><strong>Волков К.Д.</strong></td>
                    <td><span class="department-badge it">IT отдел</span></td>
                </tr>

                <tr>
                    <td>
                        <div class="equipment-info">
                            <strong>24.03.2024</strong>
                            <span class="equipment-specs">11:00</span>
                        </div>
                    </td>
                    <td><span class="status-badge status-active">Создание</span></td>
                    <td>Оборудование</td>
                    <td><strong>IT-2024-001</strong></td>
                    <td>Поставлен на учет MacBook Pro 16</td>
                    <td><strong>Захарова А.И.</strong></td>
                    <td><span class="department-badge it">IT отдел</span></td>
                </tr>

                <tr>
                    <td>
                        <div class="equipment-info">
                            <strong>22.03.2024</strong>
                            <span class="equipment-specs">09:10</span>
                        </div>
                    </td>
                    <td><span class="status-badge status-written-off">Удаление</span></td>
                    <td>Оборудование</td>
                    <td><strong>IT-2021-033</strong></td>
                    <td>Оборудование списано: MacBook Pro 13</td>
                    <td><strong>Иванов И.И.</strong></td>
                    <td><span class="department-badge it">IT отдел</span></td>
                </tr>

                <tr>
                    <td>
                        <div class="equipment-info">
                            <strong>20.03.2024</strong>
                            <span class="equipment-specs">11:15</span>
                        </div>
                    </td>
                    <td><span class="status-badge" style="background:rgba(107,70,193,.1);color:#6b46c1">Отчет</span></td>
                    <td>Отчеты</td>
                    <td><strong>—</strong></td>
                    <td>Сформирован отчет «Ремонты» (01.03–20.03), Excel</td>
                    <td><strong>Иванов И.И.</strong></td>
                    <td><span class="department-badge it">IT отдел</span></td>
                </tr>

            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <nav class="pagination" aria-label="Пагинация">
        <span class="pagination-info">Стр. 1 из 21 • 248 записей</span>
        <div class="pagination-pages">
            <button class="page-btn active" type="button">1</button>
            <button class="page-btn" type="button">2</button>
            <button class="page-btn" type="button">3</button>
            <button class="page-btn" type="button">4</button>
            <button class="page-btn" type="button">5</button>
            <button class="page-btn" type="button" aria-label="Следующая страница">
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    </nav>

</main>
</body>
</html>