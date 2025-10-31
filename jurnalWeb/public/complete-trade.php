<?php include('../includes/header.php'); ?>
<?php include_once('../config/db.php'); ?>
<?php include_once('../models/Trade.php'); ?>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$trade = new Trade($GLOBALS['conn']);
$row = null;
if ($id > 0) {
    $res = $GLOBALS['conn']->query("SELECT * FROM trades WHERE id = " . $id . " LIMIT 1");
    if ($res) { $row = $res->fetch_assoc(); }
}
?>

<div class="container mx-auto p-6 max-w-xl">
    <h2 class="text-2xl font-bold mb-4">Lengkapi Hasil & Jumlah</h2>
    <?php if (!$row) { ?>
        <div class="card">Data tidak ditemukan.</div>
    <?php } else { ?>
    <div class="card mb-4">
        <div class="text-sm text-gray-400">Trade #<?php echo htmlspecialchars($row['id']); ?> — <?php echo htmlspecialchars($row['entry_date']); ?> (<?php echo strtoupper(htmlspecialchars($row['entry_trade'])); ?>)</div>
        <div class="mt-1 text-gray-200">Alasan: <?php echo htmlspecialchars($row['alasan']); ?></div>
    </div>
    <form method="POST" action="../controllers/TradeController.php" class="space-y-4">
        <input type="hidden" name="mode" value="update_result" />
        <input type="hidden" name="id" value="<?php echo $id; ?>" />
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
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
        </div>
        <div class="flex justify-end gap-2">
            <a class="btn-secondary" href="../views/report.php">Batal</a>
            <button class="btn-primary" type="submit">Simpan</button>
        </div>
    </form>
    <?php } ?>
</div>

<?php include('../includes/footer.php'); ?>

