<?php
session_start();

$error = "";
$success = "";

// Simpan data user sementara di session (tanpa database)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($username == "" || $password == "" || $konfirmasi == "") {
        $error = "Semua kolom wajib diisi!";
    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak cocok!";
    } else {
        // Simpan akun ke session (bisa disesuaikan jika pakai database nantinya)
        $_SESSION["akun"][$username] = [
            "username" => $username,
            "password" => $password
        ];
        $success = "Registrasi berhasil! Silakan login.";
        header("Refresh:2; url=login.php"); // Redirect ke login setelah 2 detik
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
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
            background: linear-gradient(45deg, #11113a, #151552);
            background-attachment: fixed;
            animation: gradientBG 15s ease infinite;
            background-size: 200% 200%;
        }
        
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .login-container {
            position: relative;
            width: 420px;
            background: rgba(15, 15, 35, 0.9);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 24px;
            padding: 45px 40px;
            color: #fff;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            transform-style: preserve-3d;
            transform: perspective(1000px);
            transition: all 0.5s ease;
        }
        
        .login-container:hover {
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.4);
            transform: perspective(1000px) translateY(-5px);
        }
        
        .login-container h2 {
            font-size: 36px;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
            background: linear-gradient(45deg, #6e8efb, #a777e3, #6e8efb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-size: 200% auto;
            letter-spacing: 0.5px;
            animation: gradientText 3s linear infinite;
        }
        
        @keyframes gradientText {
            0% { background-position: 0% center; }
            100% { background-position: 200% center; }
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
            padding: 14px 22px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            outline: none;
            border-radius: 12px;
            font-size: 15px;
            color: #fff;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .input-group input:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.4);
            box-shadow: 0 0 0 3px rgba(110, 142, 251, 0.2);
        }
        
        .input-group input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        
        .terms {
            margin-bottom: 20px;
            font-size: 14.5px;
        }
        
        .terms label {
            display: flex;
            align-items: center;
        }
        
        .terms input {
            margin-right: 5px;
            accent-color: #fff;
        }
        
        .terms a {
            color: #fff;
            text-decoration: none;
            margin-left: 5px;
        }
        
        .remember-forgot a:hover {
            text-decoration: underline;
        }
        
        .register-btn, .login-btn {
            width: 100%;
            padding: 15px 0;
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            border: none;
            outline: none;
            border-radius: 40px;
            font-size: 16px;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 15px rgba(110, 142, 251, 0.4);
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }
        
        .login-btn:hover {
            transform: translateY(-2px) scale(1.01);
            box-shadow: 0 8px 25px rgba(110, 142, 251, 0.6);
        }
        
        .login-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transform: translateX(-100%);
            transition: 0.6s;
        }
        
        .login-btn:hover::before {
            transform: translateX(100%);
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
        <h2>Registration</h2>
        <form>
            <div class="input-group">
                <label>Full Name</label>
                <input type="text" placeholder="Enter your full name" required>
            </div>
            <div class="input-group">
                <label>Email</label>
                <input type="email" placeholder="Enter your email" required>
            </div>
            <div class="input-group">
                <label>Username</label>
                <input type="text" placeholder="Create username" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" placeholder="Create password" required>
            </div>
            <div class="input-group">
                <label>Confirm Password</label>
                <input type="password" placeholder="Re-enter password" required>
            </div>
            <div class="terms">
                <label><input type="checkbox" required> I agree to the <a href="#">Terms & Conditions</a></label>
            </div>
            <button class="login-btn">Register</button>
            <div class="register-link">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </form>
    </div>
</body>
</html>

