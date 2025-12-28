<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova OS | ลงชื่อเข้าใช้งาน</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap-grid.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        /* CSS เฉพาะหน้า Login จัดให้อยู่ตรงกลางจอ */
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            overflow: hidden;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            background: rgba(30, 34, 40, 0.75);
            /* เข้มกว่าปกตินิดหน่อยเพื่อให้อ่านง่าย */
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            text-align: center;
        }

        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .input-label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: white;
            font-family: var(--font-main);
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
            /* สำคัญเพื่อไม่ให้ input เกินขอบ */
        }

        .form-control:focus {
            border-color: var(--primary);
            background: rgba(0, 0, 0, 0.5);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary), #2563eb);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: transform 0.2s;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .logo-glow {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), #60a5fa);
            border-radius: 50%;
            margin: 0 auto 20px;
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
        }
    </style>
</head>

<body>

    <div class="login-card">
        <div class="logo-glow"></div>
        <h2 style="margin: 0 0 8px 0; font-weight: 500;">Nova OS</h2>
        <p style="color: var(--text-muted); margin-bottom: 30px; font-size: 0.95rem;">ระบบจัดการธุรกิจ Nova Krabi</p>

        <form action="dashboard" method="GET">
            <div class="input-group">
                <label class="input-label">อีเมล / ชื่อผู้ใช้</label>
                <input type="text" class="form-control" placeholder="admin@novakrabi.com" value="admin@novakrabi.com">
            </div>

            <div class="input-group">
                <label class="input-label">รหัสผ่าน</label>
                <input type="password" class="form-control" value="12345678">
            </div>

            <button type="submit" class="btn-login">เข้าสู่ระบบ</button>
        </form>

        <p style="margin-top: 24px; font-size: 0.85rem;">
            <a href="#" style="color: var(--text-muted); text-decoration: none;">ลืมรหัสผ่าน?</a>
        </p>
    </div>

</body>

</html>