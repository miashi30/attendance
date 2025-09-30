<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $teacherName = $_POST['teacherName'];
    $inTime = $_POST['inTime'];
    $outTime = !empty($_POST['outTime']) ? $_POST['outTime'] : null;
    $status = $_POST['status'];
    $date = date("Y-m-d");

    $stmt = $pdo->prepare("INSERT INTO attendance (att_date, teacher_name, in_time, out_time, status) 
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$date, $teacherName, $inTime, $outTime, $st
    header("Location: index.php");
    exit;
}
