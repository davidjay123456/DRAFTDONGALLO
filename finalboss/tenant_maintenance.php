<?php
session_start();

// Redirect if not tenant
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

// Get tenant info
$user_id = $_SESSION['user_id'];
$sql_tenant = "SELECT * FROM tenant WHERE user_id = ?";
$stmt = $conn->prepare($sql_tenant);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$tenant = $stmt->get_result()->fetch_assoc();

// Get tenant's contracts for dropdown
$sql_contracts = "SELECT c.contract_id, c.room_id, r.room_number 
                  FROM contract c 
                  JOIN room r ON c.room_id = r.room_id 
                  WHERE c.tenant_id = ?";
$stmt2 = $conn->prepare($sql_contracts);
$stmt2->bind_param("i", $tenant['tenant_id']);
$stmt2->execute();
$contracts = $stmt2->get_result();

// Handle maintenance request submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $contract_id = $_POST['contract_id'];
    $room_id = $_POST['room_id'];
    $request_type = trim($_POST['request_type']);
    $description = trim($_POST['description']);
    $status = "pending"; // Default when submitted

    if (!empty($contract_id) && !empty($room_id) && !empty($request_type)) {
        $sql_insert = "INSERT INTO maintenance (room_id, contract_id, request_type, description, status) VALUES (?, ?, ?, ?, ?)";
        $stmt3 = $conn->prepare($sql_insert);
        $stmt3->bind_param("iisss", $room_id, $contract_id, $request_type, $description, $status);
        $stmt3->execute();
        $success = "Maintenance request submitted successfully!";
    } else {
        $error = "Please fill out all required fields.";
    }
}

// Fetch maintenance requests
$sql_requests = "SELECT m.*, r.room_number 
                 FROM maintenance m 
                 JOIN room r ON m.room_id = r.room_id 
                 JOIN contract c ON m.contract_id = c.contract_id 
                 WHERE c.tenant_id = ?
                 ORDER BY m.maintenance_id DESC";
$stmt4 = $conn->prepare($sql_requests);
$stmt4->bind_param("i", $tenant['tenant_id']);
$stmt4->execute();
$requests = $stmt4->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tenant Maintenance - Dongallo Rental</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: #f9f9f9;
        }

        header {
            background: #007bff;
            color: white;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 22px;
        }

        header nav a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
            font-weight: bold;
        }

        header nav a:hover {
            text-decoration: underline;
        }

        .container {
            width: 90%;
            margin: 40px auto;
        }

        h2 {
            color: #007bff;
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        input[type="submit"]:hover {
            background: #0056b3;
        }

        .success {
            color: green;
            text-align: center;
            font-weight: bold;
        }

        .error {
            color: red;
            text-align: center;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #007bff;
            color: white;
        }

        tr:hover {
            background: #f2f2f2;
        }

        /* Status colors */
        .status {
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 8px;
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

        footer {
            background: #222;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Tenant Maintenance</h1>
        <nav>
            <a href="tenant_dashboard.php">Dashboard</a>
            <a href="tenant_maintenance.php">Maintenance</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="container">
        <h2>Submit Maintenance Request</h2>
        <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

        <form method="POST" action="">
            <label>Contract:</label>
            <select name="contract_id" id="contractSelect" required>
                <option value="">Select Contract</option>
                <?php while ($contract = $contracts->fetch_assoc()): ?>
                    <option value="<?= $contract['contract_id'] ?>" data-room="<?= $contract['room_id'] ?>">
                        Contract #<?= $contract['contract_id'] ?> - Room <?= htmlspecialchars($contract['room_number']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Room ID:</label>
            <input type="number" id="roomID" name="room_id" placeholder="Auto-filled Room ID" readonly required>

            <label>Request Type:</label>
            <input type="text" name="request_type" placeholder="e.g., Plumbing, Electricity, Cleaning" required>

            <label>Description:</label>
            <textarea name="description" rows="4" placeholder="Describe the issue..."></textarea>

            <input type="submit" value="Submit Request">
        </form>

        <h2>Your Maintenance Requests</h2>
        <?php if ($requests->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Request ID</th>
                    <th>Room</th>
                    <th>Request Type</th>
                    <th>Description</th>
                    <th>Status</th>
                </tr>
                <?php while ($row = $requests->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['maintenance_id']) ?></td>
                        <td><?= htmlspecialchars($row['room_number']) ?></td>
                        <td><?= htmlspecialchars($row['request_type']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td>
                            <span class="status <?= strtolower($row['status']) ?>">
                                <?= ucfirst(str_replace('_', ' ', $row['status'])) ?>
                            </span>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p style="text-align:center;">No maintenance requests yet.</p>
        <?php endif; ?>
    </div>

    <footer>
        <p>© <?= date('Y') ?> Dongallo Rental Management System | All Rights Reserved</p>
    </footer>

    <!-- 🧠 Auto-fill Room ID Script -->
    <script>
        const contractSelect = document.getElementById("contractSelect");
        const roomInput = document.getElementById("roomID");

        contractSelect.addEventListener("change", function() {
            const selectedOption = contractSelect.options[contractSelect.selectedIndex];
            const roomId = selectedOption.getAttribute("data-room");
            roomInput.value = roomId ? roomId : "";
        });
    </script>
</body>
</html>
