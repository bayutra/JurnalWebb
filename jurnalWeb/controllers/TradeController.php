<?php
include_once('../models/Trade.php');
include_once('../config/db.php');

class TradeController {

    // Fungsi untuk menyimpan data trading (skema baru)
    public function saveTrade($entry_date, $entry_trade, $alasan, $hasil, $jumlah, $currency, $catatan) {
        $trade = new Trade($GLOBALS['conn']);
        return $trade->saveTrade($entry_date, $entry_trade, $alasan, $hasil, $jumlah, $currency, $catatan);
    }

    // Fungsi untuk mengambil semua data trading
    public function getTrades() {
        $trade = new Trade($GLOBALS['conn']);
        return $trade->getTrades();
    }

    // Fungsi untuk ekspor data CSV
    public function exportCSV() {
        $trade = new Trade($GLOBALS['conn']);

        $start = isset($_GET['start_date']) ? $_GET['start_date'] : null;
        $end = isset($_GET['end_date']) ? $_GET['end_date'] : null;
        if ($start && $end) {
            $trades = $trade->getTradesByDateRange($start, $end);
        } else {
            $trades = $trade->getTrades();
        }
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename=trading_data.csv');
        
        $output = fopen('php://output', 'w');
        
        fputcsv($output, ['No', 'Entry Date', 'Entry Trade', 'Alasan', 'Hasil', 'Jumlah', 'Currency', 'Catatan', 'Created At']);
        
        while ($row = $trades->fetch_assoc()) {
            fputcsv($output, [
                $row['id'],
                $row['entry_date'],
                $row['entry_trade'],
                $row['alasan'],
                $row['hasil'],
                $row['jumlah'],
                $row['currency'],
                $row['catatan'],
                $row['created_at']
            ]);
        }
        
        fclose($output);
    }
}
?>

<?php
// Handle POST request to save a trade
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['mode']) && $_POST['mode'] === 'update_result') {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $hasil = isset($_POST['hasil']) ? trim($_POST['hasil']) : '';
        $jumlah = isset($_POST['jumlah']) ? trim($_POST['jumlah']) : '';
        $currency = isset($_POST['currency']) ? trim($_POST['currency']) : '';

        $errors = [];
        if ($id <= 0) { $errors[] = 'id'; }
        if (!in_array($hasil, ['profit','cutloss'], true)) { $errors[] = 'hasil'; }
        if ($jumlah === '' || !is_numeric($jumlah) || (float)$jumlah <= 0) { $errors[] = 'jumlah'; }
        if (!in_array(strtoupper($currency), ['USD','IDR'], true)) { $errors[] = 'currency'; }

        if (!empty($errors)) {
            $qs = http_build_query(['status' => 'invalid', 'fields' => implode(',', $errors), 'id' => $id]);
            header('Location: ../views/complete-trade.php?' . $qs);
            exit;
        }

        $trade = new Trade($GLOBALS['conn']);
        $ok = $trade->updateResult($id, $hasil, (float)$jumlah, strtoupper($currency));
        $status = $ok ? 'success' : 'error';
        header('Location: ../views/report.php?status=' . $status);
        exit;
    }

    if (isset($_POST['mode']) && $_POST['mode'] === 'delete_trade') {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($id <= 0) {
            header('Location: ../views/dashboard.php?status=error');
            exit;
        }
        $trade = new Trade($GLOBALS['conn']);
        $ok = $trade->deleteById($id);
        $status = $ok ? 'deleted' : 'error';
        $back = isset($_POST['back']) && $_POST['back'] === 'report' ? '../views/report.php' : '../views/dashboard.php';
        header('Location: ' . $back . '?status=' . $status);
        exit;
    }
    $entry_date = isset($_POST['entry_date']) ? trim($_POST['entry_date']) : '';
    $entry_trade = isset($_POST['entry_trade']) ? trim($_POST['entry_trade']) : '';
    $alasan = isset($_POST['alasan']) ? trim($_POST['alasan']) : '';
    $hasil = isset($_POST['hasil']) ? trim($_POST['hasil']) : '';
    $jumlah = isset($_POST['jumlah']) ? trim($_POST['jumlah']) : '';
    $currency = isset($_POST['currency']) ? trim($_POST['currency']) : '';
    $catatan = isset($_POST['catatan']) ? trim($_POST['catatan']) : '';

    $errors = [];
    if ($entry_date === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $entry_date)) { $errors[] = 'entry_date'; }
    if (!in_array($entry_trade, ['buy','sell'], true)) { $errors[] = 'entry_trade'; }
    // hasil, jumlah, currency boleh kosong (menyusul). Jika diisi, validasi.
    if ($hasil !== '' && !in_array($hasil, ['profit','cutloss'], true)) { $errors[] = 'hasil'; }
    if ($jumlah !== '' && (!is_numeric($jumlah) || (float)$jumlah <= 0)) { $errors[] = 'jumlah'; }
    if ($currency !== '' && !in_array(strtoupper($currency), ['USD','IDR'], true)) { $errors[] = 'currency'; }

    if (!empty($errors)) {
        $qs = http_build_query(['status' => 'invalid', 'fields' => implode(',', $errors)]);
        header('Location: ../views/trade-form.php?' . $qs);
        exit;
    }

    $controller = new TradeController();
    $saved = $controller->saveTrade(
        $entry_date,
        $entry_trade,
        $alasan,
        $hasil !== '' ? $hasil : null,
        $jumlah !== '' ? (float)$jumlah : null,
        $currency !== '' ? strtoupper($currency) : null,
        $catatan
    );

    $status = $saved ? 'success' : 'error';
    header('Location: ../views/dashboard.php?status=' . $status);
    exit;
}
?>