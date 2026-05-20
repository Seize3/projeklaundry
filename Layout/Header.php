<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Apps</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* RESET & BASE STYLES */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f4f7f6;
            color: #333;
        }

        /* HEADER & NAVIGATION */
        .site-header {
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 999;
            width: 100%;
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
        }

        .logo a {
            font-size: 24px;
            font-weight: bold;
            color: #0097a7; /* Warna Teal sesuai tombol & judul form */
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .main-nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
        }

        .main-nav a {
            text-decoration: none;
            color: #555;
            font-weight: 500;
            transition: color 0.3s ease;
            font-size: 16px;
        }

        .main-nav a:hover, .main-nav a.active {
            color: #0097a7;
        }

        .btn-header-cta {
            background-color: #0097a7;
            color: white !important;
            padding: 8px 18px;
            border-radius: 4px;
            transition: background 0.3s ease !important;
        }

        .btn-header-cta:hover {
            background-color: #007c8a;
        }

        /* Responsif untuk HP */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            .main-nav ul {
                gap: 15px;
            }
        }
    </style>
</head>
<body>

<header class="site-header">
    <div class="header-container">
        <div class="logo">
            <a href="index.php">
                <i class="fas fa-water"></i> FreshWash
            </a>
        </div>
        <nav class="main-nav">
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <li><a href="Lokasi.php">Lokasi</a></li>
                <li><a href="Tentang.php">Tentang Kami</a></li>
                <li><a href="PantauLaundry.php">Pantau Laundry</a></li>
            </ul>
        </nav>
    </div>
</header>