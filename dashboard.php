<?php

require 'includes/auth_check.php';
require 'config/database.php';

include 'includes/header.php';

/* =========================
   BASIC STATS
========================= */
$customers = $pdo->query("SELECT COUNT(*) as total FROM customers")->fetch();
$items = $pdo->query("SELECT COUNT(*) as total FROM items")->fetch();
$quotations = $pdo->query("SELECT COUNT(*) as total FROM quotations")->fetch();
$revenue = $pdo->query("SELECT SUM(grand_total) as total FROM quotations")->fetch();

/* =========================
   MONTHLY REVENUE
========================= */
$monthly = $pdo->query("
    SELECT MONTH(created_at) as month,
           SUM(grand_total) as total
    FROM quotations
    GROUP BY MONTH(created_at)
    ORDER BY MONTH(created_at)
")->fetchAll(PDO::FETCH_ASSOC);

$monthNames = [
    1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',
    5=>'May',6=>'Jun',7=>'Jul',8=>'Aug',
    9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'
];

$months = [];
$totals = [];

foreach($monthly as $m){
    $months[] = $monthNames[$m['month']] ?? $m['month'];
    $totals[] = $m['total'];
}

/* =========================
   TOP CUSTOMERS
========================= */
$topCustomers = $pdo->query("
    SELECT c.name, SUM(q.grand_total) as total
    FROM quotations q
    JOIN customers c ON q.customer_id = c.id
    GROUP BY q.customer_id
    ORDER BY total DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

$customerNames = [];
$customerTotals = [];

foreach($topCustomers as $c){
    $customerNames[] = $c['name'];
    $customerTotals[] = $c['total'];
}

/* =========================
   TOP ITEMS
========================= */
$topItems = $pdo->query("
    SELECT i.name, SUM(qi.quantity) as qty
    FROM quotation_items qi
    JOIN items i ON qi.item_id = i.id
    GROUP BY qi.item_id
    ORDER BY qty DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

$itemNames = [];
$itemQty = [];

foreach($topItems as $i){
    $itemNames[] = $i['name'];
    $itemQty[] = $i['qty'];
}

/* =========================
   RECENT QUOTATIONS
========================= */
$recentQuotes = $pdo->query("
    SELECT q.id, q.quotation_no, c.name as customer_name, q.grand_total, q.quotation_date
    FROM quotations q
    JOIN customers c ON q.customer_id = c.id
    ORDER BY q.id DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
:root {
    --primary: #4361ee;
    --success: #2ec4b6;
    --warning: #ff9f1c;
    --danger: #e71d36;
    --dark: #2b2d42;
}

body {
    background: #f0f2f5;
}

.stat-card {
    border: none;
    border-radius: 15px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    overflow: hidden;
    cursor: pointer;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.stat-card .card-body {
    padding: 1.5rem;
    position: relative;
    z-index: 1;
}

.stat-card .icon-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: absolute;
    right: 20px;
    top: 20px;
    opacity: 0.15;
    font-size: 28px;
    transition: all 0.3s ease;
    background: white;
}

.stat-card:hover .icon-circle {
    opacity: 0.25;
    transform: scale(1.1);
}

.stat-label {
    font-size: 0.85rem;
    opacity: 0.9;
    margin-bottom: 5px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.stat-value {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0;
}

.stat-card small {
    opacity: 0.8;
    font-size: 0.8rem;
}

.bg-primary-custom { background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%); }
.bg-success-custom { background: linear-gradient(135deg, #2ec4b6 0%, #1a936f 100%); }
.bg-warning-custom { background: linear-gradient(135deg, #ff9f1c 0%, #ff6b35 100%); }
.bg-danger-custom { background: linear-gradient(135deg, #e71d36 0%, #c1121f 100%); }

.chart-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    transition: box-shadow 0.3s ease;
}

.chart-card:hover {
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.chart-card .card-header {
    background: white;
    border-bottom: 2px solid #f0f0f0;
    font-weight: 600;
    padding: 1.25rem 1.5rem;
    border-radius: 15px 15px 0 0 !important;
    display: flex;
    align-items: center;
}

.recent-table {
    margin-bottom: 0;
}

.recent-table thead {
    background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
    color: white;
}

.recent-table th {
    font-weight: 500;
    border: none;
    padding: 1rem;
    font-size: 0.9rem;
}

.recent-table td {
    padding: 1rem;
    vertical-align: middle;
    font-size: 0.9rem;
}

.recent-table tbody tr {
    transition: background 0.2s ease;
}

.recent-table tbody tr:hover {
    background: #f8f9fa;
}

.greeting {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--dark);
}

.date-display {
    color: #6c757d;
    font-size: 0.95rem;
}

.btn-primary {
    background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
    border: none;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
}

.btn-outline-primary {
    color: #4361ee;
    border-color: #4361ee;
    transition: all 0.3s ease;
}

.btn-outline-primary:hover {
    background: #4361ee;
    color: white;
    transform: translateY(-2px);
}

.amount-badge {
    font-weight: 600;
    color: #2ec4b6;
}

.empty-state {
    padding: 3rem;
    text-align: center;
    color: #6c757d;
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.3;
}
</style>

<div class="d-flex">

    <?php include 'includes/sidebar.php'; ?>

    <div class="flex-grow-1 p-4" style="min-height:100vh;">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="greeting mb-1">👋 Welcome, <?= htmlspecialchars($_SESSION['user_name']); ?>!</h2>
                <p class="date-display mb-0"><i class="far fa-calendar-alt me-2"></i><?= date('l, F j, Y'); ?></p>
            </div>
            <a href="quotations/create.php" class="btn btn-primary rounded-pill px-4 py-2">
                <i class="fas fa-plus-circle me-2"></i>New Quotation
            </a>
        </div>

        <!-- STATS CARDS -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card text-white bg-primary-custom h-100">
                    <div class="card-body">
                        <div class="icon-circle"><i class="fas fa-users"></i></div>
                        <p class="stat-label">Total Customers</p>
                        <h3 class="stat-value"><?= number_format($customers['total']) ?></h3>
                        <small><i class="fas fa-building me-1"></i>Active accounts</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card text-white bg-success-custom h-100">
                    <div class="card-body">
                        <div class="icon-circle"><i class="fas fa-boxes"></i></div>
                        <p class="stat-label">Total Items</p>
                        <h3 class="stat-value"><?= number_format($items['total']) ?></h3>
                        <small><i class="fas fa-tags me-1"></i>Products listed</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card text-white bg-warning-custom h-100">
                    <div class="card-body">
                        <div class="icon-circle"><i class="fas fa-file-invoice"></i></div>
                        <p class="stat-label">Quotations</p>
                        <h3 class="stat-value"><?= number_format($quotations['total']) ?></h3>
                        <small><i class="fas fa-check-circle me-1"></i>Total generated</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card text-white bg-danger-custom h-100">
                    <div class="card-body">
                        <div class="icon-circle"><i class="fas fa-chart-line"></i></div>
                        <p class="stat-label">Total Revenue</p>
                        <h3 class="stat-value">PKR <?= number_format($revenue['total'] ?? 0, 0) ?></h3>
                        <small><i class="fas fa-arrow-up me-1"></i>Lifetime earnings</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- CHARTS ROW -->
        <div class="row mb-4">
            <div class="col-lg-8 mb-4">
                <div class="card chart-card h-100">
                    <div class="card-header">
                        <i class="fas fa-chart-bar me-2" style="color: #4361ee;"></i>
                        Monthly Revenue Overview
                    </div>
                    <div class="card-body">
                        <canvas id="revenueChart" height="80"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-4">
                <div class="card chart-card h-100">
                    <div class="card-header">
                        <i class="fas fa-trophy me-2" style="color: #ff9f1c;"></i>
                        Top 5 Customers
                    </div>
                    <div class="card-body d-flex align-items-center">
                        <canvas id="customerChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- BOTTOM ROW -->
        <div class="row">
            <div class="col-lg-5 mb-4">
                <div class="card chart-card h-100">
                    <div class="card-header">
                        <i class="fas fa-star me-2" style="color: #2ec4b6;"></i>
                        Top Selling Items
                    </div>
                    <div class="card-body">
                        <canvas id="itemChart" height="200"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 mb-4">
                <div class="card chart-card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>
                            <i class="fas fa-clock me-2" style="color: #4361ee;"></i>
                            Recent Quotations
                        </span>
                        <a href="quotations/index.php" class="btn btn-sm btn-outline-primary rounded-pill">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <?php if(!empty($recentQuotes)): ?>
                        <div class="table-responsive">
                            <table class="table recent-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Quotation No</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($recentQuotes as $quote): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($quote['quotation_no']) ?></strong></td>
                                        <td><?= htmlspecialchars($quote['customer_name']) ?></td>
                                        <td><span class="amount-badge">PKR <?= number_format($quote['grand_total'] ?? 0, 0) ?></span></td>
                                        <td><?= date('M d, Y', strtotime($quote['quotation_date'])) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-file-invoice"></i>
                            <h5>No Quotations Yet</h5>
                            <p class="text-muted">Start by creating your first quotation</p>
                            <a href="quotations/create.php" class="btn btn-primary rounded-pill mt-2">
                                <i class="fas fa-plus me-2"></i>Create Quotation
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
// Chart Colors
const chartColors = {
    primary: 'rgba(67, 97, 238, 0.8)',
    primaryLight: 'rgba(67, 97, 238, 0.2)',
    success: 'rgba(46, 196, 182, 0.8)',
    warning: 'rgba(255, 159, 28, 0.8)',
    pieColors: [
        'rgba(67, 97, 238, 0.8)',
        'rgba(46, 196, 182, 0.8)',
        'rgba(255, 159, 28, 0.8)',
        'rgba(231, 29, 54, 0.8)',
        'rgba(114, 9, 183, 0.8)'
    ]
};

// Monthly Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
            label: 'Revenue (PKR)',
            data: <?= json_encode($totals) ?>,
            backgroundColor: chartColors.primary,
            borderColor: chartColors.primary,
            borderWidth: 0,
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(0,0,0,0.8)',
                padding: 12,
                cornerRadius: 8,
                callbacks: {
                    label: function(context) {
                        return 'PKR ' + context.parsed.y.toLocaleString();
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,0.05)' },
                ticks: {
                    callback: function(value) {
                        return 'PKR ' + value.toLocaleString();
                    }
                }
            },
            x: {
                grid: { display: false }
            }
        }
    }
});

// Top Customers Chart
const customerCtx = document.getElementById('customerChart').getContext('2d');
new Chart(customerCtx, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($customerNames) ?>,
        datasets: [{
            data: <?= json_encode($customerTotals) ?>,
            backgroundColor: chartColors.pieColors,
            borderWidth: 3,
            borderColor: '#fff',
            hoverBorderWidth: 4,
            hoverBorderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    usePointStyle: true,
                    pointStyleWidth: 12,
                    font: { size: 11 }
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'PKR ' + context.parsed.toLocaleString();
                    }
                }
            }
        }
    }
});

// Top Items Chart
const itemCtx = document.getElementById('itemChart').getContext('2d');
new Chart(itemCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($itemNames) ?>,
        datasets: [{
            label: 'Units Sold',
            data: <?= json_encode($itemQty) ?>,
            backgroundColor: chartColors.success,
            borderColor: chartColors.success,
            borderWidth: 0,
            borderRadius: 6,
            barThickness: 25,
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
                    label: function(context) {
                        return context.parsed.x + ' units sold';
                    }
                }
            }
        },
        scales: {
            x: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,0.05)' },
                ticks: {
                    stepSize: 1
                }
            },
            y: {
                grid: { display: false }
            }
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>