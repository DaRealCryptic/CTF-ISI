<?php
session_start();

if (
    !isset($_SESSION['user']) ||
    !isset($_SESSION['authenticated']) ||
    $_SESSION['authenticated'] !== true
) {
    header('Location: index.php');
    exit;
}

$user = htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8');
$rawRole = $_SESSION['role'] ?? 'user';
$role = htmlspecialchars($rawRole, ENT_QUOTES, 'UTF-8');
$isAdmin = ($rawRole === 'admin');
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Member Dashboard</title>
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

        .panel-card {
            width: 420px;
            padding: 36px;
            border-radius: 18px;
            background: rgba(6, 10, 17, 0.9);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.45);
            text-align: center;
        }

        h1 {
            margin: 16px 0 4px;
            font-size: 1.7rem;
            font-weight: 600;
        }

        p.subheading {
            margin: 0 0 18px;
            color: #a7b6d6;
            font-size: 0.95rem;
        }

        .image-wrapper {
            width: 160px;
            height: 160px;
            margin: 0 auto 12px;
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

        .info-card {
            margin-top: 20px;
            padding: 18px;
            text-align: left;
            border-radius: 12px;
            background: rgba(15, 29, 48, 0.9);
            border: 1px solid #253859;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            color: #d0dcf7;
        }

        .info-row span {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .info-row strong {
            font-size: 1rem;
            color: #fff;
        }

        .flag-box {
            margin-top: 16px;
            padding: 16px;
            border-radius: 10px;
            background: rgba(26, 63, 109, 0.7);
            border: 1px solid #3d7eff;
            text-align: center;
            font-family: "Courier New", Courier, monospace;
            letter-spacing: 0.5px;
        }

        .notice {
            margin-top: 16px;
            padding: 14px;
            border-radius: 10px;
            background: rgba(255, 206, 86, 0.18);
            border: 1px solid rgba(255, 206, 86, 0.4);
            color: #ffdd8a;
            font-size: 0.95rem;
        }

        .logout-link {
            display: inline-block;
            margin-top: 24px;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            color: #fff;
            border: 1px solid #3d7eff;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .logout-link:hover {
            background: #3d7eff;
            color: #061020;
        }
    </style>
</head>
<body>
<div class="panel-card">
    <div class="image-wrapper">
        <img src="IMG_5592.png" alt="Access Control">
    </div>
    <h1>Welcome back</h1>
    <p class="subheading"><?= $user ?></p>

    <div class="info-card">
        <div class="info-row">
            <span>Signed in as</span>
            <strong><?= $user ?></strong>
        </div>
        <div class="info-row">
            <span>Role</span>
            <strong><?= $role ?></strong>
        </div>

        <?php if ($isAdmin): ?>
            <div class="flag-box">Securinets{enz3l_3al_zori9a}</div>
        <?php else: ?>
            <div class="notice">
                Elevated privileges required. Authenticate as an administrator to reveal secure content.
            </div>
        <?php endif; ?>
    </div>

    <a class="logout-link" href="index.php?logout=1">Logout</a>
</div>
</body>
</html>
