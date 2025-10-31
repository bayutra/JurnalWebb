<?php
include('../controllers/TradeController.php');

$format = isset($_GET['format']) ? $_GET['format'] : 'csv';
if ($format === 'xls') {
    header('Location: export-excel.php?' . http_build_query($_GET));
    exit;
}

$controller = new TradeController();
$controller->exportCSV();
?>
