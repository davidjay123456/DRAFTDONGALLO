<?php
// Database connection for dynamic data
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dongallo";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Dynamic data
$room_count = $conn->query("SELECT COUNT(*) AS total FROM room WHERE status='available'")->fetch_assoc()['total'] ?? 0;
$tenant_count = $conn->query("SELECT COUNT(*) AS total FROM tenant")->fetch_assoc()['total'] ?? 0;
$maint_count = $conn->query("SELECT COUNT(*) AS total FROM maintenance")->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dongallo Rental - Home</title>
    <style>
        /* RESET & BASE */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #2c3e50;
            line-height: 1.6;
        }

        /* HEADER */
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
            font-size: 28px;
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
            font-size: 15px;
            transition: background 0.3s ease;
        }

        header nav a:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 100px 20px;
        }

        .hero h2 {
            font-size: 42px;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 35px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero a {
            display: inline-block;
            background: white;
            color: #667eea;
            padding: 14px 35px;
            border-radius: 8px;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.2s ease;
        }

        .hero a:hover {
            transform: translateY(-2px);
        }

        /* FEATURES SECTION */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            padding: 70px 60px;
            background: #ffffff;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-box {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            padding: 35px 25px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.15);
        }

        .feature-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .feature-box h3 {
            color: #667eea;
            margin-bottom: 12px;
            font-size: 22px;
            font-weight: 700;
        }

        .feature-box p {
            font-size: 15px;
            line-height: 1.6;
            color: #666;
        }

        /* STATS SECTION */
        .stats {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 70px 20px;
        }

        .stats h3 {
            font-size: 32px;
            margin-bottom: 40px;
            font-weight: 700;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .stat {
            background: white;
            color: #667eea;
            padding: 30px 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease;
        }

        .stat:hover {
            transform: translateY(-5px);
        }

        .stat h2 {
            font-size: 48px;
            margin-bottom: 8px;
            font-weight: 800;
            color: #667eea;
        }

        .stat p {
            font-size: 16px;
            color: #555;
            font-weight: 600;
        }

        /* FOOTER */
        footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 25px 20px;
            font-size: 14px;
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            header {
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }

            header h1 {
                font-size: 22px;
            }

            header nav {
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero {
                padding: 70px 20px;
            }

            .hero h2 {
                font-size: 32px;
            }

            .hero p {
                font-size: 16px;
            }

            .features {
                padding: 50px 20px;
                gap: 25px;
            }

            .stats {
                padding: 50px 20px;
            }

            .stats h3 {
                font-size: 26px;
            }

            .stat h2 {
                font-size: 36px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>🏢 Dongallo Rental</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
            <a href="room.php">Rooms</a>
        </nav>
    </header>

    <section class="hero">
        <h2>Welcome to Dongallo Rental Management</h2>
        <p>Manage rooms, tenants, and maintenance requests all in one place with our comprehensive property management system.</p>
        <a href="login.php">Get Started</a>
    </section>

    <section class="features">
        <div class="feature-box">
            <div class="feature-icon">🏠</div>
            <h3>Room Availability</h3>
            <p>Browse and manage available rooms with real-time status updates and comprehensive room information.</p>
        </div>
        <div class="feature-box">
            <div class="feature-icon">👥</div>
            <h3>Tenant Management</h3>
            <p>Keep track of tenant information, contracts, and payments efficiently with our streamlined system.</p>
        </div>
        <div class="feature-box">
            <div class="feature-icon">🛠️</div>
            <h3>Maintenance Tracking</h3>
            <p>Submit and monitor maintenance requests quickly and easily with automated tracking and updates.</p>
        </div>
    </section>

    <section class="stats">
        <h3>System Overview!</h3>
        <div class="stat-grid">
            <div class="stat">
                <h2><?= $room_count ?></h2>
                <p>Available Rooms</p>
            </div>
            <div class="stat">
                <h2><?= $tenant_count ?></h2>
                <p>Total Tenants</p>
            </div>
            <div class="stat">
                <h2><?= $maint_count ?></h2>
                <p>Maintenance Requests</p>
            </div>
        </div>
    </section>

    <footer>
        <p>© <?= date('Y') ?> Dongallo Rental Management System | All Rights Reserved</p>
    </footer>
</body>
</html>