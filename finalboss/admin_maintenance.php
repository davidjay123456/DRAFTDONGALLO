<?php
session_start();

// Redirect if not admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dongallo";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle status update
if (isset($_POST['update_status'])) {
    $maintenance_id = $_POST['maintenance_id'];
    $new_status = $_POST['status'];
    $sql_update = "UPDATE maintenance SET status = ?, updated_at = NOW() WHERE maintenance_id = ?";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("si", $new_status, $maintenance_id);
    $stmt->execute();
    $success = "Status updated successfully!";
}

// Fetch all maintenance requests
$sql = "SELECT m.*, r.room_number, t.full_name AS tenant_name 
        FROM maintenance m
        LEFT JOIN room r ON m.room_id = r.room_id
        LEFT JOIN tenant t ON m.tenant_id = t.tenant_id
        ORDER BY m.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Maintenance - Dongallo Rental</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            line-height: 1.6;
        }

        header {
            background: #007bff;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 24px;
        }

        header nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        header nav a:hover {
            text-decoration: underline;
        }

        .container {
            width: 95%;
            max-width: 1400px;
            margin: 30px auto;
        }

        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            font-size: 26px;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px 20px;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }

        .filter-section {
            text-align: right;
            margin-bottom: 20px;
        }

        .filter-section label {
            font-weight: bold;
            margin-right: 10px;
        }

        .filter-section select {
            padding: 8px 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        .table-wrapper {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #007bff;
            color: white;
            font-weight: bold;
        }

        tr:hover {
            background: #f9f9f9;
        }

        td {
            color: #555;
        }

        form {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        select {
            padding: 6px 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .update-btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 7px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .update-btn:hover {
            background: #0056b3;
        }

        .status {
            display: inline-block;
            font-weight: bold;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 13px;
        }

        .status.pending {
            color: #ff9800;
            background: #fff3e0;
        }

        .status.in_progress {
            color: #2196f3;
            background: #e3f2fd;
        }

        .status.completed {
            color: #4caf50;
            background: #e8f5e9;
        }

        .no-data {
            text-align: center;
            padding: 50px;
            color: #888;
        }

        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 15px;
                padding: 20px;
            }

            header nav a {
                margin-left: 10px;
                margin-right: 10px;
            }

            .container {
                width: 98%;
            }

            .filter-section {
                text-align: center;
            }

            th, td {
                padding: 10px;
                font-size: 13px;
            }

            form {
                flex-direction: column;
                gap: 5px;
            }

            select, .update-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Admin Maintenance</h1>
        <nav>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_maintenance.php">Maintenance</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="container">
        <h2>Maintenance Requests</h2>
        <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>

        <div class="filter-section">
            <label for="statusFilter">Filter by Status:</label>
            <select id="statusFilter">
                <option value="all">Show All</option>
                <option value="pending">Pending</option>
                <option value="in_progress">In Progress</option>
                <option value="completed">Completed</option>
            </select>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="table-wrapper">
                <table id="maintenanceTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tenant</th>
                            <th>Room</th>
                            <th>Request Type</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Update Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr data-status="<?= strtolower($row['status']) ?>">
                                <td><?= $row['maintenance_id'] ?></td>
                                <td><?= htmlspecialchars($row['tenant_name'] ?? 'Unknown') ?></td>
                                <td><?= htmlspecialchars($row['room_number'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['request_type']) ?></td>
                                <td><?= htmlspecialchars($row['description']) ?></td>
                                <td>
                                    <span class="status <?= strtolower($row['status']) ?>">
                                        <?= ucfirst(str_replace('_', ' ', $row['status'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="">
                                        <input type="hidden" name="maintenance_id" value="<?= $row['maintenance_id'] ?>">
                                        <select name="status">
                                            <option value="pending" <?= $row['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="in_progress" <?= $row['status'] == 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                            <option value="completed" <?= $row['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                        </select>
                                        <button type="submit" name="update_status" class="update-btn">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <p class="no-data">No maintenance requests found.</p>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>© <?= date('Y') ?> Dongallo Rental Management System | All Rights Reserved</p>
    </footer>

    <script>
        const statusFilter = document.getElementById('statusFilter');
        const rows = document.querySelectorAll('#maintenanceTable tbody tr[data-status]');

        statusFilter.addEventListener('change', function() {
            const filterValue = this.value;
            rows.forEach(row => {
                const rowStatus = row.getAttribute('data-status');
                if (filterValue === 'all' || rowStatus === filterValue) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>