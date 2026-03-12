<?php require_once 'header.php'; ?>

<main class="dashboard-main">

    <!-- Action bar -->
    <div class="page-header">
        <div class="action-bar">
            <div class="search-box">
                <i class="fas fa-search search-icon" aria-hidden="true"></i>
                <input type="search" placeholder="Поиск по номеру заявки…" aria-label="Поиск">
            </div>
        </div>
    </div>

    <!-- Status filters -->
    <div class="category-filters" role="group" aria-label="Фильтр по статусу">
        <button class="filter-btn active" type="button">Все <span class="filter-count">4</span></button>
        <button class="filter-btn" type="button">Новые <span class="filter-count">2</span></button>
        <button class="filter-btn" type="button">В работе <span class="filter-count">1</span></button>
        <button class="filter-btn" type="button">Завершенные <span class="filter-count">2</span></button>
    </div>

    <!-- Additional filters -->
    <div class="simple-filters">
        <div class="filter-group">
            <select class="filter-select" aria-label="Отдел">
                <option value="">Все отделы</option>
                <option value="it">IT отдел</option>
                <option value="accounting">Бухгалтерия</option>
                <option value="sales">Отдел продаж</option>
                <option value="hr">Отдел кадров</option>
            </select>
        </div>
        <div class="filter-group">
            <select class="filter-select" aria-label="Тип заявки">
                <option value="">Все типы</option>
                <option value="repair">Ремонт</option>
                <option value="installation">Установка</option>
            </select>
        </div>
        <div class="filter-group">
            <input type="date" class="date-filter" aria-label="Дата с">
        </div>
        <div class="filter-group">
            <input type="date" class="date-filter" aria-label="Дата по">
        </div>
        <button class="btn btn-secondary" type="button">Применить</button>
    </div>

    <!-- Table -->
    <div class="equipment-table-container">
        <table class="equipment-table">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Тип</th>
                    <th>Инв. номер</th>
                    <th>Устройство</th>
                    <th>Сотрудник</th>
                    <th>Дата создания</th>
                    <th>Дата окончания</th>
                    <th>Статус</th>
                    <th>Стоимость</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>#045</strong></td>
                    <td><span class="request-type-badge">Ремонт</span></td>
                    <td><strong>PR-2022-045</strong></td>
                    <td>Принтер HP</td>
                    <td><strong>Петрова М.С.</strong></td>
                    <td>25.03.2024</td>
                    <td>—</td>
                    <td><span class="status-badge in-work">В работе</span></td>
                    <td>—</td>
                    <td>
                        <a href="details-request.php" class="action-btn" title="Подробнее">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td><strong>#044</strong></td>
                    <td><span class="request-type-badge">Ремонт</span></td>
                    <td><strong>IT-2023-112</strong></td>
                    <td>Ноутбук Lenovo</td>
                    <td><strong>Иванов И.И.</strong></td>
                    <td>24.03.2024</td>
                    <td>—</td>
                    <td><span class="status-badge new">Новая</span></td>
                    <td>—</td>
                    <td>
                        <a href="details-request.php" class="action-btn" title="Подробнее">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td><strong>#043</strong></td>
                    <td><span class="request-type-badge">Установка</span></td>
                    <td><strong>На 5 компьютеров</strong></td>
                    <td>ПО Windows</td>
                    <td><strong>Сидоров А.В.</strong></td>
                    <td>22.03.2024</td>
                    <td>24.03.2024</td>
                    <td><span class="status-badge completed">Готово</span></td>
                    <td>12 000 ₽</td>
                    <td>
                        <a href="details-request.php" class="action-btn" title="Подробнее">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td><strong>#042</strong></td>
                    <td><span class="request-type-badge">Ремонт</span></td>
                    <td><strong>IT-2022-078</strong></td>
                    <td>Монитор Dell</td>
                    <td><strong>Козлова Е.П.</strong></td>
                    <td>20.03.2024</td>
                    <td>22.03.2024</td>
                    <td><span class="status-badge completed">Готово</span></td>
                    <td>4 000 ₽</td>
                    <td>
                        <a href="details-request.php" class="action-btn" title="Подробнее">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <nav class="pagination" aria-label="Пагинация">
        <span class="pagination-info">Стр. 1 из 3 • 4 записи</span>
        <div class="pagination-pages">
            <a href="?page=1" class="page-btn active">1</a>
            <a href="?page=2" class="page-btn">2</a>
            <a href="?page=3" class="page-btn">3</a>
            <a href="?page=2" class="page-btn" aria-label="Следующая страница">
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </a>
        </div>
    </nav>

</main>
</body>
</html>