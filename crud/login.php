<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($kon, $_POST['username']);
    $password = md5($_POST['password']); 

    $query = mysqli_query($kon, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    
    if (mysqli_num_rows($query) > 0) {
        $_SESSION['user'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $error = "Akses Ditolak! Username/Password Salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sakura Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%);
            font-family: 'Quicksand', sans-serif;
            overflow: hidden;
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

        /* --- Glassmorphism Login Card --- */
        .login-box {
            position: relative;
            z-index: 10;
            width: 380px;
            padding: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 30px;
            border: 2px solid rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(15px);
            box-shadow: 0 25px 45px rgba(255, 117, 140, 0.3);
            color: #fff;
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .login-box h2 {
            text-align: center;
            margin-bottom: 10px;
            font-weight: 700;
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .login-box p {
            text-align: center;
            font-size: 14px;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        /* --- Custom Input --- */
        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 13px;
            color: #d63384;
            z-index: 10;
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 15px;
            outline: none;
            color: #333;
            font-weight: 600;
            transition: 0.3s;
        }

        .input-group input:focus {
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.8);
            transform: translateY(-2px);
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            border: none;
            background: linear-gradient(to right, #ff4e50, #f9d423);
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            border-radius: 15px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(255, 78, 80, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(255, 78, 80, 0.5);
        }

        .error-msg {
            background: rgba(255, 255, 255, 0.9);
            border-left: 4px solid #ff4d4d;
            color: #ff4d4d;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
        }
    </style>
</head>
<body>

    <div id="sakura" class="sakura-container"></div>

    <div class="login-box">
        <h2>Sakura Panel 🌸</h2>
        <p>Silakan login untuk mengelola data</p>
        
        <?php if(isset($error)): ?>
            <div class="error-msg">
                <i class="fas fa-times-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Username" autocomplete="off" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" name="login" class="btn-login">MASUK SEKARANG</button>
        </form>
    </div>

    <script>
        // Script Animasi Bunga Sakura Berguguran
        const container = document.getElementById('sakura');
        function createPetal() {
            const petal = document.createElement('div');
            petal.classList.add('petal');
            petal.style.left = Math.random() * 100 + 'vw';
            petal.style.animationDuration = Math.random() * 3 + 3 + 's'; // Kecepatan jatuh
            petal.style.width = Math.random() * 10 + 10 + 'px';
            petal.style.height = petal.style.width;
            container.appendChild(petal);
            
            // Hapus kelopak setelah jatuh agar tidak memberatkan browser
            setTimeout(() => {
                petal.remove();
            }, 6000);
        }

        // Jalankan fungsi createPetal setiap 400ms
        setInterval(createPetal, 400);
    </script>
</body>
</html>