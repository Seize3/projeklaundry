<?php
include 'layout/header.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi & Layanan Laundry</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        /* CSS GLOBAL & RESET */
        body {
            margin: 0;
            padding: 0;
            background-color: #f4f7f6;
            font-family: Arial, sans-serif;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            box-sizing: border-box;
        }

        /* 1. BANNER FULLSIZE */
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

        /* 2. LAYANAN LAUNDRY GRID */
        .header-laundry {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 15px;
            margin-top: 40px;
            margin-bottom: 25px;
        }

        .header-laundry h2 {
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
            font-weight: 600;
        }

        .services-grid {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .service-card {
            flex: 1;
            min-width: 200px;
            position: relative;
            height: 300px;
            overflow: hidden;
            background-color: #222;
            border-radius: 6px;
        }

        .service-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.7;
            transition: transform 0.3s ease;
        }

        .service-card:hover img {
            transform: scale(1.05);
        }

        .service-text {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            color: #ffffff;
            font-size: 16px;
            font-weight: bold;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.8);
            margin: 0;
            pointer-events: none;
        }

        /* 3. FORM RESERVASI (.jojo) */
        .jojo {
            max-width: 1200px;
            margin: 50px auto 30px auto;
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
            width: 100%;
            transition: background 0.2s ease;
        }

        .btn-pickup:hover {
            background-color: #007c8a;
        }
    </style>
</head>
<body>

    <div class="banner-fullsize">
        <img src="banner.gif" alt="Animasi Mesin Cuci">
    </div>

    <div class="container">
        
        <div class="header-laundry">
            <h2>Menyediakan Layanan Laundry</h2>
        </div>

        <div class="services-grid">
            <div class="service-card">
                <img src="https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?w=500" alt="Daily Kiloan">
                <p class="service-text">Daily Kiloan</p>
            </div>

            <div class="service-card">
                <img src="https://plus.unsplash.com/premium_photo-1667238557714-f92e4a2b2d1c?w=500&auto=format&fit=crop&q=60" alt="Cuci Setrika">
                <p class="service-text">Cuci Setrika</p>
            </div>

            <div class="service-card">
                <img src="https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=500" alt="Laundry Bed Cover">
                <p class="service-text">Laundry Bed Cover</p>
            </div>

            <div class="service-card">
                <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?w=500" alt="Laundry Sepatu">
                <p class="service-text">Laundry Sepatu & Tas</p>
            </div>

            <div class="service-card">
                <img src="https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=500" alt="Cuci Satuan">
                <p class="service-text">Cuci Satuan & Jas</p>
            </div>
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

                <button type="submit" name="submit" class="btn-pickup" href="pickup.php">
                    Pickup Now 
                </button>
            </form>

            <?php
            if (isset($_POST['submit'])) {
                $nama = htmlspecialchars($_POST['nama']);
                $layanan = $_POST['layanan'];
                echo "<p style='margin-top:20px; color: green; font-weight: bold;'>Pesanan untuk <strong>$nama</strong> ($layanan) telah diterima!</p>";
            }
            ?>
        </div>

        <div class="mt-16 mb-12 flex flex-col items-center justify-center">
            
            <div class="text-center mb-12">
                <h1 class="text-2xl sm:text-4xl font-extrabold text-cyan-500 tracking-tight">
                    Kenapa Harus Memilih FreshWash Laundry?
                </h1>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full">
                
                <div class="bg-white rounded-2xl shadow-xl shadow-cyan-100/50 p-8 flex flex-col items-center text-center transition-all duration-300 hover:-translate-y-2">
                    <div class="w-16 h-16 bg-cyan-50 rounded-full flex items-center justify-center mb-6 text-cyan-500">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-cyan-700 mb-4">Merk Terpercaya</h2>
                    <p class="text-gray-500 text-sm leading-relaxed text-justify">
                        Sudah dipercaya oleh ribuan pelanggan di kota Bandung dan Jakarta, kami bangga menjadi pilihan utama dalam layanan laundry berkualitas. Reputasi kami dibangun atas dasar kepuasan pelanggan yang tinggi, hasil cucian yang bersih dan wangi, serta layanan yang ramah dan profesional. Kepercayaan yang Anda berikan adalah komitmen kami untuk terus memberikan yang terbaik.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-xl shadow-cyan-100/50 p-8 flex flex-col items-center text-center transition-all duration-300 hover:-translate-y-2">
                    <div class="w-16 h-16 bg-amber-50 rounded-full flex items-center justify-center mb-6 text-amber-500">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-cyan-700 mb-4">Tim Profesional</h2>
                    <p class="text-gray-500 text-sm leading-relaxed text-justify">
                        Layanan terbaik hanya dapat diberikan oleh tim yang berdedikasi. Tim kami terdiri dari tenaga profesional yang terlatih dan berpengalaman dalam menangani berbagai jenis pakaian dan kain. Dengan pengetahuan yang mendalam dan sikap yang ramah, kami memastikan setiap cucian ditangani dengan hati-hati dan penuh perhatian, memberikan hasil yang maksimal untuk kepuasan Anda.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-xl shadow-cyan-100/50 p-8 flex flex-col items-center text-center transition-all duration-300 hover:-translate-y-2">
                    <div class="w-16 h-16 bg-orange-50 rounded-full flex items-center justify-center mb-6 text-orange-500">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM18.75 18.75a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25A2.25 2.25 0 0113.5 8.25V6z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-cyan-700 mb-4">Layanan Express 3 Jam Selesai</h2>
                    <p class="text-gray-500 text-sm leading-relaxed text-justify">
                        Bagi Anda yang membutuhkan layanan cepat dan efisien, kami hadir dengan layanan express yang menjamin cucian Anda selesai dalam waktu 3 jam. Tanpa mengurangi kualitas hasil cucian, layanan ini sangat cocok untuk Anda yang memiliki mobilitas tinggi dan menginginkan solusi laundry yang cepat dan tepat.
                    </p>
                </div>

            </div>
        </div>

    </div> </body>
</html>

<?php 
include 'layout/footer.php';
?>