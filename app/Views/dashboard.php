<?php
$pageTitle = 'Dashboard2';
?>
<?= $this->extend('layouts/main_layout') ?>


<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Statistics Cards -->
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

    <!-- Tables Row -->
    <div class="row g-3">
        <!-- Tugas Prioritas -->
        <div class="col-lg-6">
            <div class="table-card">
                <div class="table-card-header">
                    <h5><i class="fas fa-exclamation-circle"></i> Tugas Prioritas</h5>
                </div>
                <div class="table-card-body">
                    <table id="tablePrioritas" class="table">
                        <thead>
                            <tr>
                                <th>Tugas</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tugas Terbaru -->
        <div class="col-lg-6">
            <div class="table-card">
                <div class="table-card-header">
                    <h5><i class="fas fa-history"></i> Tugas Terbaru</h5>
                </div>
                <div class="table-card-body">
                    <table id="tableTerbaru" class="table">
                        <thead>
                            <tr>
                                <th>Tugas</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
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

    // Load Statistics - Updated untuk API Filter
    async function loadStatistics() {
        const token = localStorage.getItem('token');

        try {
            // Parallel API calls untuk performance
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

            // Update cards dengan data dari API
            document.getElementById('totalTugas').textContent = allResult?.total || 0;
            document.getElementById('totalPending').textContent = pendingResult?.total || 0;
            document.getElementById('totalProgress').textContent = progressResult?.total || 0;
            document.getElementById('totalDone').textContent = doneResult?.total || 0;

            console.log('📊 Stats loaded:', {
                total: allResult?.total || 0,
                pending: pendingResult?.total || 0,
                progress: progressResult?.total || 0,
                done: doneResult?.total || 0
            });

        } catch (error) {
            console.error('❌ Error loading statistics:', error);

            // Fallback UI
            document.getElementById('totalTugas').textContent = '—';
            document.getElementById('totalPending').textContent = '—';
            document.getElementById('totalProgress').textContent = '—';
            document.getElementById('totalDone').textContent = '—';
        }
    }


    // Get Status Badge
    function getStatusBadge(status) {
        if (status == 0) {
            return '<span class="badge-status badge-pending">Pending</span>';
        } else if (status == 1) {
            return '<span class="badge-status badge-progress">In Progress</span>';
        } else {
            return '<span class="badge-status badge-done">Selesai</span>';
        }
    }

    // Format Date
    function formatDate(dateString) {
        if (!dateString) return '-';
        const date = new Date(dateString);
        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });
    }

    // Load Tugas Prioritas
    async function loadTugasPrioritas() {
        try {
            const response = await fetch(`${API_URL}/api/tasks`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });

            const result = await response.json();

            if (response.ok) {
                const tasks = result.data
                    .filter(t => t.prioritas == 1 && t.status != 2)
                    .slice(0, 5);

                $('#tablePrioritas').DataTable({
                    data: tasks,
                    columns: [{
                            data: 'task',
                            render: function(data, type, row) {
                                return `<div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${data}</div>`;
                            }
                        },
                        {
                            data: 'tanggal',
                            render: function(data) {
                                return formatDate(data);
                            }
                        },
                        {
                            data: 'status',
                            render: function(data) {
                                return getStatusBadge(data);
                            }
                        }
                    ],
                    paging: true,
                    pageLength: 5,
                    lengthMenu: [5, 10, 15, 25, 50],
                    searching: true,
                    ordering: true,
                    info: true,
                    autoWidth: true,
                    responsive: true,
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

    // Load Tugas Terbaru
    async function loadTugasTerbaru() {
        try {
            const response = await fetch(`${API_URL}/api/tasks`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });

            const result = await response.json();

            if (response.ok) {
                const tasks = result.data.slice(0, 5);

                $('#tableTerbaru').DataTable({
                    data: tasks,
                    columns: [{
                            data: 'task',
                            render: function(data, type, row) {
                                return `<div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${data}</div>`;
                            }
                        },
                        {
                            data: 'created_at',
                            render: function(data) {
                                return formatDate(data);
                            }
                        },
                        {
                            data: 'status',
                            render: function(data) {
                                return getStatusBadge(data);
                            }
                        }
                    ],
                    paging: true,
                    pageLength: 5,
                    lengthMenu: [5, 10, 15, 25, 50],
                    searching: true,
                    ordering: true,
                    info: true,
                    autoWidth: true,
                    responsive: true,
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
                            previous: '‹',
                            next: '›'
                        }
                    }
                });
            }
        } catch (error) {
            console.error('Error loading terbaru:', error);
        }
    }

    // Initialize
    $(document).ready(function() {
        loadStatistics();
        loadTugasPrioritas();
        loadTugasTerbaru();
    });
</script>
<?= $this->endSection() ?>