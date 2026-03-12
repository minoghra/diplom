<?php require_once 'header.php'; ?>

<main class="equipment-page">

    <div class="page-header">
        <div class="action-bar">
            <button class="btn btn-primary" type="button">
                <i class="fas fa-plus" aria-hidden="true"></i>
                Добавить технику
            </button>
            <div class="search-box">
                <i class="fas fa-search search-icon" aria-hidden="true"></i>
                <input type="search" placeholder="Поиск по инвентарному номеру или модели…" aria-label="Поиск">
            </div>
        </div>
    </div>

    <div class="category-filters" role="group" aria-label="Фильтр по категориям">
        <button class="filter-btn active" type="button">Все <span class="filter-count">127</span></button>
        <button class="filter-btn" type="button">Ноутбуки <span class="filter-count">45</span></button>
        <button class="filter-btn" type="button">Компьютеры <span class="filter-count">32</span></button>
        <button class="filter-btn" type="button">Принтеры <span class="filter-count">18</span></button>
        <button class="filter-btn" type="button">Мониторы <span class="filter-count">25</span></button>
        <button class="filter-btn" type="button">Телефоны <span class="filter-count">7</span></button>
        <button class="filter-btn" type="button">В ремонте <span class="filter-count">12</span></button>
        <button class="filter-btn" type="button">Списано <span class="filter-count">3</span></button>
    </div>

    <div class="equipment-table-container">
        <table class="equipment-table">
            <thead>
                <tr>
                    <th>Инв. номер</th>
                    <th>Модель</th>
                    <th>Тип</th>
                    <th>Сотрудник</th>
                    <th>Отдел</th>
                    <th>Дата поступления</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>IT-2024-001</strong></td>
                    <td><strong>MacBook Pro 16</strong></td>
                    <td>Ноутбук</td>
                    <td><strong>Иванов И.И.</strong></td>
                    <td><span class="department-badge it">IT</span></td>
                    <td>15.01.2024</td>
                    <td><span class="status-badge status-active">Активен</span></td>
                    <td>
                        <a class="action-btn" title="Подробнее" href="#"><i class="fas fa-eye"></i></a>
                        <a class="action-btn" title="Редактировать" href="#"><i class="fas fa-edit"></i></a>
                        <a class="action-btn" title="История" href="#"><i class="fas fa-history"></i></a>
                    </td>
                </tr>
                <tr>
                    <td><strong>IT-2023-045</strong></td>
                    <td><strong>Dell Latitude 5440</strong></td>
                    <td>Ноутбук</td>
                    <td><strong>Петрова М.С.</strong></td>
                    <td><span class="department-badge accounting">Бухгалтерия</span></td>
                    <td>22.03.2023</td>
                    <td><span class="status-badge status-active">Активен</span></td>
                    <td>
                        <a class="action-btn" title="Подробнее" href="#"><i class="fas fa-eye"></i></a>
                        <a class="action-btn" title="Редактировать" href="#"><i class="fas fa-edit"></i></a>
                        <a class="action-btn" title="История" href="#"><i class="fas fa-history"></i></a>
                    </td>
                </tr>
                <tr>
                    <td><strong>IT-2022-128</strong></td>
                    <td><strong>HP LaserJet Pro M404dn</strong></td>
                    <td>Принтер</td>
                    <td>—</td>
                    <td><span class="department-badge">Склад</span></td>
                    <td>10.11.2022</td>
                    <td><span class="status-badge status-repair">В ремонте</span></td>
                    <td>
                        <a class="action-btn" title="Подробнее" href="#"><i class="fas fa-eye"></i></a>
                        <a class="action-btn" title="Редактировать" href="#"><i class="fas fa-edit"></i></a>
                        <a class="action-btn" title="История" href="#"><i class="fas fa-history"></i></a>
                    </td>
                </tr>
                <tr>
                    <td><strong>IT-2022-067</strong></td>
                    <td><strong>Lenovo ThinkPad X1 Carbon</strong></td>
                    <td>Ноутбук</td>
                    <td><strong>Сидоров А.В.</strong></td>
                    <td><span class="department-badge sales">Продажи</span></td>
                    <td>05.08.2022</td>
                    <td><span class="status-badge status-active">Активен</span></td>
                    <td>
                        <a class="action-btn" title="Подробнее" href="#"><i class="fas fa-eye"></i></a>
                        <a class="action-btn" title="Редактировать" href="#"><i class="fas fa-edit"></i></a>
                        <a class="action-btn" title="История" href="#"><i class="fas fa-history"></i></a>
                    </td>
                </tr>
                <tr>
                    <td><strong>IT-2021-033</strong></td>
                    <td><strong>MacBook Pro 13</strong></td>
                    <td>Ноутбук</td>
                    <td>—</td>
                    <td><span class="department-badge">Склад</span></td>
                    <td>12.04.2021</td>
                    <td><span class="status-badge status-written-off">Списано</span></td>
                    <td>
                        <a class="action-btn" title="Подробнее" href="#"><i class="fas fa-eye"></i></a>
                        <a class="action-btn" title="Редактировать" href="#"><i class="fas fa-edit"></i></a>
                        <a class="action-btn" title="История" href="#"><i class="fas fa-history"></i></a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <nav class="pagination" aria-label="Пагинация">
        <span class="pagination-info">Стр. 1 из 5 • 127 записей</span>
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

<div class="modal-overlay" id="modal-details" role="dialog" aria-modal="true" aria-labelledby="modal-details-title">
    <div class="modal modal-lg">
        <div class="modal-header">
            <div class="modal-title-group">
                <span class="modal-icon"><i class="fas fa-desktop"></i></span>
                <h2 class="modal-title" id="modal-details-title">MacBook Pro 16</h2>
                <span class="status-badge status-active">Активен</span>
            </div>
            <button class="modal-close" data-close="modal-details" aria-label="Закрыть"><i
                    class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div class="detail-grid">
                <div class="detail-section">
                    <h3 class="detail-section-title"><i class="fas fa-tag"></i> Основное</h3>
                    <dl class="detail-list">
                        <dt>Инв. номер</dt>
                        <dd><strong>IT-2024-001</strong></dd>
                        <dt>Модель</dt>
                        <dd>MacBook Pro 16</dd>
                        <dt>Тип</dt>
                        <dd>Ноутбук</dd>
                        <dt>Серийный номер</dt>
                        <dd>C02XG2JHJGH7</dd>
                        <dt>Дата поступления</dt>
                        <dd>15.01.2024</dd>
                        <dt>Стоимость</dt>
                        <dd>245 000 ₽</dd>
                    </dl>
                </div>
                <div class="detail-section">
                    <h3 class="detail-section-title"><i class="fas fa-user"></i> Назначение</h3>
                    <dl class="detail-list">
                        <dt>Сотрудник</dt>
                        <dd><strong>Иванов И.И.</strong></dd>
                        <dt>Отдел</dt>
                        <dd><span class="department-badge it">IT</span></dd>
                        <dt>Кабинет</dt>
                        <dd>301</dd>
                        <dt>Дата выдачи</dt>
                        <dd>16.01.2024</dd>
                    </dl>
                </div>
                <div class="detail-section">
                    <h3 class="detail-section-title"><i class="fas fa-microchip"></i> Характеристики</h3>
                    <dl class="detail-list">
                        <dt>Процессор</dt>
                        <dd>Apple M3 Pro</dd>
                        <dt>ОЗУ</dt>
                        <dd>18 GB</dd>
                        <dt>Накопитель</dt>
                        <dd>512 GB SSD</dd>
                        <dt>ОС</dt>
                        <dd>macOS Sonoma 14.3</dd>
                    </dl>
                </div>
                <div class="detail-section">
                    <h3 class="detail-section-title"><i class="fas fa-sticky-note"></i> Примечания</h3>
                    <p class="detail-note">Рабочий ноутбук старшего разработчика. Плановое обновление ПО — апрель 2024.
                    </p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" data-close="modal-details">Закрыть</button>
            <button class="btn btn-primary" onclick="openModal('modal-edit')"><i class="fas fa-edit"></i>
                Редактировать</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="modal-edit" role="dialog" aria-modal="true" aria-labelledby="modal-edit-title">
    <div class="modal modal-lg">
        <div class="modal-header">
            <div class="modal-title-group">
                <span class="modal-icon"><i class="fas fa-edit"></i></span>
                <h2 class="modal-title" id="modal-edit-title">Редактировать технику</h2>
            </div>
            <button class="modal-close" data-close="modal-edit" aria-label="Закрыть"><i
                    class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Инв. номер *</label>
                    <input class="form-input" type="text" value="IT-2024-001">
                </div>
                <div class="form-group">
                    <label class="form-label">Серийный номер</label>
                    <input class="form-input" type="text" value="C02XG2JHJGH7">
                </div>
                <div class="form-group form-group-full">
                    <label class="form-label">Модель *</label>
                    <input class="form-input" type="text" value="MacBook Pro 16">
                </div>
                <div class="form-group">
                    <label class="form-label">Тип *</label>
                    <select class="form-input form-select">
                        <option>Ноутбук</option>
                        <option>Компьютер</option>
                        <option>Принтер</option>
                        <option>Монитор</option>
                        <option>Телефон</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Статус *</label>
                    <select class="form-input form-select">
                        <option selected>Активен</option>
                        <option>В ремонте</option>
                        <option>На складе</option>
                        <option>Списано</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Сотрудник</label>
                    <input class="form-input" type="text" value="Иванов И.И." placeholder="ФИО сотрудника">
                </div>
                <div class="form-group">
                    <label class="form-label">Отдел</label>
                    <select class="form-input form-select">
                        <option selected>IT</option>
                        <option>Бухгалтерия</option>
                        <option>Продажи</option>
                        <option>Склад</option>
                        <option>HR</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Дата поступления</label>
                    <input class="form-input" type="date" value="2024-01-15">
                </div>
                <div class="form-group">
                    <label class="form-label">Стоимость (₽)</label>
                    <input class="form-input" type="number" value="245000">
                </div>
                <div class="form-group form-group-full">
                    <label class="form-label">Примечания</label>
                    <textarea class="form-input form-textarea"
                        rows="3">Рабочий ноутбук старшего разработчика. Плановое обновление ПО — апрель 2024.</textarea>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" data-close="modal-edit">Отмена</button>
            <button class="btn btn-primary" onclick="saveAndClose('modal-edit')"><i class="fas fa-save"></i>
                Сохранить</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="modal-history" role="dialog" aria-modal="true" aria-labelledby="modal-history-title">
    <div class="modal modal-md">
        <div class="modal-header">
            <div class="modal-title-group">
                <span class="modal-icon"><i class="fas fa-history"></i></span>
                <h2 class="modal-title" id="modal-history-title">История — IT-2024-001</h2>
            </div>
            <button class="modal-close" data-close="modal-history" aria-label="Закрыть"><i
                    class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <ul class="timeline">
                <li class="timeline-item timeline-active">
                    <div class="timeline-dot"><i class="fas fa-check"></i></div>
                    <div class="timeline-content">
                        <span class="timeline-date">16.01.2024</span>
                        <p class="timeline-event">Выдана сотруднику <strong>Иванов И.И.</strong></p>
                        <span class="timeline-author">Администратор: Козлов Д.А.</span>
                    </div>
                </li>
                <li class="timeline-item">
                    <div class="timeline-dot"><i class="fas fa-plus"></i></div>
                    <div class="timeline-content">
                        <span class="timeline-date">15.01.2024</span>
                        <p class="timeline-event">Добавлена в систему. Отдел: <strong>IT</strong></p>
                        <span class="timeline-author">Администратор: Козлов Д.А.</span>
                    </div>
                </li>
                <li class="timeline-item">
                    <div class="timeline-dot"><i class="fas fa-shopping-cart"></i></div>
                    <div class="timeline-content">
                        <span class="timeline-date">10.01.2024</span>
                        <p class="timeline-event">Закупка оборудования. Счёт №2024-0042</p>
                        <span class="timeline-author">Бухгалтерия: Петрова М.С.</span>
                    </div>
                </li>
            </ul>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" data-close="modal-history">Закрыть</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="modal-add" role="dialog" aria-modal="true" aria-labelledby="modal-add-title">
    <div class="modal modal-lg">
        <div class="modal-header">
            <div class="modal-title-group">
                <span class="modal-icon"><i class="fas fa-plus"></i></span>
                <h2 class="modal-title" id="modal-add-title">Добавить технику</h2>
            </div>
            <button class="modal-close" data-close="modal-add" aria-label="Закрыть"><i
                    class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Инв. номер *</label>
                    <input class="form-input" type="text" placeholder="IT-2024-XXX">
                </div>
                <div class="form-group">
                    <label class="form-label">Серийный номер</label>
                    <input class="form-input" type="text" placeholder="SN12345678">
                </div>
                <div class="form-group form-group-full">
                    <label class="form-label">Модель *</label>
                    <input class="form-input" type="text" placeholder="Например: Dell Latitude 5440">
                </div>
                <div class="form-group">
                    <label class="form-label">Тип *</label>
                    <select class="form-input form-select">
                        <option value="" disabled selected>Выберите тип</option>
                        <option>Ноутбук</option>
                        <option>Компьютер</option>
                        <option>Принтер</option>
                        <option>Монитор</option>
                        <option>Телефон</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Статус</label>
                    <select class="form-input form-select">
                        <option selected>Активен</option>
                        <option>В ремонте</option>
                        <option>На складе</option>
                        <option>Списано</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Сотрудник</label>
                    <input class="form-input" type="text" placeholder="ФИО сотрудника">
                </div>
                <div class="form-group">
                    <label class="form-label">Отдел</label>
                    <select class="form-input form-select">
                        <option value="" disabled selected>Выберите отдел</option>
                        <option>IT</option>
                        <option>Бухгалтерия</option>
                        <option>Продажи</option>
                        <option>Склад</option>
                        <option>HR</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Дата поступления</label>
                    <input class="form-input" type="date">
                </div>
                <div class="form-group">
                    <label class="form-label">Стоимость (₽)</label>
                    <input class="form-input" type="number" placeholder="0">
                </div>
                <div class="form-group form-group-full">
                    <label class="form-label">Примечания</label>
                    <textarea class="form-input form-textarea" rows="3"
                        placeholder="Дополнительная информация…"></textarea>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" data-close="modal-add">Отмена</button>
            <button class="btn btn-primary" onclick="saveAndClose('modal-add')"><i class="fas fa-plus"></i>
                Добавить</button>
        </div>
    </div>
</div>
<script src="js/script.js"></script>

</body>

</html>