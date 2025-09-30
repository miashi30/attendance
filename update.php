<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $teacherName = $_POST['teacherName'];
    $inTime = $_POST['inTime'];
    $outTime = !empty($_POST['outTime']) ? $_POST['outTime'] : null;
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE attendance SET teacher_name=?, in_time=?, out_time=?, status=? WHERE id=?");
    $stmt->execute([$teacherName, $inTime, $outTime, $status, $id]);

    header("Location: index.php");
    exit;
}
