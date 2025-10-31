<?php include('../includes/header.php'); ?>
<?php include_once('../config/db.php'); ?>
<?php include_once('../models/Trade.php'); ?>

<?php
$trade = new Trade($GLOBALS['conn']);
$start = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');
$rows = $trade->getTradesByDateRange($start, $end) ?: $trade->getTrades();
$summary = $trade->summarizeByDateRange($start, $end);
$totalTrades = (int)($summary['total_trades'] ?? 0);
$wins = (int)($summary['wins'] ?? 0);
$winRate = $totalTrades > 0 ? round($wins / $totalTrades * 100, 1) : 0;
$avgPL = (float)($summary['avg_pl'] ?? 0);
?>

<div class="container mx-auto p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Performance Report</h2>
        <a class="btn-secondary" href="export-form.php">Export</a>
    </div>

    <?php $completeId = isset($_GET['complete_id']) ? (int)$_GET['complete_id'] : 0; ?>
    <?php if ($completeId > 0) { $res = $GLOBALS['conn']->query("SELECT * FROM trades WHERE id = " . $completeId . " LIMIT 1"); $rowC = $res ? $res->fetch_assoc() : null; ?>
        <div class="card mb-6">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-semibold">Lengkapi Trade #<?php echo $completeId; ?></h3>
            </div>
            <?php if ($rowC) { ?>
            <form method="POST" action="../controllers/TradeController.php" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <input type="hidden" name="mode" value="update_result" />
                <input type="hidden" name="id" value="<?php echo $completeId; ?>" />
                <div>
                    <label class="label" for="hasil">Hasil</label>
                    <select class="input" id="hasil" name="hasil" required>
                        <option value="">— Pilih —</option>
                        <option value="profit">Profit</option>
                        <option value="cutloss">Cutloss</option>
                    </select>
                </div>
                <div>
                    <label class="label" for="jumlah">Jumlah</label>
                    <input class="input" type="number" step="0.01" id="jumlah" name="jumlah" required />
                </div>
                <div>
                    <label class="label" for="currency">Mata Uang</label>
                    <select class="input" id="currency" name="currency" required>
                        <option value="USD">USD ($)</option>
                        <option value="IDR">IDR (Rp)</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <a class="btn-secondary" href="report.php">Batal</a>
                    <button class="btn-primary" type="submit">Simpan</button>
                </div>
            </form>
            <?php } else { ?>
                <div class="text-sm text-red-300">Data trade tidak ditemukan.</div>
            <?php } ?>
        </div>
    <?php } ?>

    <form method="GET" class="card mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="label" for="start_date">Start</label>
                <input class="input" type="date" id="start_date" name="start_date" value="<?php echo htmlspecialchars($start); ?>">
            </div>
            <div>
                <label class="label" for="end_date">End</label>
                <input class="input" type="date" id="end_date" name="end_date" value="<?php echo htmlspecialchars($end); ?>">
            </div>
            <div class="flex items-end">
                <button class="btn-primary" type="submit">Apply Filters</button>
            </div>
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="card">
            <div class="text-sm text-gray-400">Total Trades</div>
            <div class="text-2xl font-semibold mt-1"><?php echo $totalTrades; ?></div>
        </div>
        <div class="card">
            <div class="text-sm text-gray-400">Win Rate</div>
            <div class="text-2xl font-semibold mt-1"><?php echo $winRate; ?>%</div>
        </div>
        <div class="card">
            <div class="text-sm text-gray-400">Avg. Gain/Loss</div>
            <div class="text-2xl font-semibold mt-1"><?php echo number_format($avgPL, 2); ?></div>
        </div>
        <div class="card">
            <div class="text-sm text-gray-400">Date Range</div>
            <div class="text-2xl font-semibold mt-1 text-sm md:text-xl"><?php echo htmlspecialchars($start); ?> → <?php echo htmlspecialchars($end); ?></div>
        </div>
    </div>

    <div class="card">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-lg font-semibold">Trades</h3>
            <div class="text-sm text-gray-400">Filtered results</div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-400">
                        <th class="py-2">No</th>
                        <th class="py-2">Entry Date</th>
                        <th class="py-2">Entry Trade</th>
                        <th class="py-2">Alasan</th>
                        <th class="py-2">Hasil</th>
                        <th class="py-2">Jumlah</th>
                        <th class="py-2">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <?php while ($row = $rows->fetch_assoc()) { 
                        $signed = (!is_null($row['hasil']) && !is_null($row['jumlah']))
                            ? (($row['hasil'] === 'profit') ? (float)$row['jumlah'] : -(float)$row['jumlah'])
                            : 0.0;
                        $plClass = $signed >= 0 ? 'text-green-400' : 'text-red-400';
                    ?>
                    <tr>
                        <td class="py-2"><?php echo htmlspecialchars($row['id']); ?></td>
                        <td class="py-2"><?php echo htmlspecialchars($row['entry_date']); ?></td>
                        <td class="py-2"><?php echo strtoupper(htmlspecialchars($row['entry_trade'])); ?></td>
                        <td class="py-2"><?php echo htmlspecialchars($row['alasan']); ?></td>
                        <td class="py-2"><?php echo $row['hasil'] ? ucfirst(htmlspecialchars($row['hasil'])) : '<a class="btn-secondary" href="report.php?complete_id=' . (int)$row['id'] . '">Lengkapi</a>'; ?></td>
                        <td class="py-2 <?php echo $plClass; ?>"><?php echo is_null($row['jumlah']) ? '<a class="btn-secondary" href="report.php?complete_id=' . (int)$row['id'] . '">Isi</a>' : htmlspecialchars($row['currency']) . ' ' . number_format($signed, 2); ?></td>
                        <td class="py-2"><?php echo htmlspecialchars($row['catatan']); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>


