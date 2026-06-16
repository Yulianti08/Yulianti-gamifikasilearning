<?php
require 'config.php';

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "user";

    $check = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        echo "<script>alert('Email sudah digunakan!')</script>";
    } else {
        $query = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $query->execute([$name, $email, $password, $role]);

        echo "<script>alert('Registrasi berhasil! Silakan login.')</script>";
        header("refresh:0; url=login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        /* === BACKGROUND DISAMAKAN DENGAN LOGIN === */
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #5a00e0, #7744ff, #d3b3ff);
        }

        /* === CARD === */
        .register-container {
            width: 420px;
            background: #ffffff;
            padding: 40px 35px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0px 12px 35px rgba(0,0,0,0.15);
            animation: fadeIn 0.6s ease-in-out;
        }

        .register-container h2 {
            margin-bottom: 22px;
            font-size: 26px;
            font-weight: 700;
            color: #5a00e0;
        }

        .input-group {
            position: relative;
            width: 100%;
        }

        .register-container input {
            width: 100%;
            padding: 14px;
            margin: 12px 0;
            padding-right: 45px;
            outline: none;
            border: 2px solid #ddd;
            border-radius: 12px;
            font-size: 15px;
            transition: 0.3s;
        }

        .register-container input:focus {
            border-color: #5a00e0;
        }

        /* Ikon mata */
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            user-select: none;
        }

        /* Tombol */
        button {
            width: 100%;
            padding: 14px;
            margin-top: 12px;
            background: #5a00e0;
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #7f33ff;
            transform: translateY(-2px);
        }

        /* Link */
        a {
            display: block;
            margin-top: 18px;
            text-decoration: none;
            color: #5a00e0;
            font-weight: 600;
        }

        a:hover {
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>

</head>
<body>

<div class="register-container">
    <h2>Daftar Akun</h2>
    <form method="POST">

        <input type="text" name="name" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email" required>

        <div class="input-group">
            <input type="password" id="password" name="password" placeholder="Password" required>

            <span class="toggle-password" onclick="togglePassword()">
                <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" height="24" width="24"
                     viewBox="0 0 24 24" fill="none" stroke="#555" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12S5 5 12 5s11 7 11 7-4 7-11 7S1 12 1 12z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>

                <svg id="eyeClosed" style="display:none;" xmlns="http://www.w3.org/2000/svg" height="24" width="24"
                     viewBox="0 0 24 24" fill="none" stroke="#555" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a21.88 21.88 0 0 1 5.06-5.94"/>
                    <line x1="1" y1="1" x2="23" y2="23"/>
                </svg>
            </span>
        </div>

        <button type="submit" name="register">Daftar</button>
    </form>

    <a href="login.php">Sudah punya akun?</a>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById("password");
    const open = document.getElementById("eyeOpen");
    const closed = document.getElementById("eyeClosed");

    if (pass.type === "password") {
        pass.type = "text";
        open.style.display = "none";
        closed.style.display = "block";
    } else {
        pass.type = "password";
        open.style.display = "block";
        closed.style.display = "none";
    }
}
</script>

</body>
</html>
