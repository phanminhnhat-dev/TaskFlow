<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới thiệu sinh viên</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #db2777 100%);
            padding: 20px;
        }

        .card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
            max-width: 480px;
            width: 100%;
            overflow: hidden;
            animation: fadeUp 0.6s ease;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-header {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            padding: 40px 30px 70px;
            text-align: center;
            color: #fff;
            position: relative;
        }

        .card-header h1 {
            font-size: 22px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .card-header p {
            margin-top: 6px;
            font-size: 14px;
            opacity: 0.85;
        }

        .avatar {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            background: #fff;
            border: 5px solid #fff;
            position: absolute;
            bottom: -55px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            font-weight: 700;
            color: #7c3aed;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .card-body {
            padding: 75px 35px 40px;
            text-align: center;
        }

        .name {
            font-size: 26px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .role {
            font-size: 14px;
            color: #7c3aed;
            font-weight: 600;
            background: #f3e8ff;
            display: inline-block;
            padding: 4px 14px;
            border-radius: 20px;
            margin-bottom: 25px;
        }

        .info-list {
            text-align: left;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #f9fafb;
            padding: 12px 16px;
            border-radius: 12px;
            transition: background 0.2s;
        }

        .info-item:hover {
            background: #f3e8ff;
        }

        .info-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #4f46e5, #db2777);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .info-text {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-size: 11px;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: 15px;
            color: #1f2937;
            font-weight: 600;
        }

        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #9ca3af;
        }

        .footer span {
            color: #7c3aed;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="card-header">
            <h1>HỒ SƠ SINH VIÊN</h1>
            <p>Thông tin cá nhân</p>
            <div class="avatar">PH</div>
        </div>

        <div class="card-body">
            <div class="name">Phan Minh Nhật</div>
            <div class="role">Sinh viên Công nghệ thông tin</div>

            <div class="info-list">
                <div class="info-item">
                    <div class="info-icon">🆔</div>
                    <div class="info-text">
                        <span class="info-label">MSSV</span>
                        <span class="info-value">0306241469</span>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">🏫</div>
                    <div class="info-text">
                        <span class="info-label">Khoa</span>
                        <span class="info-value">Công nghệ thông tin</span>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">🎓</div>
                    <div class="info-text">
                        <span class="info-label">Lớp</span>
                        <span class="info-value">CD CNTT 24 WEBD</span>
                    </div>
                </div>
            </div>

            <div class="footer">
                Powered by <span>Laravel</span> &middot; Demo welcome.blade.php
            </div>
        </div>
    </div>

</body>
</html>
