<?php
$dsn = "sqlite:" . __DIR__ . "/attendance.db";

try {
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS attendance (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            att_date TEXT NOT NULL,
            teacher_name TEXT NOT NULL,
            in_time TEXT,
            out_time TEXT,
            status TEXT NOT NULL
        )
    ");
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
