<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Attendance Monitoring System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Teacher Attendance Monitoring System</h1>

    <div class="container">
        <!-- LEFT: Sidebar (Form + Filter + Clear) -->
        <div class="sidebar">
            <!-- Attendance Form (Create) -->
            <h2>➕ Mark Attendance</h2>
            <form action="add.php" method="POST">
                <label for="teacherName">Teacher Name:</label>
                <input type="text" id="teacherName" name="teacherName" required>

                <label for="inTime">In Time:</label>
                <input type="time" id="inTime" name="inTime" required>

                <label for="outTime">Out Time:</label>
                <input type="time" id="outTime" name="outTime">

                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="Present">Present</option>
                    <option value="Absent">Absent</option>
                    <option value="Late">Late</option>
                </select>
                
                <button type="submit">✅ Mark Attendance</button>
            </form>

            <!-- Filter Section -->
            <h2>🔍 Filter Records</h2>
            <form method="GET" class="filter-form">
                <label for="search">Search Teacher:</label>
                <input type="text" id="search" name="search" placeholder="Enter name">

                <label for="date">Filter by Date:</label>
                <input type="date" id="date" name="date">

                <button type="submit">Filter</button>
                <a href="index.php" class="reset-btn">Reset</a>
            </form>

            <!-- Clear All Records -->
            <div class="btn-container">
                <a href="clear.php" class="danger"
                   onclick="return confirm('⚠ Are you sure you want to clear ALL records? This action cannot be undone!');">
                     Clear All Records
                </a>
            </div>
        </div>

        <!-- RIGHT: Attendance Table -->
        <div class="main">
            <h2> Attendance Records</h2>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Teacher Name</th>
                        <th>In Time</th>
                        <th>Out Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $query = "SELECT * FROM attendance WHERE 1=1";
                    $params = [];

                    if (!empty($_GET['search'])) {
                        $query .= " AND teacher_name LIKE ?";
                        $params[] = "%" . $_GET['search'] . "%";
                    }

                    if (!empty($_GET['date'])) {
                        $query .= " AND date = ?";
                        $params[] = $_GET['date'];
                    }

                    $query .= " ORDER BY id DESC";

                    $stmt = $pdo->prepare($query);
                    $stmt->execute($params);

                    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if ($rows) {
                        foreach ($rows as $row) {
                            echo "<tr>
                                    <td>{$row['date']}</td>
                                    <td>{$row['teacher_name']}</td>
                                    <td>{$row['in_time']}</td>
                                    <td>{$row['out_time']}</td>
                                    <td>{$row['status']}</td>
                                    <td>
                                        <a href='edit.php?id={$row['id']}'>✏ Edit</a> | 
                                        <a href='delete.php?id={$row['id']}'>🗑 Delete</a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>No records found</td></tr>";
                    }
                ?>
                </tbody>
            </table>

             <div style="margin-top:20px; text-align:center;">
                <a href="download_pdf.php?search=<?php echo urlencode($_GET['search'] ?? ''); ?>&date=<?php echo urlencode($_GET['date'] ?? ''); ?>" 
                style="background:#2e86c1; color:#fff; padding:10px 15px; 
                        border-radius:5px; text-decoration:none; font-weight:bold;">
                     Download Attendance PDF
                </a>
            </div>

        </div>
    </div>
</body>
</html>
