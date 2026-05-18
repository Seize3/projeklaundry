<?php
include 'layout/header.php';
?>

</div> 
</div> 

<!DOCTYPE html>
<html lang="id">
`<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Fresh Elegant Design</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        
        body {
            background-color: #f8fafc; 
            color: #334155; 
        }

        .about-section {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            padding: 80px 20px; 
        }

        .about-container {
            max-width: 1140px;
            width: 100%;
            background: #ffffff; 
            padding: 50px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04); 
            display: flex;
            gap: 60px;
            align-items: center;
        }

        .about-image-wrapper {
            position: relative;
            flex: 1;
            min-width: 320px;
        }

        .about-img {
            width: 100%;
            height: auto;
            border-radius: 12px;
            display: block;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }

        .experience-badge {
            position: absolute;
            bottom: -25px;
            right: -15px;
            background-color: #00838f; 
            color: #ffffff;
            width: 130px;
            height: 130px;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 131, 143, 0.3);
            border: 6px solid #ffffff; 
        }

        .badge-number {
            font-size: 30px;
            font-weight: 800;
            line-height: 1;
        }

        .badge-text {
            font-size: 11px;
            font-weight: 500;
            opacity: 0.9;
            margin-top: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .about-content {
            flex: 1.3;
        }

        .sub-title-kr {
            color: #00838f;
            font-size: 13px;
            font-weight: 700;
            display: block;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .main-title {
            color: #1e293b; 
            font-size: 36px;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 24px;
        }

        .desc-text {
            font-size: 15px;
            line-height: 1.7;
            color: #475569; 
            margin-bottom: 18px;
        }

        .text-italic {
            font-style: italic;
            border-left: 3px solid #e2e8f0;
            padding-left: 15px;
            color: #334155;
        }

        .callout-box {
            background-color: #f0fdfa; 
            border-left: 4px solid #00838f; 
            border-radius: 0 8px 8px 0;
            padding: 18px 24px;
            margin-top: 30px;
        }

        .callout-text h4 {
            color: #00838f;
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 4px 0;
        }

        .callout-text p {
            color: #64748b;
            font-size: 13.5px;
            margin: 0;
            line-height: 1.5;
        }

        @media (max-width: 992px) {
            .about-container {
                padding: 30px;
                gap: 40px;
            }
            .main-title {
                font-size: 30px;
            }
        }

        @media (max-width: 768px) {
            .about-section {
                padding: 40px 15px;
            }

            .about-container {
                flex-direction: column;
                gap: 45px;
            }
            
            .about-image-wrapper {
                width: 90%;
                margin: 0 auto;
            }
            
            .experience-badge {
                bottom: -20px;
                right: -10px;
                width: 110px;
                height: 110px;
            }
            
            .badge-number {
                font-size: 24px;
            }

            .main-title {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>

    <section class="about-section">
        <div class="about-container">
            
            <div class="about-image-wrapper">
                <img src="outlet.jpg" alt="Fresh Wash Outlet" class="about-img">
                
                <div class="experience-badge">
                    <span class="badge-number">3</span>
                    <span class="badge-text">Tahun<br>Pengalaman</span>
                </div>
            </div>

            <div class="about-content">
                <span class="sub-title-kr">회사 소개</span>
                <h2 class="main-title">Laundry Bersih, Wangi, Higienis, dan Tepat Waktu</h2>
                
                <p class="desc-text text-italic">
                    <strong>Fresh Wash</strong> adalah layanan laundry kiloan dan satuan. Kami adalah tim profesional yang selalu mengutamakan kualitas cucian & pelayanan dengan prinsip bersih, rapi, wangi, higienis & tepat waktu.
                </p>
                
                <p class="desc-text">
                    <strong>Fresh Wash</strong> menerima laundry kiloan untuk perusahaan, misal kantor, rumah sakit, asrama, pesantren, sekolah, perusahaan konveksi atau perusahaan-perusahaan semisal. silakan hubungi kami untuk penawaran harga khusus dengan kontrak minimal 3 bulan.
                </p>
                
                <div class="callout-box">
                    <div class="callout-text">
                        <h4>Stop Mencuci Sendiri</h4>
                        <p>Maksimalkan waktu berharga Anda, biarkan Tim Profesional kami yang mencuci untuk Anda!</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

</body>
</html>

<div class="main-wrapper">
    <div class="container">

<?php 
include 'layout/footer.php';
?>

    </div>