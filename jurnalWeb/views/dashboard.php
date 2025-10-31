<?php include('../includes/header.php'); ?>
<?php include_once('../controllers/TradeController.php'); ?>
<?php include_once('../config/db.php'); ?>
<?php include_once('../models/Trade.php'); ?>

<div class="container mx-auto p-6">
    <?php
        $tradeModel = new Trade($GLOBALS['conn']);
        $startRange = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-90 days'));
        $endRange = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
        $summary = $tradeModel->summarizeByDateRange($startRange, $endRange);
        $totalTrades = (int)($summary['total_trades'] ?? 0);
        $wins = (int)($summary['wins'] ?? 0);
        $winRate = $totalTrades > 0 ? round(($wins / $totalTrades) * 100, 1) : 0.0;
        $avgPL = (float)($summary['avg_pl'] ?? 0.0);
        $totalPL = round($avgPL * $totalTrades, 2);
    ?>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Dashboard</h2>
        <div class="space-x-2">
            <a href="trade-form.php" class="btn-primary">New Trade</a>
            <a href="dashboard.php?incomplete=1" class="btn-secondary">Lengkapi</a>
            <a href="export-form.php" class="btn-secondary">Export</a>
        </div>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'success') { ?>
        <div class="p-3 mb-4 bg-green-900 text-green-200 rounded border border-green-700">Trade saved successfully.</div>
    <?php } elseif (isset($_GET['status']) && $_GET['status'] === 'error') { ?>
        <div class="p-3 mb-4 bg-red-900 text-red-200 rounded border border-red-700">Failed to save trade.</div>
    <?php } ?>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="card">
            <div class="text-sm text-gray-400">Total P/L</div>
            <div class="text-2xl font-semibold mt-1">$<?php echo number_format($totalPL, 2); ?></div>
            <?php if ($totalPL >= 0) { ?>
                <span class="badge bg-green-900 text-green-300 mt-2">+<?php echo $winRate; ?>%</span>
            <?php } else { ?>
                <span class="badge bg-red-900 text-red-300 mt-2">-<?php echo $winRate; ?>%</span>
            <?php } ?>
        </div>
        <div class="card">
            <div class="text-sm text-gray-400">Win Rate</div>
            <div class="text-2xl font-semibold mt-1"><?php echo $winRate; ?>%</div>
            <span class="badge <?php echo $winRate >= 50 ? 'bg-green-900 text-green-300' : 'bg-red-900 text-red-300'; ?> mt-2"><?php echo $totalTrades; ?> trades</span>
        </div>
        <div class="card">
            <div class="text-sm text-gray-400">Average Gain/Loss</div>
            <div class="text-2xl font-semibold mt-1">$<?php echo number_format($avgPL, 2); ?></div>
        </div>
        <div class="card">
            <div class="text-sm text-gray-400">Total Trades</div>
            <div class="text-2xl font-semibold mt-1"><?php echo $totalTrades; ?></div>
        </div>
    </div>

    <?php $showIncomplete = isset($_GET['incomplete']) && $_GET['incomplete'] == '1'; ?>
    <?php if ($showIncomplete) { ?>
    <div class="card mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Lengkapi Data Belum Terisi</h3>
            <a class="btn-secondary" href="dashboard.php">Tutup</a>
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
                        <th class="py-2">Currency</th>
                        <th class="py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <?php
                    $incompleteRes = $GLOBALS['conn']->query("SELECT * FROM trades WHERE hasil IS NULL OR jumlah IS NULL ORDER BY entry_date DESC, id DESC");
                    while ($r = $incompleteRes && $incompleteRes->num_rows ? $incompleteRes->fetch_assoc() : null) { ?>
                    <tr>
                        <td class="py-2"><?php echo (int)$r['id']; ?></td>
                        <td class="py-2"><?php echo htmlspecialchars($r['entry_date']); ?></td>
                        <td class="py-2"><?php echo strtoupper(htmlspecialchars($r['entry_trade'])); ?></td>
                        <td class="py-2"><?php echo htmlspecialchars($r['alasan']); ?></td>
                        <td class="py-2">
                            <form method="POST" action="../controllers/TradeController.php" class="flex gap-2 items-center">
                                <input type="hidden" name="mode" value="update_result" />
                                <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>" />
                                <select name="hasil" class="input" style="width:120px" required>
                                    <option value="">—</option>
                                    <option value="profit">Profit</option>
                                    <option value="cutloss">Cutloss</option>
                                </select>
                                <input type="number" step="0.01" name="jumlah" class="input" placeholder="Jumlah" style="width:140px" required />
                                <select name="currency" class="input" style="width:110px" required>
                                    <option value="USD">USD</option>
                                    <option value="IDR">IDR</option>
                                </select>
                                <button class="btn-primary" type="submit">Simpan</button>
                            </form>
                        </td>
                        <td class="py-2">
                            <form method="POST" action="../controllers/TradeController.php" onsubmit="return confirm('Hapus trade ini?');">
                                <input type="hidden" name="mode" value="delete_trade" />
                                <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>" />
                                <button class="btn-secondary" type="submit">Delete</button>
                            </form>
                        </td>
                        <td class="py-2"></td>
                        <td class="py-2"></td>
                    </tr>
                    <?php } ?>
                    <?php if (!$incompleteRes || $incompleteRes->num_rows === 0) { ?>
                        <tr><td class="py-3 text-gray-400" colspan="8">Tidak ada data yang perlu dilengkapi.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php } ?>

    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Recent Trades</h3>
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
                    <?php
                    $controller = new TradeController();
                    $trades = $controller->getTrades();
                    while ($row = $trades->fetch_assoc()) {
                        $signed = (!is_null($row['hasil']) && !is_null($row['jumlah']))
                            ? (($row['hasil'] === 'profit') ? (float)$row['jumlah'] : -(float)$row['jumlah'])
                            : 0.0;
                        $plClass = $signed >= 0 ? 'text-green-400' : 'text-red-400';
                        $need = (is_null($row['hasil']) || is_null($row['jumlah']));
                        $action = $need ? " <a class=\\\"btn-secondary ml-2\\\" href=\\\"/jurnalWeb/views/report.php?complete_id={$row['id']}\\\">Lengkapi</a>" : "";
                        echo "<tr>
                                <td class=\"py-2\">{$row['id']}</td>
                                <td class=\"py-2\">{$row['entry_date']}</td>
                                <td class=\"py-2\">" . strtoupper($row['entry_trade']) . "</td>
                                <td class=\"py-2\">" . htmlspecialchars($row['alasan']) . "</td>
                                <td class=\"py-2\">" . ($row['hasil'] ? ucfirst($row['hasil']) : '-') . $action . "</td>
                                <td class=\"py-2 {$plClass}\">" . (is_null($row['jumlah']) ? '<a class=\\"btn-secondary\\" href=\\"/jurnalWeb/views/report.php?complete_id=' . (int)$row['id'] . '\\">Isi</a>' : htmlspecialchars($row['currency']) . ' ' . number_format($signed, 2)) . "</td>
                                <td class=\"py-2\">" . htmlspecialchars($row['catatan']) . "<form method=\"POST\" action=\"../controllers/TradeController.php\" class=\"mt-1\" onsubmit=\"return confirm('Hapus trade ini?');\"><input type=\"hidden\" name=\"mode\" value=\"delete_trade\" /><input type=\"hidden\" name=\"id\" value=\"" . (int)$row['id'] . "\" /><button class=\"btn-secondary\" type=\"submit\">Delete</button></form></td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
