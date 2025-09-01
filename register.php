<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Registrasi Akun SPLDV</title>
    <style>
        body {
            font-family: Arial;
            background-color: #ffccda;
            padding: 50px;
        }

        .box {
            background: white;
            padding: 30px;
            max-width: 400px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }

        input {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            background: #ff3385;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #ff6699;
        }

        a {
            text-decoration: none;
            color: #ff3385;
        }
    </style>
</head>

<body>

    <div class="box">
        <h2>Registrasi Akun SPLDV</h2>
        <form action="proses_register.php" method="POST">
            <input type="text" name="username" placeholder="Nama Pengguna" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Kata Sandi" required>
            <input type="text" name="nim" placeholder="Nim" required>
            <input type="text" name="jurusan" placeholder="Jurusan" required>
            <button type="submit">Daftar</button>
        </form>
        <p>Sudah punya akun kah? <a href="login.html">Masuk di sini</a></p>
    </div>

</body>

</html>