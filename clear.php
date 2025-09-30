<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/db.php';

try {
    $pdo->exec("DELETE FROM attendance");
} catch (PDOException $e) {
    die("Error clearing records: " . $e->getMessage());
}

header("Location: index.php");
exit;
