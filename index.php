<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Cashier System - Emerald Edition</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-dark: #0f2027;
            --emerald: #2ecc71;
            --deep-sea: #203a43;
            --glass-bg: rgba(255, 255, 255, 0.95);
            --accent-green: #40916c;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Montserrat', sans-serif;
            /* Background mewah dengan gradasi mesh */
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #2d3436;
            }

        /* Container Utama dengan efek Glassmorphism Ringan */
        .card {
            background: var(--glass-bg);
            width: 100%;
            max-width: 480px;
            padding: 50px 40px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            position: relative;
            overflow: hidden;
        }
        /* Garis aksen tipis di atas */
        .card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #52b788, #1b4332);
        }
        h2 { 
            text-align: center; 
            margin-bottom: 35px; 
            font-weight: 700;
            font-size: 26px;
            color: var(--primary-dark);
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .input-group {
            margin-bottom: 25px;
        }

        label { 
            font-size: 12px; 
            text-transform: uppercase;
            margin-bottom: 10px; 
            display: block; 
            font-weight: 700;
            color: #636e72;
            letter-spacing: 1px;
        }
        /* Input & Select Styling */
        input, select {
            width: 100%; 
            padding: 14px 18px; 
            background: #f1f2f6; 
            border: 2px solid transparent;
            border-radius: 12px; 
            font-size: 15px;
            color: #2f3542;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            outline: none;
        }
        input:focus, select:focus {
            background: #ffffff;
            border-color: var(--accent-green);
            box-shadow: 0 8px 20px rgba(64, 145, 108, 0.15);
            transform: scale(1.02);
        }
        /* Tombol Emerald yang Berkilau */
        button {
            width: 100%; 
            background: linear-gradient(45deg, #2d6a4f, #40916c);
            color: white;
            padding: 16px; 
            border: none;
            border-radius: 12px;
            font-size: 14px; 
            font-weight: 700; 
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 2px;
            text-transform: uppercase;
            box-shadow: 0 10px 20px rgba(45, 106, 79, 0.3);
            margin-top: 15px;
        }
        button:hover { 
            background: linear-gradient(45deg, #1b4332, #2d6a4f);
            box-shadow: 0 15px 25px rgba(27, 67, 50, 0.4);
            transform: translateY(-3px);
        }

        button:active {
            transform: translateY(-1px);
        }
        /* Struk Digital Aesthetic */
        .hasil-container {
            display: none;
            margin-top: 35px; 
            padding: 25px; 
            background: #f8faf9;
            border-radius: 15px; 
            border: 1px solid #d1d8e0;
            position: relative;
            animation: slideUp 0.6s ease forwards;
        }

        /* Efek guntingan struk di bagian bawah */
        .hasil-container::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 10px;
            background-image: radial-gradient(circle, #f8faf9 5px, transparent 6px);
            background-size: 15px 15px;
        }
        .hasil-container.tampil {
            display: block;
        }

        .hasil-container hr { 
            border: 0; 
            border-top: 2px dashed #ced4da; 
            margin: 20px 0; 
        }

        .hasil-container b {
            color: #1b4332;
            font-weight: 700;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Responsif untuk HP */
        @media (max-width: 480px) {
            .card {
                margin: 20px;
                padding: 35px 25px;
            }
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>Checkout</h2>
        
        <form id="formPembayaran">
            <div class="input-group">
                <label>Nominal Transaksi</label>
                <input type="number" id="jumlah" name="jumlah" required min="1" placeholder="Masukkan angka (ex: 50000)">
            </div>
            <div class="input-group">
                <label>Metode Pembayaran</label>
                <select id="metode" name="metode" required>
                    <option value="" disabled selected>-- Pilih Metode --</option>
                    <option value="transfer">Bank Transfer</option>
                    <option value="ewallet">Digital Wallet</option>
                    <option value="qris">QRIS Scan</option>
                    <option value="cod">Cash on Delivery</option>
                    <option value="va">Virtual Account</option>
                </select>
            </div>

            <button type="submit" id="btnProses">Konfirmasi Pembayaran</button>
        </form>

        <div id="tempatHasil" class="hasil-container"></div>
    </div>
    <script>
        document.getElementById('formPembayaran').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const jumlah = document.getElementById('jumlah').value;
            const metode = document.getElementById('metode').value;
            const tempatHasil = document.getElementById('tempatHasil');
            const btnProses = document.getElementById('btnProses');

            btnProses.style.opacity = "0.7";
            btnProses.textContent = "Sedang Memproses...";

            const formData = new FormData();
            formData.append('jumlah', jumlah);
            formData.append('metode', metode);

            fetch('proses.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                tempatHasil.innerHTML = data;
                
                // Reset animasi
                tempatHasil.classList.remove('tampil');
                void tempatHasil.offsetWidth; 
                tempatHasil.classList.add('tampil');
                
                btnProses.style.opacity = "1";
                btnProses.textContent = "Konfirmasi Pembayaran";
            })
            .catch(error => {
                tempatHasil.innerHTML = "<b>Error:</b> Koneksi gagal.";
                tempatHasil.classList.add('tampil');
                btnProses.textContent = "Konfirmasi Pembayaran";
            });
        });
    </script>
</body>
</html>