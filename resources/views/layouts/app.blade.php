<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Streetfood')</title>

    <style>
        body {
            margin: 0;
            font-family: Inter, Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
        }

        /* ===== CONTAINER ===== */
        .page-container {
            max-width: 1100px;
            margin: 40px auto;
            background: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
        }

        /* ===== HEADER ===== */
        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            margin: 0;
            font-size: 26px;
        }

        .breadcrumb {
            font-size: 14px;
            color: #888;
            margin-bottom: 8px;
        }

        /* ===== GRID FORM ===== */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .form-full {
            grid-column: span 2;
        }

        /* ===== INPUT ===== */
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        .form-group textarea {
            min-height: 140px;
            resize: vertical;
        }

        /* ===== UPLOAD BOX ===== */
        .upload-box {
            border: 2px dashed #ccc;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }

        /* ===== BUTTON ===== */
        .form-actions {
            margin-top: 30px;
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 12px 18px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #038f1bff;
            color: white;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: black;
            text-decoration: none;
        }


        /* ===== NAVBAR ===== */
        .navbar {
            display: flex;
            align-items: center;
            gap: 20px;
            background: #0ab2b2ff;
            padding: 15px 30px;
            color: white;
        }

        .logo {
            font-weight: bold;
            font-size: 18px;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropbtn {
            background: none;
            border: none;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            top: 40px;
            left: 0;
            background: #fff7d6;
            min-width: 200px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            padding: 10px 0;
            z-index: 99;
        }

        .dropdown-content a {
            display: block;
            padding: 10px 20px;
            color: #e91e63;
            text-decoration: none;
        }

        .dropdown-content a:hover {
            background: #ffe082;
            display: block;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .dashboard-btn {
            margin-left: auto;
            background: #1976d2;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
        }

        /* ===== CONTENT ===== */
        .container {
            padding: 40px;
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    @include('components.navbar')

    {{-- ISI HALAMAN --}}
    <div class="container">
        @yield('content')
    </div>

</body>
</html>
