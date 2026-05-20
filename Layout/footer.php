<style>
        /* FOOTER STYLES */
        .site-footer {
            background-color: #2c3136; /* Abu-abu gelap disesuaikan dengan warna bubble chat spanduk */
            color: #ffffff;
            padding: 40px 0 20px 0;
            margin-top: 60px;
            font-size: 14px;
            width: 100%;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 30px;
            padding: 0 20px;
        }

        .footer-column {
            flex: 1;
            min-width: 250px;
        }

        .footer-column h3 {
            color: #0097a7; /* Teal accent */
            font-size: 18px;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 8px;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 40px;
            height: 2px;
            background-color: #0097a7;
        }

        .footer-column p {
            line-height: 1.8;
            color: #b0b5b9;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: #b0b5b9;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #0097a7;
            padding-left: 5px;
            transition: all 0.3s ease;
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 40px auto 0 auto;
            padding: 20px 20px 0 20px;
            border-top: 1px solid #41464b;
            text-align: center;
            color: #888d93;
        }

        /* Responsif HP */
        @media (max-width: 768px) {
            .footer-container {
                flex-direction: column;
            }
        }
    </style>

    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-column">
                <h3>FreshWash Laundry</h3>
                <p>Kami berkomitmen memberikan pelayanan cuci pakaian terbaik, bersih, wangi, dan cepat untuk menyegarkan hari-hari Anda.</p>
            </div>

            <div class="footer-column">
                <h3>Navigasi</h3>
                <ul class="footer-links">
                    <li><a href="#">Cara Pemesanan</a></li>
                    <li><a href="#">Syarat & Ketentuan</a></li>
                    <li><a href="#">Kebijakan Privasi</a></li>
                    <li><a href="#">Hubungi Kami</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3>Hubungi Kami</h3>
                <p><i class="fas fa-map-marker-alt" style="color: #0097a7; margin-right: 8px;"></i> Jl. Utama Laundry No. 12, Bandung</p>
                <p style="margin-top: 10px;"><i class="fas fa-phone" style="color: #0097a7; margin-right: 8px;"></i> +62 858-1117-4557</p>
                <p style="margin-top: 10px;"><i class="fab fa-whatsapp" style="color: #0097a7; margin-right: 8px;"></i> +62 858-1117-4557 (Chat Only)</p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 FreshWash Laundry. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>