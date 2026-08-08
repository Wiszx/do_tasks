<?php
$pageTitle = 'Tugas Saya';
?>
<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Form Add Task -->
    <div class="form-card mb-4">
        <div class="form-card-header">
            <h5><i class="fas fa-plus-circle"></i> <span id="formTitle">Tambah Tugas Baru</span></h5>
        </div>
        <div class="form-card-body">
            <form id="formTugas">
                <input type="hidden" id="taskId">

                <div class="row g-4">
                    <!-- Left Side - Form Inputs -->
                    <div class="col-lg-5">
                        <div class="mb-3">
                            <label class="form-label">Nama Tugas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="task" placeholder="Masukkan nama tugas" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea class="form-control" id="keterangan" rows="3" placeholder="Keterangan tugas (opsional)"></textarea>
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label">Prioritas</label>
                                <div class="priority-toggle" onclick="togglePriority()">
                                    <input type="checkbox" id="prioritas" hidden>
                                    <div class="toggle-btn" id="toggleBtn">
                                        <i class="fas fa-star"></i>
                                        <span id="priorityText">Normal</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side - Calendar & Clock -->
                    <div class="col-lg-7">
                        <div class="row g-3">
                            <!-- Calendar -->
                            <div class="col-md-7">
                                <label class="form-label">Tanggal</label>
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
                                    <input type="hidden" id="tanggal">
                                </div>
                            </div>

                            <!-- Time Picker -->
                            <div class="col-md-5">
                                <label class="form-label">Waktu</label>
                                <div class="clock-widget">
                                    <div class="time-picker-input">
                                        <div class="time-input-wrapper">
                                            <input type="number" id="hourInput" class="time-number-input" min="0" max="23" value="08" oninput="validateHour(this)">
                                            <i class="fas fa-chevron-down dropdown-icon" onclick="showHourDropdown()"></i>
                                            <div class="time-dropdown" id="hourDropdown"></div>
                                        </div>
                                        <span class="time-sep">:</span>
                                        <div class="time-input-wrapper">
                                            <input type="number" id="minuteInput" class="time-number-input" min="0" max="59" value="00" oninput="validateMinute(this)">
                                            <i class="fas fa-chevron-down dropdown-icon" onclick="showMinuteDropdown()"></i>
                                            <div class="time-dropdown" id="minuteDropdown"></div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn-now-time" onclick="setNowTime()">
                                        <i class="fas fa-clock"></i> Waktu Sekarang
                                    </button>
                                    <input type="hidden" id="waktu">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-actions mt-4">
                        <button type="submit" class="btn-submit" id="btnSave">
                            <i class="fas fa-save"></i> Simpan Tugas
                        </button>
                        <button type="button" class="btn-cancel" id="btnCancel" onclick="cancelEdit()" style="display: none;">
                            <i class="fas fa-times"></i> Batal
                        </button>
                    </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="table-card">
        <div class="table-card-body">
            <table id="tableTugas" class="table table-hover">
                <thead>
                    <tr>
                        <th style="width: 4%;">No</th>
                        <th style="width: 29%;">Tugas & Keterangan</th>
                        <th style="width: 14%;">Jadwal</th>
                        <th style="width: 14%;">Dibuat</th>
                        <th style="width: 14%;">Diupdate</th>
                        <th style="width: 10%;">Status</th>
                        <th style="width: 15%;">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<style>
    .form-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .form-card-header {
        padding: 20px 24px;
        border-bottom: 2px solid #f1f5f9;
        background: linear-gradient(135deg, #fff5f5 0%, #fff 100%);
    }

    .form-card-header h5 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
    }

    .form-card-header i {
        color: #ff6b6b;
        margin-right: 10px;
    }

    .form-card-body {
        padding: 28px;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 8px;
        display: block;
    }

    .form-control {
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: #ff6b6b;
        box-shadow: 0 0 0 4px rgba(255, 107, 107, 0.1);
        outline: none;
    }

    textarea.form-control {
        resize: none;
    }

    /* Priority Toggle */
    .priority-toggle {
        cursor: pointer;
    }

    .toggle-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 20px;
        background: #f1f5f9;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        transition: all 0.3s;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
    }

    .toggle-btn i {
        font-size: 18px;
    }

    .toggle-btn.active {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border-color: #fbbf24;
        color: #f59e0b;
    }

    .toggle-btn:hover {
        transform: translateY(-2px);
    }

    /* Calendar Widget - Compact */
    .calendar-widget {
        background: #f8fafc;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 10px;
    }

    .calendar-header {
        display: flex;
        gap: 4px;
        align-items: center;
        margin-bottom: 8px;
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
        background: white;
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
        aspect-ratio: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        cursor: pointer;
        font-size: 11px;
        font-weight: 600;
        transition: all 0.2s;
        color: #475569;
        background: white;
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

    /* Time Picker Widget */
    .clock-widget {
        background: #f8fafc;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px;
    }

    .time-picker-input {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: white;
        padding: 16px;
        border-radius: 12px;
        margin-bottom: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .time-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .time-number-input {
        width: 70px;
        height: 60px;
        font-family: 'Courier New', monospace;
        font-size: 32px;
        font-weight: 700;
        color: #ff6b6b;
        text-align: center;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        background: #f8fafc;
        transition: all 0.3s;
        padding-right: 24px;
    }

    .time-number-input:focus {
        outline: none;
        border-color: #ff6b6b;
        background: white;
        box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1);
    }

    /* Remove spinner */
    .time-number-input::-webkit-inner-spin-button,
    .time-number-input::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .dropdown-icon {
        position: absolute;
        right: 8px;
        color: #94a3b8;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .dropdown-icon:hover {
        color: #ff6b6b;
    }

    .time-dropdown {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        margin-top: 4px;
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        max-height: 200px;
        overflow-y: auto;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .time-dropdown.show {
        display: block;
    }

    .time-option {
        padding: 10px 16px;
        cursor: pointer;
        font-family: 'Courier New', monospace;
        font-size: 16px;
        font-weight: 600;
        color: #475569;
        transition: all 0.2s;
    }

    .time-option:hover {
        background: #fff5f5;
        color: #ff6b6b;
    }

    .time-option.selected {
        background: #ff6b6b;
        color: white;
    }

    .time-sep {
        font-family: 'Courier New', monospace;
        font-size: 32px;
        font-weight: 700;
        color: #ff6b6b;
    }

    .btn-now-time {
        width: 100%;
        padding: 10px 16px;
        background: #ff6b6b;
        border: none;
        border-radius: 8px;
        color: white;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-now-time:hover {
        background: #ff5252;
        transform: translateY(-1px);
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 12px;
    }

    .btn-submit {
        flex: 1;
        padding: 16px 32px;
        background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%);
        border: none;
        border-radius: 12px;
        color: white;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 16px rgba(255, 107, 107, 0.3);
    }

    .btn-submit:hover {
        background: linear-gradient(135deg, #ff5252 0%, #ff3838 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
    }

    .btn-cancel {
        padding: 16px 32px;
        background: #f1f5f9;
        border: none;
        border-radius: 12px;
        color: #64748b;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
        transform: translateY(-1px);
    }

    /* Table Styles */
    .table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .table-card-body {
        padding: 20px;
        overflow-x: auto;
    }

    .table thead th {
        background: #f8fafc;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        border-bottom: 2px solid #e5e7eb;
        padding: 14px 10px;
        white-space: nowrap;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table tbody td {
        padding: 16px 10px;
        font-size: 13px;
        vertical-align: middle;
        border: none;
    }

    /* Row Colors Based on Status */
    .table tbody tr.status-pending {
        background: #fffbeb !important;
    }

    .table tbody tr.status-progress {
        background: #eff6ff !important;
    }

    .table tbody tr.status-done {
        background: #f0fdf4 !important;
    }

    .table tbody tr:hover {
        opacity: 0.9;
    }

    .task-cell {
        line-height: 1.6;
    }

    .task-name {
        display: block;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .task-desc {
        display: block;
        font-size: 12px;
        color: #64748b;
        font-style: italic;
    }

    .badge-status {
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        display: inline-block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-pending {
        background: #fbbf24;
        color: white;
    }

    .badge-progress {
        background: #3b82f6;
        color: white;
    }

    .badge-done {
        background: #10b981;
        color: white;
    }

    /* Icon Only Buttons */
    .btn-action {
        padding: 10px 12px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
        margin: 2px;
    }

    .btn-edit {
        background: #dbeafe;
        color: #3b82f6;
    }

    .btn-edit:hover {
        background: #3b82f6;
        color: white;
        transform: translateY(-2px);
    }

    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .btn-delete:hover {
        background: #dc2626;
        color: white;
        transform: translateY(-2px);
    }

    .btn-start {
        background: #fef3c7;
        color: #f59e0b;
    }

    .btn-start:hover {
        background: #f59e0b;
        color: white;
        transform: translateY(-2px);
    }

    .btn-complete {
        background: #d1fae5;
        color: #10b981;
    }

    .btn-complete:hover {
        background: #10b981;
        color: white;
        transform: translateY(-2px);
    }

    .datetime-cell {
        font-size: 12px;
        line-height: 1.5;
    }

    .date-text {
        display: block;
        font-weight: 600;
        color: #1e293b;
    }

    .time-text {
        display: block;
        color: #64748b;
        font-size: 11px;
    }
</style>


<script>
    const token = localStorage.getItem('token');
    let table;
    let isEditMode = false;
    let currentDate = new Date();
    let selectedDate = new Date();

    $(document).ready(function() {
        initYearSelect();
        initCalendar();
        initTimeInputs();
        loadTasks();
        selectToday();
        setNowTime();
    });

    // Year Select Init
    function initYearSelect() {
        const yearSelect = document.getElementById('yearSelect');
        const currentYear = new Date().getFullYear();

        for (let year = currentYear - 5; year <= currentYear + 10; year++) {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = year;
            if (year === currentYear) {
                option.selected = true;
            }
            yearSelect.appendChild(option);
        }
    }

    // Calendar Functions
    function initCalendar() {
        const today = new Date();
        document.getElementById('monthSelect').value = today.getMonth();
        document.getElementById('yearSelect').value = today.getFullYear();
        renderCalendar();
    }

    function changeMonth(delta) {
        const monthSelect = document.getElementById('monthSelect');
        const yearSelect = document.getElementById('yearSelect');

        let month = parseInt(monthSelect.value);
        let year = parseInt(yearSelect.value);

        month += delta;

        if (month > 11) {
            month = 0;
            year++;
        } else if (month < 0) {
            month = 11;
            year--;
        }

        monthSelect.value = month;
        yearSelect.value = year;
        currentDate = new Date(year, month, 1);
        renderCalendar();
    }

    function changeMonthYear() {
        const month = parseInt(document.getElementById('monthSelect').value);
        const year = parseInt(document.getElementById('yearSelect').value);
        currentDate = new Date(year, month, 1);
        renderCalendar();
    }

    function renderCalendar() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();

        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        const grid = document.getElementById('calendarGrid');
        grid.innerHTML = '';

        // Empty cells
        for (let i = 0; i < firstDay; i++) {
            const cell = document.createElement('div');
            cell.className = 'day-cell disabled';
            grid.appendChild(cell);
        }

        // Days
        const today = new Date();
        for (let day = 1; day <= daysInMonth; day++) {
            const cell = document.createElement('div');
            cell.className = 'day-cell';
            cell.textContent = day;

            const cellDate = new Date(year, month, day);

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

    function selectDate(year, month, day) {
        selectedDate = new Date(year, month, day);
        const dateStr = selectedDate.toISOString().split('T')[0];
        document.getElementById('tanggal').value = dateStr;
        renderCalendar();
    }

    function selectToday() {
        const today = new Date();
        selectDate(today.getFullYear(), today.getMonth(), today.getDate());
    }

    // Time Picker Functions
    function initTimeInputs() {
        // Initialize hour dropdown
        const hourDropdown = document.getElementById('hourDropdown');
        for (let i = 0; i < 24; i++) {
            const option = document.createElement('div');
            option.className = 'time-option';
            option.textContent = String(i).padStart(2, '0');
            option.onclick = () => selectHour(i);
            hourDropdown.appendChild(option);
        }

        // Initialize minute dropdown
        const minuteDropdown = document.getElementById('minuteDropdown');
        for (let i = 0; i < 60; i++) {
            const option = document.createElement('div');
            option.className = 'time-option';
            option.textContent = String(i).padStart(2, '0');
            option.onclick = () => selectMinute(i);
            minuteDropdown.appendChild(option);
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.time-input-wrapper')) {
                document.getElementById('hourDropdown').classList.remove('show');
                document.getElementById('minuteDropdown').classList.remove('show');
            }
        });
    }

    function showHourDropdown() {
        const dropdown = document.getElementById('hourDropdown');
        const minuteDropdown = document.getElementById('minuteDropdown');
        minuteDropdown.classList.remove('show');
        dropdown.classList.toggle('show');

        // Scroll to current value
        const currentValue = document.getElementById('hourInput').value;
        const options = dropdown.querySelectorAll('.time-option');
        options.forEach(opt => {
            if (opt.textContent === currentValue) {
                opt.scrollIntoView({
                    block: 'center'
                });
                opt.classList.add('selected');
            } else {
                opt.classList.remove('selected');
            }
        });
    }

    function showMinuteDropdown() {
        const dropdown = document.getElementById('minuteDropdown');
        const hourDropdown = document.getElementById('hourDropdown');
        hourDropdown.classList.remove('show');
        dropdown.classList.toggle('show');

        // Scroll to current value
        const currentValue = document.getElementById('minuteInput').value;
        const options = dropdown.querySelectorAll('.time-option');
        options.forEach(opt => {
            if (opt.textContent === currentValue) {
                opt.scrollIntoView({
                    block: 'center'
                });
                opt.classList.add('selected');
            } else {
                opt.classList.remove('selected');
            }
        });
    }

    function selectHour(hour) {
        document.getElementById('hourInput').value = String(hour).padStart(2, '0');
        document.getElementById('hourDropdown').classList.remove('show');
    }

    function selectMinute(minute) {
        document.getElementById('minuteInput').value = String(minute).padStart(2, '0');
        document.getElementById('minuteDropdown').classList.remove('show');
    }

    function validateHour(input) {
        let value = input.value.replace(/\D/g, '');
        if (value.length > 2) value = value.slice(0, 2);
        if (parseInt(value) > 23) value = '23';
        input.value = value;
    }

    function validateMinute(input) {
        let value = input.value.replace(/\D/g, '');
        if (value.length > 2) value = value.slice(0, 2);
        if (parseInt(value) > 59) value = '59';
        input.value = value;
    }

    function setNowTime() {
        const now = new Date();
        document.getElementById('hourInput').value = String(now.getHours()).padStart(2, '0');
        document.getElementById('minuteInput').value = String(now.getMinutes()).padStart(2, '0');
    }

    // Toggle Priority
    function togglePriority() {
        const checkbox = document.getElementById('prioritas');
        const toggleBtn = document.getElementById('toggleBtn');
        const text = document.getElementById('priorityText');

        checkbox.checked = !checkbox.checked;
        toggleBtn.classList.toggle('active', checkbox.checked);
        text.textContent = checkbox.checked ? 'Prioritas' : 'Normal';
    }

    // Format DateTime
    function formatDateTime(dateString) {
        if (!dateString) return '-';

        const date = new Date(dateString);
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];

        const dayName = days[date.getDay()];
        const day = String(date.getDate()).padStart(2, '0');
        const month = months[date.getMonth()];
        const year = date.getFullYear();

        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');
        const seconds = String(date.getSeconds()).padStart(2, '0');

        return {
            date: `${dayName}, ${day} ${month} ${year}`,
            time: `${hours}:${minutes}:${seconds}`
        };
    }

    // Load Tasks
    function loadTasks() {
        if (table) {
            table.destroy();
        }

        table = $('#tableTugas').DataTable({
            ajax: {
                url: `${API_URL}/api/tasks`,
                headers: {
                    'Authorization': `Bearer ${token}`
                },
                dataSrc: 'data'
            },
            columns: [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        let priorityIcon = row.prioritas == 1 ? '<i class="fas fa-star" style="color: #f59e0b; margin-right: 6px;"></i>' : '';
                        let taskName = `<span class="task-name">${priorityIcon}${row.task}</span>`;
                        let taskDesc = row.keterangan ? `<span class="task-desc">${row.keterangan}</span>` : '';
                        return `<div class="task-cell">${taskName}${taskDesc}</div>`;
                    }
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        if (!row.tanggal && !row.waktu) return '<span style="color: #cbd5e1;">-</span>';

                        let jadwal = '';
                        if (row.tanggal) {
                            const dt = formatDateTime(row.tanggal);
                            jadwal += `<span class="date-text">${dt.date}</span>`;
                        }
                        if (row.waktu) {
                            jadwal += `<span class="time-text">${row.waktu}</span>`;
                        }
                        return `<div class="datetime-cell">${jadwal}</div>`;
                    }
                },
                {
                    data: 'created_at',
                    render: function(data) {
                        const dt = formatDateTime(data);
                        return `<div class="datetime-cell">
                            <span class="date-text">${dt.date}</span>
                            <span class="time-text">${dt.time}</span>
                        </div>`;
                    }
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        if (row.created_at === row.updated_at) {
                            return '<span style="color: #cbd5e1;">-</span>';
                        }
                        const dt = formatDateTime(row.updated_at);
                        return `<div class="datetime-cell">
                            <span class="date-text">${dt.date}</span>
                            <span class="time-text">${dt.time}</span>
                        </div>`;
                    }
                },
                {
                    data: 'status',
                    render: function(data) {
                        if (data == 0) return '<span class="badge-status badge-pending">Pending</span>';
                        if (data == 1) return '<span class="badge-status badge-progress">Progress</span>';
                        return '<span class="badge-status badge-done">Selesai</span>';
                    }
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        let buttons = '';

                        if (row.status != 2) {
                            buttons += `<button class="btn-action btn-edit" onclick="editTask(${row.id_task})" title="Edit"><i class="fas fa-edit"></i></button>`;
                        }

                        if (row.status == 0) {
                            buttons += `
                                <button class="btn-action btn-start" onclick="startTask(${row.id_task})" title="Mulai"><i class="fas fa-play"></i></button>
                                <button class="btn-action btn-delete" onclick="deleteTask(${row.id_task})" title="Hapus"><i class="fas fa-trash"></i></button>
                            `;
                        } else if (row.status == 1) {
                            buttons += `<button class="btn-action btn-complete" onclick="completeTask(${row.id_task})" title="Selesai"><i class="fas fa-check"></i></button>`;
                        }

                        return buttons;
                    }
                }
            ],
            createdRow: function(row, data) {
                if (data.status == 0) {
                    $(row).addClass('status-pending');
                } else if (data.status == 1) {
                    $(row).addClass('status-progress');
                } else if (data.status == 2) {
                    $(row).addClass('status-done');
                }
            },
            paging: true,
            pageLength: 5,
            lengthMenu: [5, 10, 15, 25, 50],
            searching: true,
            ordering: true,
            info: true,
            autoWidth: true,
            responsive: true,
            order: [
                [3, 'desc']
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                infoFiltered: "(difilter dari _MAX_ data)",
                emptyTable: "Belum ada tugas",
                loadingRecords: "Memuat data...",
                processing: "Sedang memproses...",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    first: "<<",
                    last: ">>",
                    next: ">",
                    previous: "<"
                }
            }
        });
    }

    // Edit Task
    async function editTask(id) {
        try {
            const response = await fetch(`${API_URL}/api/tasks/${id}`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });

            const result = await response.json();

            if (response.ok) {
                const task = result.data;

                if (task.status == 2) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tidak Bisa Edit!',
                        text: 'Tugas yang sudah selesai tidak bisa diedit',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: true,
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#ff6b6b'
                    });
                    return;
                }

                isEditMode = true;
                document.getElementById('formTitle').textContent = 'Edit Tugas';
                document.getElementById('taskId').value = task.id_task;
                document.getElementById('task').value = task.task;
                document.getElementById('keterangan').value = task.keterangan || '';

                // Set date
                if (task.tanggal) {
                    const date = new Date(task.tanggal);
                    selectedDate = date;
                    currentDate = new Date(date);
                    document.getElementById('tanggal').value = task.tanggal;
                    document.getElementById('monthSelect').value = date.getMonth();
                    document.getElementById('yearSelect').value = date.getFullYear();
                    renderCalendar();
                }

                // Set time
                if (task.waktu) {
                    const timeParts = task.waktu.split(':');
                    document.getElementById('hourInput').value = timeParts[0];
                    document.getElementById('minuteInput').value = timeParts[1];
                }

                // Set priority
                const checkbox = document.getElementById('prioritas');
                const toggleBtn = document.getElementById('toggleBtn');
                const text = document.getElementById('priorityText');

                checkbox.checked = task.prioritas == 1;
                toggleBtn.classList.toggle('active', task.prioritas == 1);
                text.textContent = task.prioritas == 1 ? 'Prioritas' : 'Normal';

                document.getElementById('btnCancel').style.display = 'block';

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    // Cancel Edit
    function cancelEdit() {
        isEditMode = false;
        document.getElementById('formTitle').textContent = 'Tambah Tugas Baru';
        document.getElementById('formTugas').reset();
        document.getElementById('taskId').value = '';
        document.getElementById('btnCancel').style.display = 'none';

        selectToday();
        setNowTime();

        const toggleBtn = document.getElementById('toggleBtn');
        const text = document.getElementById('priorityText');
        toggleBtn.classList.remove('active');
        text.textContent = 'Normal';
    }

    // Form Submit
    document.getElementById('formTugas').addEventListener('submit', async (e) => {
        e.preventDefault();

        const btnSave = document.getElementById('btnSave');
        const originalText = btnSave.innerHTML;
        btnSave.disabled = true;
        btnSave.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

        const taskId = document.getElementById('taskId').value;

        const data = {
            task: document.getElementById('task').value
        };

        const keterangan = document.getElementById('keterangan').value;
        if (keterangan) {
            data.keterangan = keterangan;
        }

        const tanggal = document.getElementById('tanggal').value;
        if (tanggal) {
            data.tanggal = tanggal;
        }

        const hour = document.getElementById('hourInput').value.padStart(2, '0');
        const minute = document.getElementById('minuteInput').value.padStart(2, '0');
        if (hour && minute) {
            data.waktu = `${hour}:${minute}:00`;
        }

        data.prioritas = document.getElementById('prioritas').checked ? 1 : 0;

        if (!taskId) {
            data.status = 0;
        }

        try {
            const url = taskId ? `${API_URL}/api/tasks/${taskId}` : `${API_URL}/api/tasks`;
            const method = taskId ? 'PUT' : 'POST';

            const response = await fetch(url, {
                method: method,
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (response.ok) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: result.messages,
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: true,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#ff6b6b',
                });

                cancelEdit();
                loadTasks();
            } else {
                let errorMsg = 'Terjadi kesalahan';
                if (result.messages) {
                    if (typeof result.messages === 'object') {
                        errorMsg = Object.values(result.messages)[0];
                    } else {
                        errorMsg = result.messages;
                    }
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: errorMsg,
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: true,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#ff6b6b'
                });
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Terjadi kesalahan koneksi',
                timer: 2000,
                timerProgressBar: true,
                showConfirmButton: true,
                confirmButtonText: 'OK',
                confirmButtonColor: '#ff6b6b'
            });
        } finally {
            btnSave.disabled = false;
            btnSave.innerHTML = originalText;
        }
    });

    // Start, Complete, Delete functions
    async function startTask(id) {
        const result = await Swal.fire({
            title: 'Mulai Tugas?',
            text: 'Tugas akan berstatus In Progress',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#ff6b6b',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Mulai!',
            cancelButtonText: 'Batal'
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch(`${API_URL}/api/tasks/${id}/start`, {
                    method: 'PUT',
                    headers: {
                        'Authorization': `Bearer ${token}`
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.messages,
                        confirmButtonColor: '#ff6b6b',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: true,
                        confirmButtonText: 'OK',
                    });
                    loadTasks();
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }
    }

    async function completeTask(id) {
        const result = await Swal.fire({
            title: 'Selesaikan Tugas?',
            text: 'Tugas akan berstatus Selesai',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Selesai!',
            cancelButtonText: 'Batal'
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch(`${API_URL}/api/tasks/${id}/complete`, {
                    method: 'PUT',
                    headers: {
                        'Authorization': `Bearer ${token}`
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.messages,
                        confirmButtonColor: '#10b981',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: true,
                        confirmButtonText: 'OK',
                    });
                    loadTasks();
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }
    }

    async function deleteTask(id) {
        const result = await Swal.fire({
            title: 'Hapus Tugas?',
            text: 'Data akan dihapus permanen',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch(`${API_URL}/api/tasks/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': `Bearer ${token}`
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Terhapus!',
                        text: data.messages,
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: true,
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#ff6b6b'
                    });
                    loadTasks();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: true,
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#ff6b6b'
                    });
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }
    }
</script>

<?= $this->endSection() ?>