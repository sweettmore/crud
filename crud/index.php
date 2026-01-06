<?php include "cek_login.php"; include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Sakura - <?php echo $_SESSION['user']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background-color: #fff0f6;
            overflow-x: hidden;
        }

        /* --- Animasi Sakura --- */
        .sakura-container {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none; z-index: 9999;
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

        /* --- UI Elements --- */
        .header-bg {
            background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%);
            height: 220px;
            width: 100%;
            border-radius: 0 0 50px 50px;
        }

        .main-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 2px solid #ffdeeb;
            border-radius: 30px;
            box-shadow: 0 15px 35px rgba(255, 126, 179, 0.15);
            padding: 35px;
            margin-top: -80px;
            position: relative;
            z-index: 10;
        }

        .text-pink { color: #d63384 !important; }

        .table thead th {
            color: #d63384;
            border-bottom: 2px solid #ffdeeb;
            text-transform: uppercase;
            font-size: 13px;
        }

        .table tbody tr:hover {
            background-color: #fff5f8 !important;
            transform: scale(1.01);
            transition: 0.3s;
        }

        .btn-add {
            background: linear-gradient(to right, #ff4e50, #f9d423);
            border: none; color: white; font-weight: 700;
            border-radius: 50px; padding: 12px 25px;
        }

        .badge-pink {
            background: #ffe3ec;
            color: #d63384;
            padding: 8px 12px;
            border-radius: 10px;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div id="sakura" class="sakura-container"></div>

    <div class="header-bg">
        <nav class="navbar navbar-dark pt-4">
            <div class="container">
                <a class="navbar-brand fw-bold fs-3" href="#">
                    <i class="fas fa-seedling me-2"></i> SAKURA ADMIN
                </a>
                <div class="d-flex align-items-center">
                    <div class="text-white text-end me-3">
                        <small class="opacity-75 d-block">LOGIN SEBAGAI:</small>
                        <span class="fw-bold text-uppercase"><?php echo $_SESSION['user']; ?> 🌸</span>
                    </div>
                    <a href="logout.php" class="btn btn-light rounded-pill px-4 shadow-sm fw-bold text-pink">Logout</a>
                </div>
            </div>
        </nav>
    </div>

    <div class="container mb-5">
        <div class="main-card" data-aos="fade-up">
            <div class="row mb-4 align-items-center">
                <div class="col-md-6">
                    <h2 class="fw-bold text-pink mb-0">Data Peserta Terdaftar</h2>
                    <p class="text-muted">Kelola informasi alamat dan sekolah di bawah ini.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="tambah.php" class="btn btn-add shadow"><i class="fas fa-plus-circle me-1"></i> Tambah Baru</a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Peserta</th>
                            <th>Alamat</th> <th>Asal Sekolah</th>
                            <th>Jurusan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM peserta ORDER BY id_peserta DESC";
                        $res = mysqli_query($kon, $sql);
                        $no = 1;
                        while($d = mysqli_fetch_array($res)){
                        ?>
                        <tr data-aos="fade-right" data-aos-delay="<?php echo $no * 50; ?>">
                            <td class="fw-bold text-pink"><?php echo $no++; ?></td>
                            <td class="fw-bold"><?php echo $d['nama']; ?></td>
                            <td class="text-muted small"><?php echo $d['alamat']; ?></td> <td><i class="fas fa-school me-1 text-pink opacity-50"></i> <?php echo $d['sekolah']; ?></td>
                            <td><span class="badge-pink small"><?php echo $d['jurusan']; ?></span></td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="edit.php?id=<?php echo $d['id_peserta']; ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3 me-2">Edit</a>
                                    <a href="hapus.php?id=<?php echo $d['id_peserta']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Hapus data?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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