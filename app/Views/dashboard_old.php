<?php
$pageTitle = 'Dashboard';
?>
<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Statistics Cards - Tetap sama -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: #fff5f5;">
                    <i class="fas fa-tasks" style="color: #ff6b6b;"></i>
                </div>
                <div class="stat-info">
                    <h3 id="totalTugas">0</h3>
                    <p>Total Tugas</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: #fef3c7;">
                    <i class="fas fa-clock" style="color: #f59e0b;"></i>
                </div>
                <div class="stat-info">
                    <h3 id="totalPending">0</h3>
                    <p>Pending</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: #dbeafe;">
                    <i class="fas fa-spinner" style="color: #3b82f6;"></i>
                </div>
                <div class="stat-info">
                    <h3 id="totalProgress">0</h3>
                    <p>In Progress</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: #d1fae5;">
                    <i class="fas fa-check-circle" style="color: #10b981;"></i>
                </div>
                <div class="stat-info">
                    <h3 id="totalDone">0</h3>
                    <p>Selesai</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar Section -->
    <div class="row g-3 mb-4">
        <!-- Calendar -->
        <div class="col-lg-3">
            <div class="dashboard-card h-100">
                <!-- <div class="card-header">
                    <h5><i class="fas fa-calendar-alt"></i> Kalender Tugas</h5>
                </div> -->
                <div class="card-body p-3">
                    <div class="calendar-widget">
                        <div class="calendar-header">
                            <button type="button" class="btn-nav-small" onclick="changeMonth(-1)">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <select id="monthSelect" class="month-select-small" onchange="changeMonthYear()">
                                <option value="0">Jan</option>
                                <option value="1">Feb</option>
                                <option value="2">Mar</option>
                                <option value="3">Apr</option>
                                <option value="4">Mei</option>
                                <option value="5">Jun</option>
                                <option value="6">Jul</option>
                                <option value="7">Agt</option>
                                <option value="8">Sep</option>
                                <option value="9">Okt</option>
                                <option value="10">Nov</option>
                                <option value="11">Des</option>
                            </select>
                            <select id="yearSelect" class="year-select-small" onchange="changeMonthYear()"></select>
                            <button type="button" class="btn-nav-small" onclick="changeMonth(1)">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                        <div class="calendar-days">
                            <div class="day-name">M</div>
                            <div class="day-name">S</div>
                            <div class="day-name">S</div>
                            <div class="day-name">R</div>
                            <div class="day-name">K</div>
                            <div class="day-name">J</div>
                            <div class="day-name">S</div>
                        </div>
                        <div class="calendar-grid" id="calendarGrid"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Task Cards Section (90% tinggi) -->
        <div class="col-xl-9 col-md-6">
            <div class="dashboard-card h-100">
                <!-- Header 10% - UPDATED dengan judul tengah -->
                <div class="card-header date-section">
                    <div class="selected-date-info">
                        <div class="date-text">
                            <span id="selectedDayName" class="day-name">Selasa</span>
                            <div class="date-detail">
                                <span id="selectedDateNum">20</span>
                                <span id="selectedMonthYear">Januari 2026</span>
                            </div>
                        </div>
                    </div>

                    <!-- JUDUL TENGAH -->
                    <!-- <div class="section-title">
                        <h5><i class="fas fa-exclamation-circle text-danger"></i> Tugas Prioritas</h5>
                    </div> -->

                    <!-- 4 Mini Stats Cards -->
                    <div class="mini-stats-container">
                        <div class="mini-stat-card" data-status="total">
                            <div class="mini-stat-number" id="dateTotal">0</div>
                            <div class="mini-stat-label">Total</div>
                        </div>
                        <div class="mini-stat-card" data-status="0">
                            <div class="mini-stat-number" id="datePending">0</div>
                            <div class="mini-stat-label">Pending</div>
                        </div>
                        <div class="mini-stat-card" data-status="1">
                            <div class="mini-stat-number" id="dateProgress">0</div>
                            <div class="mini-stat-label">Progres</div>
                        </div>
                        <div class="mini-stat-card" data-status="2">
                            <div class="mini-stat-number" id="dateDone">0</div>
                            <div class="mini-stat-label">Selesai</div>
                        </div>
                    </div>
                </div>

                <!-- 90% CONTENT - 3 Scrollable Cards -->
                <div class="task-content">
                    <div class="status-container">
                        <!-- PENDING -->
                        <div class="status-card pending-card">
                            <div class="status-header">
                                <i class="fas fa-clock"></i>
                                <span>Pending</span>
                                <span class="count" id="pendingCount">0</span>
                            </div>
                            <div class="tasks-scroll" id="pendingScroll">
                                <!-- Tasks akan dimuat JS -->
                            </div>
                        </div>

                        <!-- PROGRESS -->
                        <div class="status-card progress-card">
                            <div class="status-header">
                                <i class="fas fa-spinner fa-spin"></i>
                                <span>In Progress</span>
                                <span class="count" id="progressCount">0</span>
                            </div>
                            <div class="tasks-scroll" id="progressScroll">
                                <!-- Tasks akan dimuat JS -->
                            </div>
                        </div>

                        <!-- DONE -->
                        <div class="status-card done-card">
                            <div class="status-header">
                                <i class="fas fa-check-circle"></i>
                                <span>Selesai</span>
                                <span class="count" id="doneCount">0</span>
                            </div>
                            <div class="tasks-scroll" id="doneScroll">
                                <!-- Tasks akan dimuat JS -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<style>
    /* Stat Cards */
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .stat-info h3 {
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .stat-info p {
        font-size: 14px;
        color: #64748b;
        margin: 0;
    }

    /* Dashboard Card untuk kalender */
    .dashboard-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        border: 1px solid #e5e7eb;
        overflow: hidden;
        height: 100%;
    }

    .card-body {
        padding: 20px;
        /* height: 100px; */
        display: flex;
        flex-direction: column;
    }

    /* Calendar Widget - Compact */
    .calendar-widget {
        background: #f8fafc;
        /* background: #fff5f5; */
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 10px;
    }

    .calendar-header {
        /* background:rgb(206, 231, 255); */
        display: flex;
        gap: 4px;
        align-items: center;
        margin-bottom: 8px;
    }

    .calendar-grid {
        flex: 1;
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 3px;
        overflow: hidden;
    }

    .btn-nav-small {
        width: 28px;
        height: 28px;
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
        color: #64748b;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-nav-small:hover {
        background: #ff6b6b;
        border-color: #ff6b6b;
        color: white;
    }

    .month-select-small,
    .year-select-small {
        flex: 1;
        padding: 6px 8px;
        border: 2px solid #e5e7eb;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #1e293b;
        /* background:#ff6b6b; */
        cursor: pointer;
        transition: all 0.2s;
    }

    .month-select-small:focus,
    .year-select-small:focus {
        outline: none;
        border-color: #ff6b6b;
        box-shadow: 0 0 0 2px rgba(255, 107, 107, 0.1);
    }

    .calendar-days {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 2px;
        margin-bottom: 4px;
    }

    .day-name {
        text-align: center;
        padding: 4px 2px;
        font-size: 9px;
        font-weight: 700;
        color: #64748b;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 2px;
    }

    .day-cell {
        position: relative;
        /* Penting untuk task-count positioning */
        aspect-ratio: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s;
        color: #374151;
        background: white;
        border: 2px solid #f8fafc;
        padding: 4px;
    }

    /* Task Count Indicator */
    .task-count {
        position: absolute;
        top: -3px;
        right: -3px;
        width: 15px;
        height: 15px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 8px;
        /* Lebih kecil */
        font-weight: 700;
        background: #ff6b6b;
        /* Warna merah */
        color: white;
        border: 2px solid white;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        z-index: 10;
    }

    .day-cell:hover {
        background: #fff5f5;
        color: #ff6b6b;
        transform: scale(1.1);
    }

    .day-cell.today {
        background: #dbeafe;
        color: #3b82f6;
    }

    .day-cell.selected {
        background: #ff6b6b;
        color: white;
        box-shadow: 0 2px 8px rgba(255, 107, 107, 0.4);
    }

    .day-cell.disabled {
        color: #cbd5e1;
        background: transparent;
        cursor: not-allowed;
    }

    .day-cell.disabled:hover {
        background: transparent;
        transform: none;
    }

    /* Date Section Header (10% tinggi) */
    .date-section {
        padding: 20px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        height: 100px;
        /* Fixed 10% height */
    }

    .selected-date-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .date-text .day-name {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
    }

    .date-detail {
        display: flex;
        align-items: baseline;
        gap: 8px;
    }

    #selectedDateNum {
        font-size: 32px;
        font-weight: 800;
        color: #ff6b6b;
        line-height: 1;
    }

    #selectedMonthYear {
        font-size: 16px;
        font-weight: 600;
        color: #64748b;
    }

    /* Mini Stats Cards */
    .mini-stats-container {
        display: flex;
        gap: 12px;
    }

    .mini-stat-card {
        flex: 1;
        background: white;
        padding: 12px 16px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border: 1px solid #f1f5f9;
        transition: all 0.2s;
        cursor: default;
    }

    .mini-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }

    .mini-stat-number {
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .mini-stat-label {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .date-section {
            flex-direction: column;
            gap: 16px;
            text-align: center;
        }

        .mini-stats-container {
            flex-wrap: wrap;
        }

        #selectedDateNum {
            font-size: 28px;
        }
    }

    /* Task Content 90% */
    .task-content {
        height: calc(100% - 100px);
        /* 90% sisa */
        padding: 20px;
        overflow: hidden;
    }

    .status-container {
        display: flex;
        gap: 20px;
        height: 100%;
    }

    .status-card {
        flex: 1;
        background: white;
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .status-header {
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 700;
        font-size: 16px;
        border-bottom: 1px solid #f1f5f9;
    }

    .status-header i {
        font-size: 20px;
        width: 24px;
    }

    .status-header .count {
        margin-left: auto;
        background: rgba(255, 255, 255, 0.7);
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 700;
    }

    /* Warna per status */
    .pending-card {
        border-top: 5px solid #f59e0b;
    }

    .pending-card .status-header {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
    }

    .progress-card {
        border-top: 5px solid #3b82f6;
    }

    .progress-card .status-header {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
    }

    .done-card {
        border-top: 5px solid #10b981;
    }

    .done-card .status-header {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #047857;
    }

    /* Scrollable Tasks */
    .tasks-scroll {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #d1d5db transparent;
    }

    .tasks-scroll::-webkit-scrollbar {
        width: 6px;
    }

    .tasks-scroll::-webkit-scrollbar-track {
        background: transparent;
    }

    .tasks-scroll::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 3px;
    }

    /* Individual Task Card */
    .task-item {
        background: white;
        border: 1px solid #f1f5f9;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        transition: all 0.2s;
        cursor: pointer;
    }

    .task-item:hover {
        border-color: #ff6b6b;
        box-shadow: 0 8px 25px rgba(255, 107, 107, 0.15);
        transform: translateY(-2px);
    }

    .task-title {
        font-weight: 600;
        font-size: 14px;
        color: #1e293b;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .priority-star {
        color: #f59e0b;
        font-size: 16px;
    }

    .task-description {
        color: #6b7280;
        font-size: 13px;
        margin-bottom: 12px;
        line-height: 1.4;
    }

    .task-deadline {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        color: #64748b;
        margin-bottom: 12px;
    }

    .task-actions {
        display: flex;
        justify-content: flex-end;
    }

    .btn-action {
        padding: 8px 16px;
        border: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-start {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }

    .btn-complete {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
    }

    .btn-action:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #9ca3af;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 16px;
        opacity: 0.5;
    }

    /* Judul tengah header */
    .section-title {
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        z-index: 10;
    }

    .section-title h5 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
    }


    /* Table Cards */
    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .table-card-header {
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
    }

    .table-card-header h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
    }

    .table-card-header i {
        color: #ff6b6b;
        margin-right: 8px;
    }

    .table-card-body {
        padding: 20px;
    }

    /* DataTables Custom */
    .table {
        margin-bottom: 0;
    }

    .table thead th {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px 8px;
    }

    .table tbody td {
        padding: 12px 8px;
        font-size: 14px;
        color: #1e293b;
    }

    /* Status Badge */
    .badge-status {
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-pending {
        background: #fef3c7;
        color: #f59e0b;
    }

    .badge-progress {
        background: #dbeafe;
        color: #3b82f6;
    }

    .badge-done {
        background: #d1fae5;
        color: #10b981;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .stat-card {
            padding: 16px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            font-size: 20px;
        }

        .stat-info h3 {
            font-size: 24px;
        }
    }
</style>

<script>
    const token = localStorage.getItem('token');
    let taskData = [];
    let taskCounts = {};
    let currentDate = new Date();
    let selectedDate = null;

    // Initialize
    $(document).ready(function() {
        initDashboard();
    });

    async function initDashboard() {
        try {
            initYearSelect();
            await Promise.all([loadStatistics(), loadAllTasks()]);
            initCalendar();
            loadTugasPrioritas();

            // Select today by default
            selectToday();
        } catch (error) {
            console.error('Dashboard init error:', error);
        }
    }

    function selectToday() {
        const today = new Date();
        selectDate(today.getFullYear(), today.getMonth(), today.getDate());
    }

    async function loadAllTasks() {
        try {
            const response = await fetch(`${API_URL}/api/tasks`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });

            if (response.ok) {
                const result = await response.json();
                taskData = result.data || [];
                calculateTaskCounts();
                renderCalendar(); // Render langsung setelah data ready
            }
        } catch (error) {
            console.error('Error loading tasks:', error);
        }
    }

    function calculateTaskCounts() {
        taskCounts = {};
        taskData.forEach(task => {
            if (task.tanggal) {
                taskCounts[task.tanggal] = (taskCounts[task.tanggal] || 0) + 1;
            }
        });
        console.log('Task counts:', taskCounts); // Debug
    }

    // ==================== CALENDAR FUNCTIONS ====================
    function initYearSelect() {
        const yearSelect = document.getElementById('yearSelect');
        if (!yearSelect) return;

        const currentYear = new Date().getFullYear();
        yearSelect.innerHTML = '';

        for (let year = currentYear - 5; year <= currentYear + 10; year++) {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = year;
            if (year === currentYear) option.selected = true;
            yearSelect.appendChild(option);
        }
    }

    function renderCalendar() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const grid = document.getElementById('calendarGrid');

        if (!grid) {
            console.error('Calendar grid not found');
            return;
        }

        grid.innerHTML = '';

        // Empty cells sebelum tanggal 1 (Minggu start = 0)
        for (let i = 0; i < firstDay; i++) {
            const cell = document.createElement('div');
            cell.className = 'day-cell disabled';
            grid.appendChild(cell);
        }

        // Days dengan task count indicator
        const today = new Date();
        for (let day = 1; day <= daysInMonth; day++) {
            const cell = document.createElement('div');
            cell.className = 'day-cell';

            // Nomor tanggal di tengah
            const dayNum = document.createElement('span');
            dayNum.textContent = day;
            dayNum.style.position = 'relative';
            dayNum.style.zIndex = '1';
            cell.appendChild(dayNum);

            const cellDate = new Date(year, month, day);
            const dateKey = cellDate.toISOString().split('T')[0];

            // TASK COUNT INDICATOR - PENTING
            const count = taskCounts[dateKey];
            if (count && count > 0) {
                const taskIndicator = document.createElement('div');
                taskIndicator.className = 'task-count';
                // taskIndicator.textContent = count > 9 ? '+' : count;
                taskIndicator.textContent = count > 9 ? '9+' : count;
                cell.appendChild(taskIndicator);
            }

            // Styling hari ini & selected
            if (cellDate.toDateString() === today.toDateString()) {
                cell.classList.add('today');
            }
            if (selectedDate && cellDate.toDateString() === selectedDate.toDateString()) {
                cell.classList.add('selected');
            }

            cell.onclick = () => selectDate(year, month, day);
            grid.appendChild(cell);
        }
    }

    function updateDateStats(dateKey) {
        const dateTasks = taskData.filter(task => task.tanggal === dateKey);
        const stats = {
            total: 0,
            0: 0,
            1: 0,
            2: 0
        };

        dateTasks.forEach(task => {
            stats.total++;
            stats[task.status]++;
        });

        // Update UI
        document.getElementById('dateTotal').textContent = stats.total;
        document.getElementById('datePending').textContent = stats[0];
        document.getElementById('dateProgress').textContent = stats[1];
        document.getElementById('dateDone').textContent = stats[2];

        console.log(`📅 Date ${dateKey} stats:`, stats);
    }

    // Render tasks untuk tanggal terpilih
    function renderDateTasks() {
        const dateKey = selectedDate ? selectedDate.toISOString().split('T')[0] : null;
        if (!dateKey) return;

        const dateTasks = taskData.filter(task => task.tanggal === dateKey);
        const pendingTasks = dateTasks.filter(t => t.status == 0);
        const progressTasks = dateTasks.filter(t => t.status == 1);
        const doneTasks = dateTasks.filter(t => t.status == 2);

        // Update counts
        document.getElementById('pendingCount').textContent = pendingTasks.length;
        document.getElementById('progressCount').textContent = progressTasks.length;
        document.getElementById('doneCount').textContent = doneTasks.length;

        // Render tasks
        document.getElementById('pendingScroll').innerHTML = renderTaskList(pendingTasks, 'start');
        document.getElementById('progressScroll').innerHTML = renderTaskList(progressTasks, 'complete');
        document.getElementById('doneScroll').innerHTML = renderTaskList(doneTasks, null);
    }

    function renderTaskList(tasks, action) {
        if (!tasks.length) {
            return `
            <div class="empty-state">
                <i class="fas fa-tasks"></i>
                <p>Belum ada tugas ${action ? 'di status ini' : ''}</p>
            </div>
        `;
        }

        return tasks.map(task => `
        <div class="task-item" data-task-id="${task.id_task}">
            <div class="task-title">
                ${task.prioritas ? '<i class="fas fa-star priority-star"></i>' : ''}
                ${task.task}
            </div>
            ${task.keterangan ? `<div class="task-description">${task.keterangan}</div>` : ''}
            <div class="task-deadline">
                <i class="fas fa-calendar"></i>
                ${formatDateTime(task.tanggal, task.waktu)}
            </div>
            <div class="task-actions">
                ${action === 'start' ? 
                    `<button class="btn-action btn-start" onclick="startTask(${task.id_task})">
                        <i class="fas fa-play"></i> Mulai
                    </button>` :
                    action === 'complete' ?
                    `<button class="btn-action btn-complete" onclick="completeTask(${task.id_task})">
                        <i class="fas fa-check"></i> Selesai
                    </button>` : ''
                }
            </div>
        </div>
    `).join('');
    }

    function formatDateTime(date, time) {
        if (!date) return time || '-';
        const d = new Date(date);
        let result = d.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'short'
        });
        if (time) result += ` ${time}`;
        return result;
    }

    function selectDate(year, month, day) {
        selectedDate = new Date(year, month, day);
        const dateStr = selectedDate.toISOString().split('T')[0];

        // Update date display
        document.getElementById('selectedDayName').textContent = selectedDate.toLocaleDateString('id-ID', {
            weekday: 'long'
        });
        document.getElementById('selectedDateNum').textContent = day;
        document.getElementById('selectedMonthYear').textContent = selectedDate.toLocaleDateString('id-ID', {
            month: 'long',
            year: 'numeric'
        });

        updateDateStats(dateStr);
        renderDateTasks(); // ✅ Render tasks
        renderCalendar();
    }

    // Action handlers
    async function startTask(id) {
        try {
            const response = await fetch(`${API_URL}/api/tasks/${id}/start`, {
                method: 'PUT',
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });
            if (response.ok) {
                await loadAllTasks();
                renderDateTasks();
            }
        } catch (error) {
            console.error('Error start task:', error);
        }
    }

    async function completeTask(id) {
        try {
            const response = await fetch(`${API_URL}/api/tasks/${id}/complete`, {
                method: 'PUT',
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });
            if (response.ok) {
                await loadAllTasks();
                renderDateTasks();
            }
        } catch (error) {
            console.error('Error complete task:', error);
        }
    }

    function changeMonth(delta) {
        let month = currentDate.getMonth();
        let year = currentDate.getFullYear();

        month += delta;
        if (month > 11) {
            month = 0;
            year++;
        }
        if (month < 0) {
            month = 11;
            year--;
        }

        currentDate = new Date(year, month, 1);
        document.getElementById('monthSelect').value = month;
        document.getElementById('yearSelect').value = year;
        renderCalendar();
    }

    function changeMonthYear() {
        const monthSelect = document.getElementById('monthSelect');
        const yearSelect = document.getElementById('yearSelect');

        if (!monthSelect || !yearSelect) return;

        const month = parseInt(monthSelect.value);
        const year = parseInt(yearSelect.value);
        currentDate = new Date(year, month, 1);
        renderCalendar();
    }

    function initCalendar() {
        const monthSelect = document.getElementById('monthSelect');
        const yearSelect = document.getElementById('yearSelect');

        if (monthSelect) monthSelect.value = currentDate.getMonth();
        if (yearSelect) yearSelect.value = currentDate.getFullYear();
        renderCalendar();
    }

    // ==================== STATISTICS ====================
    async function loadStatistics() {
        try {
            const [allResponse, pendingResponse, progressResponse, doneResponse] = await Promise.all([
                fetch(`${API_URL}/api/tasks`, {
                    headers: {
                        'Authorization': `Bearer ${token}`
                    }
                }),
                fetch(`${API_URL}/api/tasks?status=0`, {
                    headers: {
                        'Authorization': `Bearer ${token}`
                    }
                }),
                fetch(`${API_URL}/api/tasks?status=1`, {
                    headers: {
                        'Authorization': `Bearer ${token}`
                    }
                }),
                fetch(`${API_URL}/api/tasks?status=2`, {
                    headers: {
                        'Authorization': `Bearer ${token}`
                    }
                })
            ]);

            const [allResult, pendingResult, progressResult, doneResult] = await Promise.all([
                allResponse.ok ? allResponse.json() : null,
                pendingResponse.ok ? pendingResponse.json() : null,
                progressResponse.ok ? progressResponse.json() : null,
                doneResponse.ok ? doneResponse.json() : null
            ]);

            // Update stats dengan safe check
            const totalTugasEl = document.getElementById('totalTugas');
            const totalPendingEl = document.getElementById('totalPending');
            const totalProgressEl = document.getElementById('totalProgress');
            const totalDoneEl = document.getElementById('totalDone');

            if (totalTugasEl) totalTugasEl.textContent = allResult?.total || 0;
            if (totalPendingEl) totalPendingEl.textContent = pendingResult?.total || 0;
            if (totalProgressEl) totalProgressEl.textContent = progressResult?.total || 0;
            if (totalDoneEl) totalDoneEl.textContent = doneResult?.total || 0;

        } catch (error) {
            console.error('Error loading statistics:', error);
            ['totalTugas', 'totalPending', 'totalProgress', 'totalDone'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.textContent = '—';
            });
        }
    }

    // ==================== DATATABLES ====================
    function getStatusBadge(status) {
        if (status == 0) return '<span class="badge-status badge-pending">Pending</span>';
        if (status == 1) return '<span class="badge-status badge-progress">In Progress</span>';
        return '<span class="badge-status badge-done">Selesai</span>';
    }

    function formatDate(dateString) {
        if (!dateString) return '-';
        const date = new Date(dateString);
        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });
    }

    async function loadTugasPrioritas() {
        try {
            const response = await fetch(`${API_URL}/api/tasks`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });

            if (response.ok) {
                const result = await response.json();
                const tasks = result.data.filter(t => t.prioritas == 1 && t.status != 2).slice(0, 5);

                // Destroy existing DataTable
                if ($.fn.DataTable.isDataTable('#tablePrioritas')) {
                    $('#tablePrioritas').DataTable().destroy();
                }

                $('#tablePrioritas').DataTable({
                    data: tasks,
                    columns: [{
                            data: 'task',
                            render: function(data) {
                                return `<div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${data}</div>`;
                            }
                        },
                        {
                            data: 'tanggal',
                            render: formatDate
                        },
                        {
                            data: 'status',
                            render: getStatusBadge
                        }
                    ],
                    pageLength: 5,
                    lengthChange: false,
                    searching: true,
                    info: false,
                    language: {
                        emptyTable: 'Tidak ada tugas prioritas',
                        paginate: {
                            previous: '‹',
                            next: '›'
                        }
                    }
                });
            }
        } catch (error) {
            console.error('Error loading prioritas:', error);
        }
    }
</script>

<?= $this->endSection() ?>