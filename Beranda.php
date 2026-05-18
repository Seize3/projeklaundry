<?php
include 'layout/header.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Laundry</title>
    <style>
        /* CSS INTERNAL UNTUK MEMASTIKAN LAYOUT FULLSIZE & RAPI */
        body {
            margin: 0;
            padding: 0;
            background-color: #f4f7f6;
            font-family: Arial, sans-serif;
        }

        /* Banner otomatis full screen secara horizontal */
        .banner-fullsize {
    width: 100vw;
    position: relative;
    left: 50%;
    right: 50%;
    margin-left: -50vw;
    margin-right: -50vw;
    overflow: hidden;
}

.banner-fullsize img {
    width: 100%;
    height: auto;
    display: block;
}

        /* Kotak putih pembungkus form (Ganti .jojo jika di css external namanya .jojo) */
        .jojo {
            max-width: 1100px; /* Lebar maksimal form */
            margin: 30px auto; /* Membuat kotak ke tengah */
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            box-sizing: border-box;
        }

        .jojo h2 {
            color: #0097a7;
            border-bottom: 2px solid #0097a7;
            display: inline-block;
            padding-bottom: 5px;
            margin-top: 0;
            margin-bottom: 20px;
        }

        /* Grid untuk merapikan input agar sejajar seperti di gambar */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .form-grid input, .form-grid select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .btn-pickup {
            background-color: #0097a7;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            width: 100%; /* Buat tombol full lebar form, atau hapus baris ini jika ingin tombol kecil */
        }

        .btn-pickup:hover {
            background-color: #007c8a;
        }
    </style>
</head>
<body>

    <div class="banner-fullsize">
        <img src="laundryy.gif" alt="Animasi Mesin Cuci">
    </div>

    <div class="jojo">
        <h2>Reservasi Laundry</h2>
        
        <form action="" method="POST">
            <div class="form-grid">
                <input type="text" name="nama" placeholder="Nama" required>
                <input type="text" name="alamat" placeholder="Alamat" required>
                <input type="text" name="whatsapp" placeholder="NO. Whatsapp" required>
                
                <select name="layanan">
                    <option value="Daily Kiloan">Daily Kiloan</option>
                    <option value="Express">Express</option>
                    <option value="Satuan">Satuan</option>
                </select>
                
                <input type="text" name="tgl_jemput" placeholder="Tanggal Penjemputan" onfocus="(this.type='date')">
                <input type="text" name="jam_jemput" placeholder="Jam Penjemputan" onfocus="(this.type='time')">
            </div>

            <button type="submit" name="submit" class="btn-pickup">
                Pickup Now 
            </button>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $nama = htmlspecialchars($_POST['nama']);
            $layanan = $_POST['layanan'];
            
            // Di sini Anda bisa menambahkan kode untuk simpan ke database
            echo "<p style='margin-top:20px; color: green;'>Pesanan untuk <strong>$nama</strong> ($layanan) telah diterima!</p>";
        }
        ?>
    </div>

</body>
</html>

<?php 
include 'layout/footer.php';
?>