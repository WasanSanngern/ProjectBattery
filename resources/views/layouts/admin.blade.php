<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    {{-- เพิ่มลิงก์ CSS ของคุณได้ที่นี่ --}}
    <style>
        body {
            display: flex;
            margin: 0;
            font-family: sans-serif;
        }

        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
        }

        .sidebar h2 {
            text-align: center;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            border-radius: 4px;
        }

        .sidebar ul li a:hover {
            background-color: #34495e;
        }

        .main-content {
            flex-grow: 1;
            padding: 20px;
            margin-left: 270px; /* เพิ่ม margin-left ให้เท่ากับความกว้างของ sidebar + padding */
        }
    </style>
</head>

<body>

    <div class="sidebar">
        {{-- ส่วนของแถบเมนูด้านซ้าย (Sidebar) --}}
        @include('layouts.navigation')
    </div>

    {{-- ส่วนของเนื้อหาหลักที่จะเปลี่ยนไปในแต่ละหน้า --}}
    <main class="main-content">
        @yield('content')
    </main>
    @stack('scripts')
</body>

</html>
