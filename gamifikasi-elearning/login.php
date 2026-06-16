<?php
require 'config.php';
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        header('Location: index.php');
        exit;
    } else {
        echo '<script>alert("Email atau password salah!")</script>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login</title>

<style>
* { margin: 0; padding: 0; box-sizing: border-box; font-family: "Poppins", sans-serif; }

/* === BACKGROUND SAMA DENGAN HOME === */
body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #5a00e0, #7744ff, #d3b3ff);
}

/* === CARD LOGIN DIPERBESAR === */
.login-container {
    width: 420px;
    background: #ffffff;
    padding: 45px 35px;
    border-radius: 18px;
    text-align: center;
    box-shadow: 0px 12px 35px rgba(0,0,0,0.15);
    animation: fadeIn 0.6s ease-in-out;
}

.login-container h2 {
    margin-bottom: 25px;
    font-size: 26px;
    font-weight: 700;
    color: #5a00e0;
}

/*** INPUT STYLE ***/
.login-container input {
    width: 100%;
    padding: 14px;
    margin: 12px 0;
    outline: none;
    border: 2px solid #ddd;
    border-radius: 12px;
    font-size: 15px;
    transition: 0.3s;
}

.login-container input:focus {
    border-color: #5a00e0;
}

/*** PASSWORD EYE ICON ***/
.password-wrapper {
    position: relative;
    width: 100%;
}

.password-wrapper input {
    padding-right: 45px;
}

.toggle-eye {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    width: 26px;
    height: 26px;
}

/*** BUTTON ***/
button {
    width: 100%;
    padding: 14px;
    margin-top: 12px;
    background: #5a00e0;
    border: none;
    color: white;
    font-size: 17px;
    font-weight: 600;
    cursor: pointer;
    border-radius: 12px;
    transition: 0.3s;
}

button:hover {
    background: #7f33ff;
    transform: translateY(-2px);
}

/*** LINK REGISTER ***/
a {
    display: block;
    margin-top: 18px;
    text-decoration: none;
    color: #5a00e0;
    font-weight: 600;
}

a:hover { text-decoration: underline; }

/*** ANIMATION ***/
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>

</head>
<body>

<div class="login-container">
    <h2>Login</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>

        <div class="password-wrapper">
            <input type="password" id="password" name="password" placeholder="Password" required>

            <span class="toggle-eye" onclick="togglePassword()">
                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                     fill="none" stroke="#555" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <!-- default eye-off -->
                    <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.82 21.82 0 0 1 5.06-6.94"></path>
                    <path d="M9.88 9.88A3 3 0 0 1 14.12 14.12"></path>
                    <line x1="1" y1="1" x2="23" y2="23"></line>
                </svg>
            </span>
        </div>

        <button type="submit" name="login">Masuk</button>
    </form>

    <a href="register.php">Belum punya akun?</a>
</div>

<script>
function togglePassword() {
    const input = document.getElementById("password");
    const icon = document.getElementById("eyeIcon");

    if (input.type === "password") {
        input.type = "text";
        icon.innerHTML = `
            <circle cx="12" cy="12" r="3"></circle>
            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"></path>
        `;
    } else {
        input.type = "password";
        icon.innerHTML = `
            <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.82 21.82 0 0 1 5.06-6.94"></path>
            <path d="M9.88 9.88A3 3 0 0 1 14.12 14.12"></path>
            <line x1="1" y1="1" x2="23" y2="23"></line>
        `;
    }
}
</script>

</body>
</html>
