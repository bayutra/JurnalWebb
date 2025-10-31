<?php
include('../config/db.php');
include('../models/Trade.php');

$trade = new Trade($GLOBALS['conn']);
$start = isset($_GET['start_date']) ? $_GET['start_date'] : null;
$end = isset($_GET['end_date']) ? $_GET['end_date'] : null;

if ($start && $end) {
    $rows = $trade->getTradesByDateRange($start, $end);
} else {
    $rows = $trade->getTrades();
}

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=trading_report.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "<table border='1'>";
echo "<tr>
        <th>No</th><th>Entry Date</th><th>Entry Trade</th><th>Alasan</th>
        <th>Hasil</th><th>Jumlah</th><th>Currency</th><th>Catatan</th><th>Created At</th>
      </tr>";
while ($row = $rows->fetch_assoc()) {
    echo "<tr>".
        "<td>".htmlspecialchars($row['id'])."</td>".
        "<td>".htmlspecialchars($row['entry_date'])."</td>".
        "<td>".htmlspecialchars($row['entry_trade'])."</td>".
        "<td>".htmlspecialchars($row['alasan'])."</td>".
        "<td>".htmlspecialchars($row['hasil'])."</td>".
        "<td>".htmlspecialchars($row['jumlah'])."</td>".
        "<td>".htmlspecialchars($row['currency'])."</td>".
        "<td>".htmlspecialchars($row['catatan'])."</td>".
        "<td>".htmlspecialchars($row['created_at'])."</td>".
        "</tr>";
}
echo "</table>";
exit;
?>


