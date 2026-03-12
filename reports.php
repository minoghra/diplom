<?php require_once 'header.php'; ?>

<main class="dashboard-main">

    <section class="filter-section">
        <div class="filter-card">
            <h2 class="filter-title">
                <i class="fas fa-sliders-h" aria-hidden="true"></i>
                Параметры отчета
            </h2>

            <form method="GET" action="generate-report.php" class="report-form">
                <div class="form-row">
                    <div class="form-group date-period-group">
                        <label class="form-label">Период (С/По)</label>
                        <div class="date-inputs">
                            <div class="date-input-group">
                                <input type="date" id="date_from" name="date_from" class="date-input" required>
                            </div>
                            <div class="date-input-group">
                                <input type="date" id="date_to" name="date_to" class="date-input" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="report_type">Тип отчета</label>
                        <select id="report_type" name="report_type" class="form-select">
                            <option value="all">Все заявки</option>
                            <option value="repairs">Только ремонты</option>
                            <option value="installations">Только установки</option>
                            <option value="completed">Завершенные</option>
                            <option value="in_progress">В работе</option>
                            <option value="offs">Списание</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="department">Отдел</label>
                    <select id="department" name="department" class="form-select">
                        <option value="all">Все отделы</option>
                        <option value="it">IT отдел</option>
                        <option value="accounting">Бухгалтерия</option>
                        <option value="sales">Отдел продаж</option>
                        <option value="hr">Отдел кадров</option>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="request_id">Номер заявки <small style="color:var(--n300)">(необязательно)</small></label>
                        <input type="text" id="request_id" name="request_id" class="form-input" placeholder="Например: 45">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="format">Формат</label>
                        <select id="format" name="format" class="form-select">
                            <option value="html">Страница</option>
                            <option value="pdf">PDF</option>
                            <option value="excel">Excel</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="this.closest('form').reset()">
                        Очистить
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-file-alt" aria-hidden="true"></i>
                        Сформировать отчет
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="quick-reports">
        <h2 class="section-title">Быстрые отчеты</h2>

        <div class="quick-reports-grid">
            <a href="generate-report.php?date_from=<?= date('Y-m-01') ?>&date_to=<?= date('Y-m-d') ?>&report_type=all"
               class="quick-report-card">
                <div class="quick-report-icon">
                    <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                </div>
                <div class="quick-report-content">
                    <h4>Текущий месяц</h4>
                    <p>Все заявки с начала месяца</p>
                </div>
            </a>

            <a href="generate-report.php?date_from=<?= date('Y-m-d', strtotime('-7 days')) ?>&date_to=<?= date('Y-m-d') ?>&report_type=in_progress"
               class="quick-report-card">
                <div class="quick-report-icon">
                    <i class="fas fa-clock" aria-hidden="true"></i>
                </div>
                <div class="quick-report-content">
                    <h4>Заявки в работе</h4>
                    <p>За последние 7 дней</p>
                </div>
            </a>

            <a href="generate-report.php?date_from=<?= date('Y-01-01') ?>&date_to=<?= date('Y-m-d') ?>&report_type=completed"
               class="quick-report-card">
                <div class="quick-report-icon">
                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                </div>
                <div class="quick-report-content">
                    <h4>Годовой отчет</h4>
                    <p>Завершенные заявки за год</p>
                </div>
            </a>

            <a href="generate-report.php?report_type=repairs&format=excel" class="quick-report-card">
                <div class="quick-report-icon">
                    <i class="fas fa-file-excel" aria-hidden="true"></i>
                </div>
                <div class="quick-report-content">
                    <h4>Все ремонты</h4>
                    <p>Экспорт в Excel</p>
                </div>
            </a>
        </div>
    </section>

    <section class="reports-history">
        <h2 class="section-title">Последние отчеты</h2>

        <div class="equipment-table-container">
            <table class="equipment-table">
                <thead>
                    <tr>
                        <th>Дата создания</th>
                        <th>Тип отчета</th>
                        <th>Период</th>
                        <th>Параметры</th>
                        <th>Формат</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="equipment-info">
                                <strong>25.03.2024</strong>
                                <span class="equipment-specs">15:30</span>
                            </div>
                        </td>
                        <td>Все заявки</td>
                        <td>01.03.2024 — 25.03.2024</td>
                        <td>Все отделы</td>
                        <td><span class="format-badge html">HTML</span></td>
                        <td>
                            <a href="view-report.php?id=1" class="action-btn" title="Просмотреть"><i class="fas fa-eye"></i></a>
                            <a href="download-report.php?id=1" class="action-btn" title="Скачать"><i class="fas fa-download"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="equipment-info">
                                <strong>20.03.2024</strong>
                                <span class="equipment-specs">11:15</span>
                            </div>
                        </td>
                        <td>Ремонты</td>
                        <td>01.03.2024 — 20.03.2024</td>
                        <td>IT отдел, Бухгалтерия</td>
                        <td><span class="format-badge excel">Excel</span></td>
                        <td>
                            <a href="view-report.php?id=2" class="action-btn" title="Просмотреть"><i class="fas fa-eye"></i></a>
                            <a href="download-report.php?id=2" class="action-btn" title="Скачать"><i class="fas fa-download"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="equipment-info">
                                <strong>15.03.2024</strong>
                                <span class="equipment-specs">09:45</span>
                            </div>
                        </td>
                        <td>Завершенные</td>
                        <td>01.02.2024 — 15.03.2024</td>
                        <td>Все отделы</td>
                        <td><span class="format-badge pdf">PDF</span></td>
                        <td>
                            <a href="view-report.php?id=3" class="action-btn" title="Просмотреть"><i class="fas fa-eye"></i></a>
                            <a href="download-report.php?id=3" class="action-btn" title="Скачать"><i class="fas fa-download"></i></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

</main>
</body>
</html>