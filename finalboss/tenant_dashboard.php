<?php
session_start();

// Redirect if not logged in or not tenant
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'tenant') {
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

// Fetch tenant info
$user_id = $_SESSION['user_id'];
$sql_tenant = "SELECT * FROM tenant WHERE user_id = ?";
$stmt = $conn->prepare($sql_tenant);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$tenant = $stmt->get_result()->fetch_assoc();

// Fetch tenant maintenance requests count
$sql_maintenance = "SELECT COUNT(*) AS total FROM maintenance m 
                    JOIN contract c ON m.contract_id = c.contract_id 
                    WHERE c.tenant_id = ?";
$stmt2 = $conn->prepare($sql_maintenance);
$stmt2->bind_param("i", $tenant['tenant_id']);
$stmt2->execute();
$maintenance_count = $stmt2->get_result()->fetch_assoc()['total'] ?? 0;

// Fetch tenant contracts
$sql_contracts = "SELECT * FROM contract WHERE tenant_id = ?";
$stmt3 = $conn->prepare($sql_contracts);
$stmt3->bind_param("i", $tenant['tenant_id']);
$stmt3->execute();
$contracts = $stmt3->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Dashboard - Dongallo Rental</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #2c3e50;
        }

        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            font-size: 24px;
            font-weight: 700;
        }

        header nav {
            display: flex;
            gap: 10px;
        }

        header nav a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s ease;
        }

        header nav a:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .dashboard {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome {
            text-align: center;
            margin-bottom: 40px;
        }

        .welcome h2 {
            color: #667eea;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #666;
            font-size: 16px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            padding: 30px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            color: #667eea;
            font-size: 20px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .card p {
            font-size: 16px;
            color: #555;
        }

        .section-title {
            color: #667eea;
            font-size: 26px;
            margin-bottom: 25px;
            text-align: center;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 18px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
        }

        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            text-align: center;
        }

        td {
            color: #555;
            text-align: center;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 16px;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-terminated {
            background: #f8d7da;
            color: #721c24;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 25px;
            font-size: 14px;
            margin-top: 60px;
        }

        @media (max-width: 768px) {
            header {
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }

            header h1 {
                font-size: 20px;
            }

            .welcome h2 {
                font-size: 26px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 14px;
            }

            th, td {
                padding: 12px 8px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>🏢 Tenant Dashboard</h1>
        <nav>
            <a href="tenant_dashboard.php">Home</a>
            <a href="tenant_maintenance.php">Maintenance</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="dashboard">
        <div class="welcome">
            <h2>Welcome, <?= htmlspecialchars($tenant['name'] ?? $_SESSION['username']) ?> 👋</h2>
            <p>Here's an overview of your current rental information.</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>🛠️ Maintenance Requests</h3>
                <p><?= $maintenance_count ?> Active Request<?= $maintenance_count != 1 ? 's' : '' ?></p>
            </div>

            <div class="card">
                <h3>📄 Contracts</h3>
                <p><?= $contracts->num_rows ?> Active Contract<?= $contracts->num_rows != 1 ? 's' : '' ?></p>
            </div>

            <div class="card">
                <h3>🏠 Room Info</h3>
                <p>View your assigned room and rental details</p>
            </div>
        </div>

        <h2 class="section-title">📜 Your Contracts</h2>
        
        <?php if ($contracts->num_rows > 0): ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Contract ID</th>
                            <th>Room ID</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Monthly Rent</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $contracts->fetch_assoc()): ?>
                            <tr>
                                <td>#<?= htmlspecialchars($row['contract_id']) ?></td>
                                <td><?= htmlspecialchars($row['room_id']) ?></td>
                                <td><?= date('M d, Y', strtotime($row['start_date'])) ?></td>
                                <td><?= $row['end_date'] ? date('M d, Y', strtotime($row['end_date'])) : 'Ongoing' ?></td>
                                <td>₱<?= number_format($row['monthly_rent'], 2) ?></td>
                                <td>
                                    <span class="status-badge status-<?= $row['status'] ?>">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="table-container">
                <div class="no-data">No active contracts found</div>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>© <?= date('Y') ?> Dongallo Rental Management System | All Rights Reserved</p>
    </footer>
</body>
</html>