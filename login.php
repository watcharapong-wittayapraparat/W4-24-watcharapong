<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>เข้าสู่ระบบ</title>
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
        --accent-hover: #362da3;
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
    }

    .mark {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: var(--accent);
        margin-bottom: 24px;
    }

    h1 {
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .subtitle {
        font-size: 14px;
        color: var(--muted);
        margin-bottom: 32px;
    }

    .field {
        margin-bottom: 18px;
    }

    .field label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: var(--ink);
        margin-bottom: 7px;
    }

    .field input {
        width: 100%;
        border: 1px solid var(--border);
        border-radius: 9px;
        padding: 11px 13px;
        font-size: 14px;
        font-family: inherit;
        color: var(--ink);
        background: #fff;
        transition: border-color 0.15s, box-shadow 0.15s;
    }

    .field input::placeholder { color: #a3a7b0; }

    .field input:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.12);
    }

    .submit {
        width: 100%;
        margin-top: 8px;
        padding: 12px;
        border: none;
        border-radius: 9px;
        background: var(--accent);
        color: #fff;
        font-family: inherit;
        font-size: 14.5px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s;
    }

    .submit:hover { background: var(--accent-hover); }

    .footer-note {
        margin-top: 24px;
        text-align: center;
        font-size: 13px;
        color: var(--muted);
    }
</style>
</head>
<body>

    <div class="card">
        <div class="mark"></div>
        <h1>เข้าสู่ระบบ</h1>
        <p class="subtitle">กรอกข้อมูลบัญชีของคุณเพื่อดำเนินการต่อ</p>

        <form action="check_login.php" method="post">
            <div class="field">
                <label for="username">ชื่อผู้ใช้</label>
                <input type="text" id="username" name="username" placeholder="กรอกชื่อผู้ใช้" required>
            </div>

            <div class="field">
                <label for="password">รหัสผ่าน</label>
                <input type="password" id="password" name="password" placeholder="กรอกรหัสผ่าน" required>
            </div>

            <button class="submit" type="submit">เข้าสู่ระบบ</button>
        </form>

        <p class="footer-note">ยังไม่มีบัญชี? ติดต่อผู้ดูแลระบบ</p>
    </div>

</body>
</html>