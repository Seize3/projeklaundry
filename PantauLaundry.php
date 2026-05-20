<?php
include 'layout/header.php';
?>

</div> 
</div> 

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pantau Cucian Laundry</title>
    <style>
        /* CSS body dihapus agar tidak menimpa dan merusak layout template utama */
        
        .pantau-wrapper-box {
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .pantau-container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        h2 {
            text-align: center;
            margin-top: 0;
            color: #008080; /* Warna Teal khas laundry */
        }

        p.subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
            font-size: 14px;
        }

        /* Form Pencarian */
        .form-pantau {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        .form-pantau input[type="text"] {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.3s;
        }

        .form-pantau input[type="text"]:focus {
            border-color: #008080;
        }

        .form-pantau button {
            padding: 12px 25px;
            background-color: #008080;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        .form-pantau button:hover {
            background-color: #005959;
        }

        /* Pesan Error */
        .error-box {
            background-color: #ffebe9;
            color: #ce3c2e;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 5px solid #ce3c2e;
        }

        /* Hasil Pencarian / Detail Cucian */
        .hasil-box {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            background-color: #fafafa;
        }

        .hasil-box h3 {
            margin-top: 0;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            color: #444;
            display: flex;
            justify-content: space-between;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 15px;
        }

        .detail-row span:first-child {
            color: #777;
        }

        .detail-row span:last-child {
            font-weight: 600;
        }

        /* Badge Status */
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            color: white;
            font-weight: bold;
        }

        .status-antrean { background-color: #f39c12; }
        .status-dicuci { background-color: #3498db; }
        .status-setrika { background-color: #9b59b6; }
        .status-selesai { background-color: #2ecc71; }
    </style>
</head>
<body>

<div class="pantau-wrapper-box">
    <div class="pantau-container">
        <h2>Pantau Status Cucian</h2>
        <p class="subtitle">Masukkan kode nota transaksi Anda untuk melihat progres laundry.</p>

        <form action="" method="POST" class="form-pantau">
            <input type="text" name="kode_nota" placeholder="Contoh: TRX-001" value="<?php echo htmlspecialchars($kode_dicari); ?>">
            <button type="submit" name="cari_kode">Cari</button>
        </form>

        
    </div>
</div>

</body>
</html>

<div class="main-wrapper">
    <div class="container">

<?php 
include 'layout/footer.php';
?>

    </div>