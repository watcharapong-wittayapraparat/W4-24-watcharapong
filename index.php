<?php
    session_start();
    if (!isset($_SESSION["username"])) {
        header("Location: login.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>หน้าหลัก</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --bg: #f5f6f8;
        --card: #ffffff;
        --border: #e4e6eb;
        --ink: #1a1d23;
        --muted: #6b7280;
        --accent: #4338ca;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    html, body { height: 100%; }

    body {
        font-family: "IBM Plex Sans Thai", sans-serif;
        background: var(--bg);
        color: var(--ink);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }

    .card {
        width: 100%;
        max-width: 380px;
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 40px 36px;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04), 0 8px 24px rgba(16, 24, 40, 0.06);
        text-align: center;
    }

    .avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        margin: 0 auto 20px;
        background: var(--accent);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: 600;
    }

    h1 {
        font-size: 15px;
        font-weight: 500;
        color: var(--muted);
        margin-bottom: 4px;
    }

    .username {
        font-size: 21px;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 32px;
    }

    .logout {
        display: inline-block;
        width: 100%;
        padding: 11px;
        border: 1px solid var(--border);
        border-radius: 9px;
        color: var(--ink);
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: background 0.15s, border-color 0.15s;
    }

    .logout:hover {
        background: #f9fafb;
        border-color: #d1d5db;
    }
</style>
</head>
<body>

    <div class="card">
        <div class="avatar"><?= strtoupper(substr($_SESSION["username"], 0, 1)) ?></div>
        <h1>เข้าสู่ระบบสำเร็จในนาม</h1>
        <div class="username"><?= htmlspecialchars($_SESSION["username"]) ?></div>
        <a class="logout" href="login.php">ออกจากระบบ</a>
    </div>

</body>
</html>