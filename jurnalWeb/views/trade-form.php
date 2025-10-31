<?php include('../includes/header.php'); ?>

<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-6">Input Data Trading</h2>
    <form action="../controllers/TradeController.php" method="POST" class="space-y-6">
        <div class="card">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="entry_date" class="label">Entry Date</label>
                    <input type="date" name="entry_date" id="entry_date" class="input" required>
                </div>
                <div>
                    <label for="entry_trade" class="label">Entry Trade</label>
                    <select name="entry_trade" id="entry_trade" class="input" required>
                        <option value="buy">Buy</option>
                        <option value="sell">Sell</option>
                    </select>
                </div>
                <div>
                    <label for="hasil" class="label">Hasil (opsional)</label>
                    <select name="hasil" id="hasil" class="input">
                        <option value="">— Isi nanti —</option>
                        <option value="profit">Profit</option>
                        <option value="cutloss">Cutloss</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="jumlah" class="label">Jumlah (opsional)</label>
                    <input type="number" step="0.01" name="jumlah" id="jumlah" class="input" placeholder="Isi nanti jika belum ada">
                </div>
                <div>
                    <label for="currency" class="label">Mata Uang (opsional)</label>
                    <select name="currency" id="currency" class="input">
                        <option value="">—</option>
                        <option value="USD">USD ($)</option>
                        <option value="IDR">IDR (Rp)</option>
                    </select>
                </div>
                <div>
                    <label for="alasan" class="label">Alasan</label>
                    <input type="text" name="alasan" id="alasan" class="input" placeholder="Contoh: Breakout, Pullback" />
                </div>
            </div>
        </div>

        <div class="card">
            <label for="catatan" class="label">Catatan</label>
            <textarea name="catatan" id="catatan" rows="4" class="input" placeholder="Detail tambahan"></textarea>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="dashboard.php" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan</button>
        </div>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
