<?php
session_start();

// Cek jika user sudah login
if (isset($_SESSION['login']) && $_SESSION['login'] == true) {
    header("Location: index.php");
    exit();
}

$error = "";

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Data login yang dicocokkan secara manual
    if ($username == "admin" && $password == "admin123") {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title> Login</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: #0f0f23 url('https://placehold.co/1920x1080/0f0f23/273646?text=CYBER+TECH') center/cover;
            background-size: cover;
            background-position: center;
        }
        
        .login-container {
            position: relative;
            width: 400px;
            background: rgba(15, 15, 35, 0.7);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 40px;
            color: #fff;
        }
        
        .login-container h2 {
            font-size: 32px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .input-group {
            margin-bottom: 20px;
        }
        
        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .input-group input {
            width: 100%;
            padding: 12px 20px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            outline: none;
            border-radius: 40px;
            font-size: 16px;
            color: #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .input-group input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 14.5px;
        }
        
        .remember-forgot label {
            display: flex;
            align-items: center;
        }
        
        .remember-forgot input {
            margin-right: 5px;
            accent-color: #fff;
        }
        
        .remember-forgot a {
            color: #fff;
            text-decoration: none;
        }
        
        .remember-forgot a:hover {
            text-decoration: underline;
        }
        
        .login-btn {
            width: 100%;
            padding: 12px 0;
            background: #fff;
            border: none;
            outline: none;
            border-radius: 40px;
            font-size: 16px;
            font-weight: 600;
            color: #333;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .login-btn:hover {
            background: rgba(255, 255, 255, 0.8);
            transform: translateY(-2px);
        }
        
        .register-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14.5px;
        }
        
        .register-link a {
            color: #fff;
            font-weight: 600;
            text-decoration: none;
        }
        
        .register-link a:hover {
            text-decoration: underline;
        }
        
        .error {
            color: #ff6b6b;
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <div class="error">Username atau Password salah!</div>
        <form>
            <div class="input-group">
                <label>Username</label>
                <input type="text" placeholder="Masukkan username" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" placeholder="Masukkan password" required>
            </div>
            <div class="remember-forgot">
                <label><input type="checkbox"> Ingat saya</label>
                <a href="#">Lupa password?</a>
            </div>
            <button class="login-btn">Login</button>
            <div class="register-link">
                <p>Belum punya akun? <a href="register.php">Daftar disini</a></p>
            </div>
        </form>
    </div>
</body>
</html>
