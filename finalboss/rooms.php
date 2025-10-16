<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dongallo";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get available rooms
$sql = "SELECT room_number, room, room_rate, status FROM room WHERE status='available'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Rooms - Dongallo Rental</title>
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
        header h1 { margin: 0; }
        header a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-weight: bold;
        }
        header a:hover { text-decoration: underline; }
        h2 {
            text-align: center;
            margin: 40px 0 20px;
            color: #007bff;
        }
        table {
            width: 90%;
            margin: 0 auto 50px;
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
        .no-data {
            text-align: center;
            padding: 30px;
            font-size: 18px;
            color: #555;
        }
    </style>
</head>
<body>
    <header>
        <h1>Dongallo Rental</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
        </nav>
    </header>

    <h2>Available Rooms</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Room Number</th>
                <th>Room Name</th>
                <th>Rate (₱)</th>
                <th>Status</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['room_number']) ?></td>
                    <td><?= htmlspecialchars($row['room']) ?></td>
                    <td><?= number_format($row['room_rate'], 2) ?></td>
                    <td><?= ucfirst($row['status']) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p class="no-data">No available rooms at the moment.</p>
    <?php endif; ?>

    <footer>
        <p>© <?= date('Y') ?> Dongallo Rental Management System | All Rights Reserved</p>
    </footer>
</body>
</html>