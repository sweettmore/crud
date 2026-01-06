<?php
include "koneksi.php";
session_start(); // Tambahkan session start untuk mengecek user jika perlu

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($kon, $_POST["nama"]);
    $sekolah = mysqli_real_escape_string($kon, $_POST["sekolah"]);
    $jurusan = mysqli_real_escape_string($kon, $_POST["jurusan"]);
    $no_hp = mysqli_real_escape_string($kon, $_POST["no_hp"]);
    $alamat = mysqli_real_escape_string($kon, $_POST["alamat"]);

    $sql = "INSERT INTO peserta (nama, sekolah, jurusan, no_hp, alamat) VALUES ('$nama', '$sekolah', '$jurusan', '$no_hp', '$alamat')";
    $simpan = mysqli_query($kon, $sql);

    if ($simpan) {
        header("Location:index.php");
        exit();
    } else {
        $error = "Gagal menyimpan data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peserta - Sakura Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background-color: #fff0f6;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* --- Animasi Sakura --- */
        .sakura-container {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none; z-index: 1;
        }
        .petal {
            position: absolute;
            background-color: #ffc0cb;
            border-radius: 150% 0 150% 0;
            opacity: 0.7;
            animation: fall linear infinite;
        }
        @keyframes fall {
            0% { transform: translateY(-10vh) translateX(0) rotate(0deg); }
            100% { transform: translateY(110vh) translateX(100px) rotate(360deg); }
        }

        /* --- Header --- */
        .header-bg {
            background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%);
            height: 180px;
            width: 100%;
            border-radius: 0 0 50px 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow: 0 4px 15px rgba(255, 117, 140, 0.3);
        }

        /* --- Form Card --- */
        .form-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 2px solid #ffdeeb;
            border-radius: 30px;
            box-shadow: 0 15px 35px rgba(255, 126, 179, 0.15);
            padding: 40px;
            margin-top: -60px;
            margin-bottom: 50px;
            position: relative;
            z-index: 10;
        }

        .text-pink { color: #d63384 !important; }

        .form-label {
            font-weight: 700;
            color: #d63384;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 15px;
            border: 2px solid #ffdeeb;
            padding: 12px 20px;
            background: #fffafa;
            transition: 0.3s;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(255, 117, 140, 0.2);
            border-color: #ff758c;
        }

        /* --- Buttons --- */
        .btn-simpan {
            background: linear-gradient(to right, #ff4e50, #f9d423);
            border: none;
            color: white;
            font-weight: 700;
            border-radius: 50px;
            padding: 12px 30px;
            transition: 0.3s;
        }

        .btn-simpan:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255, 78, 80, 0.4);
            color: white;
        }

        .btn-kembali {
            background-color: #ffe3ec;
            color: #d63384;
            border: none;
            font-weight: 700;
            border-radius: 50px;
            padding: 12px 30px;
            transition: 0.3s;
        }

        .btn-kembali:hover {
            background-color: #ffc2d8;
            color: #d63384;
        }
    </style>
</head>
<body>

    <div id="sakura" class="sakura-container"></div>

    <div class="header-bg">
        <h2 class="fw-bold" data-aos="fade-down"><i class="fas fa-plus-circle me-2"></i> TAMBAH PESERTA BARU</h2>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-card" data-aos="zoom-in">
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger rounded-pill py-2 text-center border-0 mb-4"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form action="" method="post">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label small text-uppercase">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-pink" style="border-radius: 15px 0 0 15px; border-color: #ffdeeb;">
                                        <i class="fas fa-user"></i>
                                    </span>
                                    <input type="text" name="nama" class="form-control border-start-0" placeholder="Masukkan nama..." required style="border-radius: 0 15px 15px 0;">
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label small text-uppercase">No Handphone</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-pink" style="border-radius: 15px 0 0 15px; border-color: #ffdeeb;">
                                        <i class="fas fa-phone-alt"></i>
                                    </span>
                                    <input type="text" name="no_hp" class="form-control border-start-0" placeholder="08xxxxxxx" required style="border-radius: 0 15px 15px 0;">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label small text-uppercase">Asal Sekolah</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-pink" style="border-radius: 15px 0 0 15px; border-color: #ffdeeb;">
                                        <i class="fas fa-school"></i>
                                    </span>
                                    <input type="text" name="sekolah" class="form-control border-start-0" placeholder="Nama sekolah..." required style="border-radius: 0 15px 15px 0;">
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label small text-uppercase">Jurusan</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-pink" style="border-radius: 15px 0 0 15px; border-color: #ffdeeb;">
                                        <i class="fas fa-graduation-cap"></i>
                                    </span>
                                    <input type="text" name="jurusan" class="form-control border-start-0" placeholder="Pilih jurusan..." required style="border-radius: 0 15px 15px 0;">
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="form-label small text-uppercase">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Tulis alamat rumah..." required style="border-radius: 20px;"></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-kembali px-4">
                                <i class="fas fa-arrow-left me-2"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-simpan shadow px-5">
                                <i class="fas fa-save me-2"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true });

        // Efek Bunga Berguguran
        const container = document.getElementById('sakura');
        function createPetal() {
            const petal = document.createElement('div');
            petal.classList.add('petal');
            petal.style.left = Math.random() * 100 + 'vw';
            petal.style.animationDuration = Math.random() * 3 + 3 + 's';
            petal.style.width = Math.random() * 10 + 10 + 'px';
            petal.style.height = petal.style.width;
            container.appendChild(petal);
            setTimeout(() => { petal.remove(); }, 6000);
        }
        setInterval(createPetal, 400);
    </script>
</body>
</html>