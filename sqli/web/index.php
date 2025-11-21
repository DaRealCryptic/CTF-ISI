<?php
// web/index.php - vulnerable on purpose for CTF
session_start();

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php');
    exit;
}

// Stop mysqli from throwing exceptions; return false on SQL errors instead
mysqli_report(MYSQLI_REPORT_OFF);

require_once 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // grab raw POST values
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Help beginner payloads succeed: ensure inline comments terminate the trailing quote.
    if (str_contains($username, '--') && !preg_match('/--\s/', $username)) {
        $username .= ' ';
    }

    // Construct vulnerable query intentionally
    // Note: we append the password clause ONLY if a password was submitted.
    // This makes comment-based injections (e.g. "admin' -- ") reliable when password is left blank.
    $sql = "SELECT id, username, role FROM users WHERE username = '$username'";

    if ($password !== '') {
        $sql .= " AND password = '$password'";
    }

    // Log the constructed SQL to container logs so you can inspect what actually reached MySQL
    error_log("DEBUG SQL: " . $sql);

    // run the query (will return false on SQL syntax error because we disabled exceptions)
    $result = $conn->query($sql);

    if ($result === false) {
        // Graceful handling: don't show DB errors to users; use error log
        error_log("SQL ERROR: " . $conn->error);
        $message = 'Login failed.';
    } else if ($result->num_rows >= 1) {
        // Prefer an admin row if the injection returns multiple users
        $selectedRow = null;
        while ($row = $result->fetch_assoc()) {
            if ($selectedRow === null) {
                $selectedRow = $row;
            }
            if ($row['role'] === 'admin') {
                $selectedRow = $row;
                break;
            }
        }

        if ($selectedRow !== null) {
            $_SESSION['user'] = $selectedRow['username'];
            $_SESSION['role'] = $selectedRow['role'];
            $_SESSION['authenticated'] = true;
            $result->free();
            header('Location: dashboard.php');
            exit;
        }

        $result->free();
        $message = 'Login failed.';
    } else {
        $message = 'Login failed.';
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Portal Login</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0b1f3a, #14395b);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: #f3f6fb;
        }

        .login-card {
            width: 360px;
            padding: 32px;
            border-radius: 18px;
            background: rgba(6, 10, 17, 0.85);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.45);
            text-align: center;
        }

        .login-card h1 {
            margin-bottom: 20px;
            font-size: 1.6rem;
            font-weight: 600;
        }

        .image-wrapper {
            width: 160px;
            height: 160px;
            margin: 0 auto 16px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
        }

        .image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 14px;
            text-align: left;
        }

        label {
            font-size: 0.9rem;
            color: #cbd5f4;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            border: 1px solid #2f3d5b;
            border-radius: 8px;
            background: #0d1a2c;
            color: #f9fbff;
            font-size: 0.95rem;
        }

        input:focus {
            outline: none;
            border-color: #3d7eff;
            box-shadow: 0 0 0 2px rgba(61, 126, 255, 0.2);
        }

        button {
            margin-top: 6px;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            background: #3d7eff;
            color: #fff;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        button:hover {
            background: #346be0;
        }

        .alert {
            margin-bottom: 16px;
            padding: 10px 12px;
            border-radius: 8px;
            background: rgba(255, 87, 87, 0.15);
            color: #ffb3b3;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
<div class="login-card">
    <div class="image-wrapper">
        <img src="IMG_5592.png" alt="Access Control">
    </div>
    <h1>Member Portal</h1>
    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <form method="post" action="">
        <label>
            Username
            <input name="username" autocomplete="username">
        </label>
        <label>
            Password
            <input name="password" type="password" autocomplete="current-password">
        </label>
        <button type="submit">Sign In</button>
    </form>
</div>
</body>
</html>
