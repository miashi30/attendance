<?php
require __DIR__ . '/vendor/autoload.php';
use Dompdf\Dompdf;

$db = new SQLite3('attendance.db');

$query = "SELECT * FROM attendance WHERE 1=1";
$params = [];

if (!empty($_GET['search'])) {
    $query .= " AND teacher_name LIKE :search";
    $params[':search'] = "%" . $_GET['search'] . "%";
}

if (!empty($_GET['date'])) {
    $query .= " AND date = :date";
    $params[':date'] = $_GET['date'];
}

$query .= " ORDER BY id DESC";

$stmt = $db->prepare($query);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val, SQLITE3_TEXT);
}

$results = $stmt->execute();

$html = "<h2 style='text-align:center;'>Attendance Report</h2>
<table border='1' cellpadding='8' cellspacing='0' width='100%'>
    <tr style='background:#2e86c1; color:#fff;'>
        <th>ID</th>
        <th>Teacher Name</th>
        <th>Date</th>
        <th>In Time</th>
        <th>Out Time</th>
        <th>Status</th>
    </tr>";

while ($row = $results->fetchArray(SQLITE3_ASSOC)) {
    $html .= "<tr>
        <td>{$row['id']}</td>
        <td>{$row['teacher_name']}</td>
        <td>{$row['date']}</td>
        <td>{$row['in_time']}</td>
        <td>{$row['out_time']}</td>
        <td>{$row['status']}</td>
    </tr>";
}

$html .= "</table>";
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("attendance_report.pdf", ["Attachment" => 1]);
exit;
