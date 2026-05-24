<?php
include '../../includes/config.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="report.csv"');

$output = fopen("php://output", "w");

fputcsv($output, ['Date', 'Total']);

$result = $conn->query("
    SELECT DATE(created_at) as date, SUM(total_price) as total
    FROM orders
    GROUP BY DATE(created_at)
");

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
exit;