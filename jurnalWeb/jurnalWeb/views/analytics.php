<?php include('../includes/header.php'); ?>
<?php include_once('../config/db.php'); ?>
<?php include_once('../models/Trade.php'); ?>

<?php
$trade = new Trade($GLOBALS['conn']);
$start = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');
$rows = $trade->getTradesByDateRange($start, $end) ?: $trade->getTrades();

// Build cumulative equity curve by date
$daily = [];
while ($r = $rows->fetch_assoc()) {
    $date = $r['entry_date'];
    $signed = 0.0;
    if (!is_null($r['hasil']) && !is_null($r['jumlah'])) {
        $signed = ($r['hasil'] === 'profit') ? (float)$r['jumlah'] : -(float)$r['jumlah'];
    }
    if (!isset($daily[$date])) $daily[$date] = 0;
    $daily[$date] += $signed;
}
ksort($daily);
$labels = array_keys($daily);
$values = [];
$cum = 0;
foreach ($daily as $v) { $cum += $v; $values[] = round($cum, 2); }
?>

<div class="container mx-auto p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Performance Analytics</h2>
        <form class="flex gap-3" method="GET">
            <input class="input" type="date" name="start_date" value="<?php echo htmlspecialchars($start); ?>">
            <input class="input" type="date" name="end_date" value="<?php echo htmlspecialchars($end); ?>">
            <button class="btn-primary" type="submit">Apply</button>
        </form>
    </div>

    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Cumulative Profit/Loss</h3>
        </div>
        <canvas id="equityChart" height="80"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const labels = <?php echo json_encode($labels); ?>;
const data = <?php echo json_encode($values); ?>;
new Chart(document.getElementById('equityChart'), {
  type: 'line',
  data: {
    labels,
    datasets: [{
      label: 'Equity Curve',
      data,
      borderColor: '#8b5cf6',
      backgroundColor: 'rgba(139,92,246,0.15)',
      tension: 0.3,
      fill: true,
      borderWidth: 2,
      pointRadius: 0
    }]
  },
  options: {
    plugins: { legend: { labels: { color: '#cbd5e1' } } },
    scales: {
      x: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(148,163,184,0.1)' } },
      y: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(148,163,184,0.1)' } }
    }
  }
});
</script>

<?php include('../includes/footer.php'); ?>


