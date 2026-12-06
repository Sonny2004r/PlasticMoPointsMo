<?= view('layouts/header', [
    'title' => 'Dashboard',
    'css'   => 'dashboard.css'
]) ?>

<?= view('layouts/navbar') ?>
<?= view('layouts/sidebar') ?>

<div class="content-wrapper">

    <!-- Page Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dashboard</h1>
                    <p class="text-muted">
                        Welcome to Plastic Mo, Points Mo Reverse Vending Machine System
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <!-- Primary Statistics -->
            <div class="row">

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3><?= number_format($totalStudents) ?></h3>
                            <p>Total Students</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?= number_format($activeStudents) ?></h3>
                            <p>Active Students</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?= number_format($totalTransactions) ?></h3>
                            <p>Transactions</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-recycle"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?= number_format($totalBottles) ?></h3>
                            <p>Total Bottles</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-wine-bottle"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Institutional Clearance & Environmental Impact Row -->
            <div class="row">

                <!-- Pending Redemptions Action Card -->
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="info-box bg-white shadow-sm border h-100">
                        <span class="info-box-icon bg-danger elevation-1">
                            <i class="fas fa-clock"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text text-muted">Pending Redemptions</span>
                            <span class="info-box-number text-danger font-weight-bold" style="font-size: 1.4rem;">
                                <?= number_format($pendingRedemptions ?? 0) ?>
                            </span>
                            <a href="<?= base_url('redemptions') ?>" class="text-xs text-primary font-weight-bold">
                                Review Queue &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Monetary Value Cleared -->
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="info-box bg-white shadow-sm border h-100">
                        <span class="info-box-icon bg-teal elevation-1">
                            <i class="fas fa-hand-holding-usd"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text text-muted">Total Fines Settled</span>
                            <span class="info-box-number text-dark font-weight-bold" style="font-size: 1.4rem;">
                                ₱<?= number_format(($totalClearedPoints ?? 0) * 1.00, 2) ?>
                            </span>
                            <span class="text-xs text-success">
                                <i class="fas fa-check-circle"></i> via points offset
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Plastic Mass Diverted -->
                <div class="col-lg-4 col-md-12 mb-3">
                    <div class="info-box bg-white shadow-sm border h-100">
                        <span class="info-box-icon bg-olive elevation-1">
                            <i class="fas fa-leaf"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text text-muted">Plastic Diverted</span>
                            <span class="info-box-number text-dark font-weight-bold" style="font-size: 1.4rem;">
                                <?= number_format($totalBottles * 0.025, 2) ?> kg
                            </span>
                            <span class="text-xs text-muted">~25g per bottle</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Machine Status -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-microchip mr-2"></i>
                        Reverse Vending Machine Status
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <div class="status-card">
                                <h5>ESP32</h5>
                                <span class="badge badge-success" id="esp32-badge">Online</span>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="status-card">
                                <h5>Machine</h5>
                                <span class="badge badge-primary" id="machine-badge">Ready</span>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="status-card">
                                <h5>ESP32-CAM</h5>
                                <span class="badge badge-success">Connected</span>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="status-card">
                                <h5>Current Student</h5>
                                <strong id="session-student-name">No Active Session</strong>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="status-card">
                                <h5>Current Process</h5>
                                <strong id="session-process-status">Waiting for Bottle</strong>
                            </div>
                        </div>

                        <!-- Bin Capacity Gauge -->
                        <div class="col-12 mt-2">
                            <div class="p-3 border rounded bg-light">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="font-weight-bold text-dark">
                                        <i class="fas fa-trash-alt mr-1 text-secondary"></i> Internal Bin Capacity
                                    </span>
                                    <?php 
                                        $binLimit = $maxBinCapacity ?? 100;
                                        $currentBottlesInBin = $totalBottles % $binLimit;
                                        $percentage = min(100, round(($currentBottlesInBin / $binLimit) * 100));
                                        $barColor = $percentage >= 90 ? 'bg-danger' : ($percentage >= 70 ? 'bg-warning' : 'bg-success');
                                    ?>
                                    <span class="badge <?= $barColor ?> px-2 py-1">
                                        <?= $currentBottlesInBin ?> / <?= $binLimit ?> Bottles (<?= $percentage ?>%)
                                    </span>
                                </div>
                                <div class="progress" style="height: 12px; border-radius: 6px;">
                                    <div class="progress-bar progress-bar-striped <?= $barColor ?>" 
                                         role="progressbar" 
                                         style="width: <?= $percentage ?>%; transition: width 0.6s ease;" 
                                         aria-valuenow="<?= $percentage ?>" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                    </div>
                                </div>
                                <small class="text-muted mt-1 d-block">
                                    * Empty collection bin when capacity reaches 90% or higher.
                                </small>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Monthly Bottle Collection Chart -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-2"></i>
                        Monthly Bottle Collection
                    </h3>
                </div>
                <div class="card-body">
                    <div style="height: 280px; position: relative;">
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Tables -->
            <div class="row">

                <div class="col-md-6 mb-3">
                    <div class="card h-100">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-trophy mr-2 text-warning"></i>
                                Top 5 Students
                            </h3>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th class="text-right">Points Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($topStudents)): ?>
                                        <?php foreach($topStudents as $student): ?>
                                        <tr>
                                            <td>
                                                <?= esc($student['first_name']) ?> <?= esc($student['last_name']) ?>
                                            </td>
                                            <td class="text-right font-weight-bold text-success">
                                                <?= number_format($student['points_balance']) ?> pts
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-3">No student records yet.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="card h-100">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-history mr-2"></i>
                                Recent Transactions
                            </h3>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Bottles</th>
                                        <th>Points</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($recentTransactions)): ?>
                                        <?php foreach($recentTransactions as $row): ?>
                                        <tr>
                                            <td>
                                                <?= esc($row['first_name']) ?> <?= esc($row['last_name']) ?>
                                            </td>
                                            <td><?= number_format($row['bottle_count']) ?></td>
                                            <td class="text-success font-weight-bold">+<?= number_format($row['points_earned']) ?></td>
                                            <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">No transactions recorded yet.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php
$months = [];
$bottles = [];

if (!empty($monthlyBottles)) {
    foreach($monthlyBottles as $row){
        $months[] = date('M', mktime(0, 0, 0, $row['month'], 1));
        $bottles[] = (int) $row['bottles'];
    }
}
?>

<script>
new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
            label: 'Bottles Collected',
            data: <?= json_encode($bottles) ?>,
            backgroundColor: '#007bff',
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision: 0 }
            }
        }
    }
});

// Real-Time Machine Polling (Updates status cards without page reload)
// Poll machine status every 2 seconds
function pollMachineStatus() {
    fetch('<?= base_url('api/check-session') ?>')
        .then(response => response.json())
        .then(data => {
            const studentLabel = document.getElementById('session-student-name');
            const processLabel = document.getElementById('session-process-status');
            const machineBadge = document.getElementById('machine-badge');

            // 1. When a student is actively using the machine
            if (data.status === 'ACTIVE') {
                if (studentLabel) {
                    studentLabel.innerHTML = `<span class="text-primary font-weight-bold">${data.student_id}</span>`;
                }
                if (processLabel) {
                    processLabel.innerText = 'Inserting Bottle (' + data.bottle_count + ' bottles)';
                }
                if (machineBadge) {
                    machineBadge.className = 'badge badge-warning';
                    machineBadge.innerText = 'In Use';
                }
            } 
            // 2. When student is logged out / force logged out (status is 'NONE')
            else {
                if (studentLabel) {
                    studentLabel.innerText = 'No Active Session';
                }
                if (processLabel) {
                    processLabel.innerText = 'Waiting for Bottle';
                }
                if (machineBadge) {
                    machineBadge.className = 'badge badge-primary';
                    machineBadge.innerText = 'Ready';
                }
            }
        })
        .catch(err => {
            console.error('Check session error:', err);
        });
}

// Check every 2 seconds
setInterval(pollMachineStatus, 2000);
</script>

<?= view('layouts/footer') ?>