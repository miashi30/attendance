<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Record</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f6fa;
            font-size: 18px;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #2e86c1;
            font-size: 2.2rem;
        }

        .form-container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #ddd;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }

        form {
            display: flex;
            flex-direction: column;
        }

        form label {
            margin-top: 15px;
            font-weight: bold;
            color: #333;
            font-size: 1.1rem;
        }

        form input, form select, form button {
            padding: 12px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1.05rem;
        }

        form input:focus, form select:focus {
            outline: none;
            border-color: #2e86c1;
            box-shadow: 0 0 6px rgba(46,134,193,0.5);
        }

        form button {
            margin-top: 25px;
            background: #2e86c1;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.2s ease-in-out;
            font-size: 1.1rem;
            padding: 14px;
            border-radius: 6px;
        }

        form button:hover {
            background: #1b4f72;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            text-align: center;
            color: #2e86c1;
            font-weight: bold;
            text-decoration: none;
            font-size: 1rem;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        /* 📱 Responsive */
        @media (max-width: 600px) {
            body {
                padding: 15px;
                font-size: 16px;
            }
            h1 {
                font-size: 1.8rem;
            }
            .form-container {
                padding: 20px;
            }
            form label {
                font-size: 1rem;
            }
            form input, form select, form button {
                font-size: 1rem;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <h1>Edit Attendance Record</h1>

    <div class="form-container">
        <form method="POST">
            <label for="teacherName">Teacher Name:</label>
            <input type="text" name="teacherName" 
                   value="<?php echo htmlspecialchars($record['teacher_name']); ?>" required>

            <label for="inTime">In Time:</label>
            <input type="time" name="inTime" 
                   value="<?php echo htmlspecialchars($record['in_time']); ?>" required>

            <label for="outTime">Out Time:</label>
            <input type="time" name="outTime" 
                   value="<?php echo htmlspecialchars($record['out_time']); ?>">

            <label for="status">Status:</label>
            <select name="status" required>
                <option value="Present" <?php if ($record['status'] === 'Present') echo 'selected'; ?>>Present</option>
                <option value="Absent" <?php if ($record['status'] === 'Absent') echo 'selected'; ?>>Absent</option>
                <option value="Late" <?php if ($record['status'] === 'Late') echo 'selected'; ?>>Late</option>
            </select>

            <button type="submit">✅ Update Record</button>
        </form>

        <div style="text-align:center;">
            <a class="back-link" href="index.php">⬅ Back to Attendance Records</a>
        </div>
    </div>
</body>
</html>
