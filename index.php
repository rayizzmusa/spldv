<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.html");  // Kalau belum login, kembalikan ke login
    exit;
}
$username = $_SESSION['username'];   // Ambil username
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Interaktif SPLDV - Kelas 8</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap');
    body {
      font-family: 'Nunito', sans-serif;
      background-color: #ffccda;
      margin: 0;
      padding: 0;
      color: #333;
    }
    header, footer {
      background: #ff66b2;
      color: white;
      text-align: center;
      padding: 15px;
      font-size: 20px;
    }
    .container {
      width: 80%;
      margin: auto;
      padding: 20px;
      background: white;
      box-shadow: 0px 0px 10px gray;
      border-radius: 10px;
    }
    .menu {
      text-align: center;
      margin: 20px 0;
    }
    .menu .button {
      margin: 10px;
      padding: 10px 20px;
      background: #ff3385;
      color: white;
      text-decoration: none;
      border-radius: 10px;
      font-size: 18px;
      cursor: pointer;
      border: none;
      transition: background 0.3s, transform 0.2s;
    }
    .menu .button:hover {
      background: #ff6699;
      transform: scale(1.1);
    }
    .slide { display: none; }
    .active { display: block; }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    table, th, td {
      border: 1px solid black;
      padding: 10px;
      text-align: center;
    }
    th { background-color: #ff99c8; }

    .overlay {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
      z-index: 999;
    }
    .overlay.show { display: block; }

    .popup {
      display: none;
      position: fixed;
      top: 50%; left: 50%;
      transform: translate(-50%, -50%) scale(0.8);
      background: white;
      padding: 20px;
      box-shadow: 0 0 10px black;
      border-radius: 10px;
      opacity: 0;
      transition: transform 0.3s ease-out, opacity 0.3s ease-out;
      z-index: 1000;
      width: 80%; max-width: 600px;
      text-align: center;
    }
    .popup.show {
      transform: translate(-50%, -50%) scale(1);
      opacity: 1;
      display: block;
    }
    .popup .close {
      position: absolute;
      top: 10px;
      right: 15px;
      cursor: pointer;
      font-size: 24px;
    }
    .contoh-soal-SPLDV img {
      max-width: 50%;
      max-height: 300px;
      display: block;
      margin: 20px auto;
      border-radius: 10px;
      box-shadow: 0 0 5px gray;
    }
  </style>
</head>
<body>

<header>🎯 Yuk, Belajar SPLDV dengan Seru! 🚀</header>

<div class="menu">
  <button class="button" onclick="showSlide(1)">🏠 Home</button>
  <button class="button" onclick="showSlide(2)">📚 Materi</button>
  <button class="button" onclick="showSlide(3)">📝 Latihan Soal</button>
  <button class="button" onclick="showSlide(4)">❓ Contoh Soal</button>
  <button class="button" onclick="showSlide(5)">📙 RPS</button>
  <button class="button" onclick="showPopup('videoPopup')">🎬 Video Pembelajaran</button>
</div>

<div class="container">
  <!-- Slide 1 (Home) -->
  <div class="slide active" id="slide1">
    <h2>✨ Selamat Datang di Pembelajaran SPLDV!, <?php echo htmlspecialchars($username); ?>! ✨</h2>
	<a href="logout.php">Logout</a>
    <p>Pilih menu di atas untuk memulai belajar! 📖</p>
  </div>

  <!-- Slide 2 (Materi) -->
  <div class="slide" id="slide2">
    <!-- (Materi SPLDV yang sudah kamu buat, tidak saya potong ulang karena sama) -->
    <!-- Copy saja bagian materi SPLDV dari file asli ke sini -->
    [ISI MATERI DISINI]
  </div>

  <!-- Slide 3 (Latihan Soal) -->
  <div class="slide" id="slide3">
    <h2>📝 Latihan Soal</h2>
    <p>Kerjakan soal untuk mengasah pemahamanmu!</p>
    <button class="button" onclick="showPopup('quizPopup')">📖 Kerjakan Soal</button>
  </div>

  <!-- Slide 4 (Contoh Soal) -->
  <div class="slide" id="slide4">
    <!-- (Contoh Soal SPLDV yang sudah kamu buat) -->
    [ISI CONTOH SOAL DISINI]
  </div>

  <!-- Slide 5 (RPS) -->
  <div class="slide" id="slide5">
    <p>Silakan klik tombol di bawah ini untuk melihat dokumen Rencana Pembelajaran Semester (RPS):</p>
    <a href="https://drive.google.com/file/d/1rCeuQhJTKRIOAXJUSN47InaRD6FtdPSA/view?usp=sharing" target="_blank" class="btn-rps">
      📄 Kunjungi RPS
    </a>
  </div>
</div>

<!-- Popup Video -->
<div id="videoPopup" class="popup">
  <span class="close" onclick="closePopup()">&times;</span>
  <h3>🎬 Video Pembelajaran SPLDV</h3>
  <iframe id="videoFrame" width="560" height="315" src="" allowfullscreen></iframe>
</div>

<!-- Popup Quiz -->
<div id="quizPopup" class="popup">
  <span class="close" onclick="closePopup()">&times;</span>
  <h3>📖 Latihan Soal SPLDV</h3>
  <!-- (Isi soal quiz seperti yang sudah kamu buat sebelumnya) -->
  [ISI QUIZ DISINI]
</div>

<!-- Overlay -->
<div id="overlay" class="overlay" onclick="closePopup()"></div>

<footer>🎓 Selamat belajar dan semoga makin paham! 🚀 <br>&copy; 2025 Web Fitri Nur</footer>

<script>
function showSlide(id) {
  var slides = document.querySelectorAll('.slide');
  slides.forEach(slide => slide.classList.remove('active'));
  document.getElementById('slide' + id).classList.add('active');
}

function showPopup(id) {
  document.getElementById(id).classList.add('show');
  document.getElementById("overlay").classList.add('show');

  if (id === "videoPopup") {
    document.getElementById("videoFrame").src = "https://www.youtube.com/embed/A0uCjqJaW0w?si=k0o_DXu83GCkIGGw";
  }
}

function closePopup() {
  document.querySelectorAll('.popup').forEach(popup => popup.classList.remove('show'));
  document.getElementById("overlay").classList.remove('show');
  document.getElementById("videoFrame").src = "";
}
</script>

</body>
</html>
