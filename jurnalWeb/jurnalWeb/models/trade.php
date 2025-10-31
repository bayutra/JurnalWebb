<?php
class Trade {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Simpan trade dengan skema baru
    public function saveTrade($entry_date, $entry_trade, $alasan, $hasil, $jumlah, $currency, $catatan) {
        $sql = "INSERT INTO trades (entry_date, entry_trade, alasan, hasil, jumlah, currency, catatan) VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            return false;
        }

        $hasilParam = $hasil === null || $hasil === '' ? null : $hasil;
        $jumlahParam = $jumlah === null || $jumlah === '' ? null : (float)$jumlah;
        $currencyParam = $currency === null || $currency === '' ? null : $currency;

        $stmt->bind_param(
            'ssssdds',
            $entry_date,
            $entry_trade,
            $alasan,
            $hasilParam,
            $jumlahParam,
            $currencyParam,
            $catatan
        );

        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Fungsi untuk mengambil semua data trading
    public function getTrades() {
        $sql = "SELECT * FROM trades ORDER BY entry_date DESC, id DESC";
        $result = $this->conn->query($sql);
        return $result;
    }

    // Ambil data trading berdasarkan rentang tanggal (inklusif)
    public function getTradesByDateRange($startDate, $endDate) {
        $sql = "SELECT * FROM trades WHERE entry_date BETWEEN ? AND ? ORDER BY entry_date ASC, id ASC";
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            return false;
        }
        $stmt->bind_param('ss', $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        return $result;
    }

    // Hitung ringkasan sederhana untuk dashboard/report
    public function summarizeByDateRange($startDate, $endDate) {
        // hitung wins berdasarkan hasil='profit';
        // avg_pl: rata-rata jumlah bertanda, abaikan baris yang belum memiliki hasil/jumlah
        $sql = "SELECT COUNT(*) as total_trades,
                       SUM(CASE WHEN hasil = 'profit' THEN 1 ELSE 0 END) as wins,
                       AVG(CASE WHEN hasil = 'profit' THEN jumlah
                                WHEN hasil = 'cutloss' THEN -jumlah
                                ELSE NULL END) as avg_pl
                FROM trades
                WHERE entry_date BETWEEN ? AND ?";
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            return [ 'total_trades' => 0, 'wins' => 0, 'avg_pl' => 0 ];
        }
        $stmt->bind_param('ss', $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row;
    }

    // Update hasil/jumlah/currency untuk trade tertentu
    public function updateResult($id, $hasil, $jumlah, $currency) {
        $sql = "UPDATE trades SET hasil = ?, jumlah = ?, currency = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            return false;
        }
        $stmt->bind_param('sdsi', $hasil, $jumlah, $currency, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Hapus trade berdasarkan id
    public function deleteById($id) {
        $sql = "DELETE FROM trades WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) { return false; }
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
?>
