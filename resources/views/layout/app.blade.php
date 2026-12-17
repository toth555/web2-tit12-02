
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>@yield('title')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Tahoma', sans-serif;
            background: linear-gradient(135deg, #fff0f6, #f5edff);
            min-height: 100vh;
            color: #8e6880;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #f7a9c4, #d9b8f5);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(220, 150, 180, 0.2);
        }

        .navbar h2 {
            color: white;
            font-size: 24px;
        }

        .navbar-menu {
            display: flex;
            gap: 15px;
        }

        .navbar-menu a {
            text-decoration: none;
            color: #a65f83;
            background: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            transition: 0.3s;
        }

        .navbar-menu a:hover {
            background: #ffe4ed;
            transform: translateY(-3px);
        }

        /* Content */
        .main-content {
            padding: 20px;
            min-height: 80vh;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 20px;
            color: #c18ca9;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
                padding: 20px;
            }

            .navbar-menu {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <h2>🎀 My Cute Shop</h2>

        <div class="navbar-menu">
            <a href="{{ route('products.index') }}">🏠 หน้าแรก</a>
            <a href="{{ route('products.create') }}">🌷 เพิ่มสินค้า</a>
        </div>
    </nav>

    <main class="main-content">
        @yield('content')
    </main>

    <footer class="footer">
        ♡ Thank you for visiting My Cute Shop ♡
        <br>
        Made with 💗
    </footer>

</body>
</html>
