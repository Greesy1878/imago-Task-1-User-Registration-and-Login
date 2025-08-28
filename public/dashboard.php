<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: form_login.php");
    exit;
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: #333;
            margin: 0;
            padding: 0;
        }

        .dashboard-container {
            max-width: 600px;
            margin: 80px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 6px 18px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        h2 {
            color: #444;
            margin-bottom: 10px;
        }

        p {
            font-size: 1.1em;
            color: #666;
        }

        .logout-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 24px;
            background: #ff4b5c;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background: #e84352;
        }
    </style>
</head>

<body>

    <div class="dashboard-container">
        <h2>Selamat Datang, <?= htmlspecialchars($user['username']) ?> 🎉</h2>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>

        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

</body>

</html>