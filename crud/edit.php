<?php 
include "cek_login.php"; 
include "koneksi.php";

// 1. Ambil ID dari URL dan amankan
$id = mysqli_real_escape_string($kon, $_GET['id']);

// 2. Ambil data lama peserta berdasarkan ID
$query = mysqli_query($kon, "SELECT * FROM peserta WHERE id_peserta = $id");
$data = mysqli_fetch_array($query);

// Jika data tidak ditemukan
if (!$data) {
    header("Location: index.php");
    exit();
}

// 3. Proses Update Data saat tombol ditekan
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($kon, $_POST['nama']);
    $sekolah = mysqli_real_escape_string($kon, $_POST['sekolah']);
    $jurusan = mysqli_real_escape_string($kon, $_POST['jurusan']);
    $no_hp = mysqli_real_escape_string($kon, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($kon, $_POST['alamat']);

    $sql = "UPDATE peserta SET 
            nama='$nama', 
            sekolah='$sekolah', 
            jurusan='$jurusan', 
            no_hp='$no_hp', 
            alamat='$alamat' 
            WHERE id_peserta=$id";

    if (mysqli_query($kon, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Gagal memperbarui data!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peserta - Sakura Admin</title>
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

        /* --- Animasi Sakura Berguguran --- */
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

        /* --- UI Styling --- */
        .header-bg {
            background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%);
            height: 180px;
            width: 100%;
            border-radius: 0 0 50px 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(255, 117, 140, 0.3);
        }

        .edit-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 2px solid #ffdeeb;
            border-radius: 30px;
            box-shadow: 0 15px 35px rgba(255, 126, 179, 0.15);
            padding: 35px;
            margin-top: -60px;
            margin-bottom: 50px;
            position: relative;
            z-index: 10;
        }

        .form-label {
            font-weight: 700;
            color: #d63384;
            font-size: 0.85rem;
            text-transform: uppercase;
        }

        .form-control {
            border-radius: 12px;
            border: 2px solid #ffdeeb;
            padding: 10px 15px;
            transition: 0.3s;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(255, 117, 140, 0.2);
            border-color: #ff758c;
        }

        /* --- Buttons --- */
        .btn-update {
            background: linear-gradient(to right, #ff4e50, #f9d423);
            border: none;
            color: white;
            font-weight: 700;
            border-radius: 50px;
            padding: 12px 30px;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 78, 80, 0.4);
            color: white;
        }

        .btn-batal {
            background-color: #ffe3ec;
            color: #d63384;
            border: none;
            font-weight: 700;
            border-radius: 50px;
            padding: 12px 30px;
        }
    </style>
</head>
<body>

    <div id="sakura" class="sakura-container"></div>

    <div class="header-bg">
        <h2 class="text-white fw-bold" data-aos="fade-down">
            <i class="fas fa-edit me-2"></i> PERBARUI DATA
        </h2>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="edit-card" data-aos="zoom-in">
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger rounded-pill border-0 text-center py-2 mb-4">
                            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control shadow-sm" value="<?php echo $data['nama']; ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Asal Sekolah</label>
                                <input type="text" name="sekolah" class="form-control shadow-sm" value="<?php echo $data['sekolah']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jurusan</label>
                                <input type="text" name="jurusan" class="form-control shadow-sm" value="<?php echo $data['jurusan']; ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. WhatsApp/HP</label>
                            <input type="text" name="no_hp" class="form-control shadow-sm" value="<?php echo $data['no_hp']; ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Alamat Domisili</label>
                            <textarea name="alamat" class="form-control shadow-sm" rows="3" required><?php echo $data['alamat']; ?></textarea>
                        </div>

                        <hr class="opacity-10 mb-4">

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-batal shadow-sm">
                                <i class="fas fa-times me-1"></i> Batal
                            </a>
                            <button type="submit" name="update" class="btn btn-update shadow-sm px-4">
                                <i class="fas fa-save me-1"></i> Simpan Perubahan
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

        // Efek Bunga Sakura Berguguran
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