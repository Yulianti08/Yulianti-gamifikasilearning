<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Loading...</title>

<style>
body {
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    background: #f3f0ff;
    font-family: "Poppins", sans-serif;
    animation: fadeIn 0.6s ease;
}

/* Fade */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Loading Animation */
.loader {
    width: 65px;
    height: 65px;
    border: 6px solid #b7a4ff;
    border-top-color: #6A00FF;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

.text {
    margin-top: 25px;
    font-size: 20px;
    font-weight: 600;
    color: #4b2eff;
}
</style>

<!-- Auto redirect ke materi pertama -->
<meta http-equiv="refresh" content="2; url=course.php">

</head>
<body>

<div class="loader"></div>
<div class="text">Memulai materi...</div>

</body>
</html>
