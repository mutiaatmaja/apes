<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aspirasi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #ffffff, #e6f4ea);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 18px;
            padding: 40px 50px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            animation: fadeUp 1s ease;
        }

        h1 {
            color: #2f6f4e;
            margin-bottom: 15px;
            font-size: 28px;
        }

        p {
            color: #555;
            margin-bottom: 30px;
            font-size: 16px;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        a {
            text-decoration: none;
            padding: 12px 22px;
            border-radius: 30px;
            font-size: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .btn-primary {
            background: #4caf7d;
            color: #fff;
        }

        .btn-primary:hover {
            background: #3d8b66;
            transform: translateY(-3px);
        }

        .btn-secondary {
            background: #eaf6f0;
            color: #2f6f4e;
            border: 1px solid #b6e0c7;
        }

        .btn-secondary:hover {
            background: #d7f0e3;
            transform: translateY(-3px);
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
    </style>
</head>
<body>

    <div class="container">
        <h1>Welcome to Aspirasi</h1>
        <p>Platform penyampaian aspirasi yang aman, mudah, dan transparan.</p>

        <div class="btn-group">
            @auth
                <a href="/home" class="btn-primary">Go to Dashboard</a>
            @else
                <a href="/login" class="btn-primary">Login</a>
                <a href="/aspirasi" class="btn-secondary">Lihat Aspirasi</a>
            @endauth
        </div>
    </div>

</body>
</html>
