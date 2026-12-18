<div class="page-header ut-page-hero">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-7">
                <div class="page-header-title">
                    <h5 class="m-b-10">Dashboard <span class="text-warning">/</span> Data Analysis</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>"><i class="feather icon-home"></i></a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="#!">Analysis</a></li>
                </ul>
            </div>
            <div class="col-md-5 text-md-right mt-3 mt-md-0">
                <form method="get" action="<?= site_url('data_analysis') ?>" class="d-inline-flex align-items-center" style="gap: 8px;">
                    <select name="year" class="form-control ut-filter-select" onchange="this.form.submit()">
                        <?php for ($y = date('Y'); $y >= date('Y') - 2; $y--): ?>
                            <option value="<?= $y ?>" <?= ($selected_year == $y) ? 'selected' : '' ?>>Date <?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                    <select name="days" class="form-control ut-filter-select" onchange="this.form.submit()">
                        <option value="7" <?= ($selected_days == 7) ? 'selected' : '' ?>>7 Hari Terakhir</option>
                        <option value="30" <?= ($selected_days == 30) ? 'selected' : '' ?>>30 Hari Terakhir</option>
                        <option value="90" <?= ($selected_days == 90) ? 'selected' : '' ?>>90 Hari Terakhir</option>
                        <option value="0" <?= ($selected_days == 0) ? 'selected' : '' ?>>Semua Waktu</option>
                    </select>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- 4 KARTU KPI UTAMA -->
<div class="row mt-2">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card kpi-card-navy h-100">
            <div class="card-body d-flex align-items-center">
                <div class="kpi-icon-box mr-3" style="background: rgba(255,255,255,0.12); color: #facc15;">
                    <i class="feather icon-box"></i>
                </div>
                <div>
                    <div class="small text-light" style="opacity:0.85;">Total Alat</div>
                    <div class="d-flex align-items-baseline">
                        <h3 class="mb-0 font-weight-bold text-white mr-2"><?= number_format($kpi['total_tools'], 0, ',', '.') ?></h3>
                        <span class="small text-success font-weight-bold">+5% <span class="text-light font-weight-normal">unit stok</span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card kpi-card-amber h-100">
            <div class="card-body d-flex align-items-center">
                <div class="kpi-icon-box mr-3" style="background: rgba(180,83,9,0.15); color: #b45309;">
                    <i class="feather icon-briefcase"></i>
                </div>
                <div>
                    <div class="small font-weight-bold" style="color:#78350f;">Sedang Dipinjam</div>
                    <h3 class="mb-0 font-weight-bold" style="color:#b45309;"><?= number_format($kpi['currently_borrowed'], 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card kpi-card-danger-soft h-100">
            <div class="card-body d-flex align-items-center">
                <div class="kpi-icon-box mr-3" style="background: #fee2e2; color: #dc2626;">
                    <i class="feather icon-alert-circle"></i>
                </div>
                <div>
                    <div class="small text-muted font-weight-bold">Terlambat Kembali</div>
                    <div class="d-flex align-items-baseline">
                        <h3 class="mb-0 font-weight-bold text-danger mr-2"><?= number_format($kpi['overdue_count'], 0, ',', '.') ?></h3>
                        <span class="small text-danger font-weight-bold"><?= $kpi['overdue_count'] > 0 ? 'Butuh perhatian' : 'Aman' ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card kpi-card-teal h-100">
            <div class="card-body d-flex align-items-center">
                <div class="kpi-icon-box mr-3" style="background: rgba(255,255,255,0.16); color: #ffffff;">
                    <i class="feather icon-layers"></i>
                </div>
                <div>
                    <div class="small text-light" style="opacity:0.9;">Total Peminjaman</div>
                    <div class="d-flex align-items-baseline">
                        <h3 class="mb-0 font-weight-bold text-white mr-2"><?= number_format($kpi['total_borrowings'], 0, ',', '.') ?></h3>
                        <span class="badge badge-light text-dark">+12%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- GRAFIK ANALISIS: BAR CHART & DONUT CHART -->
<div class="row">
    <!-- Grafik 1: Alat Paling Sering Dipinjam -->
    <div class="col-lg-7 mb-4">
        <div class="card h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center pt-4 px-4">
                <h5 class="mb-0 font-weight-bold">Alat Paling Sering Dipinjam</h5>
                <span class="badge badge-light border px-3 py-2"><?= $selected_days > 0 ? $selected_days . ' Hari Terakhir' : 'Semua Waktu' ?></span>
            </div>
            <div class="card-body px-4 pb-4">
                <?php if (!empty($top_tools)): ?>
                    <div style="height: 250px;">
                        <canvas id="chartTopTools"></canvas>
                    </div>
                <?php else: ?>
                    <div class="text-center text-muted py-5">Belum ada data peminjaman pada rentang waktu ini.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Grafik 2: Kategori Alat -->
    <div class="col-lg-5 mb-4">
        <div class="card h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center pt-4 px-4">
                <h5 class="mb-0 font-weight-bold">Kategori Alat</h5>
                <span class="badge badge-light border px-3 py-2">Distribusi Inventaris</span>
            </div>
            <div class="card-body px-4 pb-4 d-flex align-items-center">
                <div class="row w-100 align-items-center">
                    <div class="col-6">
                        <div style="height: 210px; position: relative;">
                            <canvas id="chartCategory"></canvas>
                        </div>
                    </div>
                    <div class="col-6">
                        <?php 
                        $cat_colors = ['#2563eb', '#0f766e', '#06b6d4', '#f59e0b'];
                        foreach ($categories as $idx => $cat): 
                        ?>
                            <div class="d-flex align-items-start mb-2">
                                <span style="width:12px; height:12px; border-radius:3px; background:<?= $cat_colors[$idx % 4] ?>; display:inline-block; margin-top:4px; margin-right:8px; flex-shrink:0;"></span>
                                <div class="small">
                                    <div class="font-weight-bold text-dark"><?= htmlspecialchars($cat['label']) ?></div>
                                    <div class="text-muted"><?= $cat['value'] ?> unit (<?= $cat['percentage'] ?>%)</div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TABEL REKOMENDASI PENGADAAN -->
<div class="row" id="rekomendasi-pengadaan">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1 font-weight-bold">Rekomendasi Pengadaan</h5>
                    <p class="text-muted small mb-0">Daftar alat dengan rasio peminjaman tinggi yang membutuhkan penambahan stok</p>
                </div>
                <a href="<?= site_url('stock_tools') ?>" class="btn btn-sm btn-outline-primary">
                    <i class="feather icon-box mr-1"></i> Kelola Stok Alat
                </a>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-ut">
                            <tr>
                                <th>Nama Alat</th>
                                <th>Kategori</th>
                                <th class="text-center">Stok Saat Ini</th>
                                <th style="width: 240px;">Tingkat Peminjaman</th>
                                <th class="text-center">Rekomendasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recommendations)): ?>
                                <?php foreach ($recommendations as $rec): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($rec['tool_name']) ?></strong>
                                            <div class="small text-muted"><?= htmlspecialchars($rec['part_number'] ?? '-') ?></div>
                                        </td>
                                        <td><?= htmlspecialchars($rec['category']) ?></td>
                                        <td class="text-center font-weight-bold"><?= (int)$rec['current_stock'] ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="progress flex-grow-1 mr-2" style="height: 8px; border-radius: 99px; background-color: #e2e8f0;">
                                                    <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $rec['demand_percent'] ?>%; border-radius: 99px;"></div>
                                                </div>
                                                <span class="small font-weight-bold text-muted"><?= $rec['borrow_freq'] ?>x</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge <?= $rec['rec_badge'] ?> px-3 py-2" style="font-size: 0.78rem; border-radius: 6px;">
                                                <?= htmlspecialchars($rec['rec_label']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada data alat untuk dianalisis.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Horizontal Bar Chart - Alat Paling Sering Dipinjam
    const topLabels = <?= json_encode(array_column($top_tools, 'tool_name')) ?>;
    const topValues = <?= json_encode(array_map('intval', array_column($top_tools, 'percentage'))) ?>;

    const ctxTop = document.getElementById('chartTopTools');
    if (ctxTop && topLabels.length > 0) {
        new Chart(ctxTop, {
            type: 'bar',
            data: {
                labels: topLabels,
                datasets: [{
                    label: 'Persentase Peminjaman (%)',
                    data: topValues,
                    backgroundColor: '#2563eb',
                    borderRadius: 6,
                    barThickness: 22
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) { return ctx.parsed.x + '% dari total peminjaman'; }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        max: 100,
                        grid: { color: '#f1f5f9' },
                        ticks: { callback: val => val + '%' }
                    },
                    y: {
                        grid: { display: false },
                        ticks: { font: { weight: '600' }, color: '#1e293b' }
                    }
                }
            }
        });
    }

    // 2. Donut Chart - Kategori Alat
    const catLabels = <?= json_encode(array_column($categories, 'label')) ?>;
    const catValues = <?= json_encode(array_map('intval', array_column($categories, 'percentage'))) ?>;

    const ctxCat = document.getElementById('chartCategory');
    if (ctxCat) {
        new Chart(ctxCat, {
            type: 'doughnut',
            data: {
                labels: catLabels,
                datasets: [{
                    data: catValues,
                    backgroundColor: ['#2563eb', '#0f766e', '#06b6d4', '#f59e0b'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
});
</script>