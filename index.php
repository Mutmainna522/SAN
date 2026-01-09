<?php
// index.php - Website Senyum Anak Nusantara
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Senyum Anak Nusantara</title>

<style>
body{
    margin:0;
    font-family:Arial, Helvetica, sans-serif;
    background:#eef6fb;
}

/* ===== HEADER ===== */
header{
    background:#6fb7e9;
    color:#fff;
    padding:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:15px;
}

nav{
    background:#6fb7e9;
    display:flex;
    justify-content:flex-end;
}
nav a{
    color:#0f2f6d;
    padding:14px 20px;
    text-decoration:none;
    font-weight:bold;
}
nav a:hover{
    color:#fff;
}

/* ===== CONTAINER ===== */
.container{
    max-width:1200px;
    margin:auto;
    padding:30px 20px;
}

/* ===== HERO ===== */
.hero{
    background:linear-gradient(135deg,#6fb7e9,#9fd3f2);
    padding:30px;
    border-radius:20px;
    display:flex;
    gap:30px;
    align-items:center;
    box-shadow:0 6px 14px rgba(0,0,0,.15);
}
.hero-text{
    flex:1;
    color:#0f2f6d;
}
.hero-text h2{
    margin-top:0;
    font-size:36px;
}
.hero img{
    max-width:380px;
    border-radius:20px;
    box-shadow:0 8px 16px rgba(0,0,0,.25);
}

/* ===== VISI MISI ===== */
.info{
    display:flex;
    gap:20px;
    margin-top:40px;
    flex-wrap:wrap;
}
.card{
    background:#fff;
    padding:25px;
    border-radius:16px;
    box-shadow:0 6px 14px rgba(0,0,0,.12);
    flex:1;
    min-width:280px;
}
.card h3{
    margin-top:0;
    color:#0f2f6d;
}
.card p, .card li{
    line-height:1.7;
}

/* ===== ARTIKEL ===== */
.artikel{
    margin-top:60px;
}
.artikel h2{
    color:#0f2f6d;
}
.artikel-row{
    display:flex;
    gap:20px;
    overflow-x:auto;
    padding-bottom:10px;
}
.artikel-card{
    min-width:260px;
    background:#fff;
    border-radius:16px;
    box-shadow:0 6px 14px rgba(0,0,0,.12);
    overflow:hidden;
}
.artikel-card img{
    width:100%;
    height:160px;
    object-fit:cover;
}
.artikel-body{
    padding:15px;
}
.artikel-body h4{
    margin:0 0 10px;
    color:#0f2f6d;
    font-size:16px;
}
.artikel-body a{
    text-decoration:none;
    color:#1f4fa3;
    font-weight:bold;
}

/* ===== FOOTER ===== */
footer{
    background:#6fb7e9;
    color:#fff;
    text-align:center;
    padding:15px;
    margin-top:50px;
}
</style>
</head>

<body>

<header>
    <img src="LOGO.JPG" height="60">
    <div>
        <h1 style="margin:0">SENYUM ANAK NUSANTARA</h1>
        <p style="margin:0">Bergerak Bersama, Menginspirasi Anak Bangsa</p>
    </div>
</header>

<nav>
    <a href="index.php">Beranda</a>
    <a href="Anggota.php">Anggota</a>
    <a href="chapter.php">Chapter</a>
    <a href="kegiatan.php">Kegiatan</a>
</nav>



<div class="container" id="beranda">

<!-- HERO -->
<div class="hero">
    <div class="hero-text">
        <h2>Senyum Anak Nusantara</h2>
        <p>
            Senyum Anak Nusantara (SAN) chapter Palembang adalah komunitas cabang dari
            "Senyum Anak Nusantara (SAN) pusat atau nasional",Komunitas relawan yang bergerak 
            di bidang sosial dan pendidikan,hadir di berbagai kota di Indonesia untuk menyebarkan senyum
            dan harapan bagi anak-anak bangsa. Awalnya dirintis di Kediri, Jawa Timur, namun kegiatannya 
            meluas ke berbagai wilayah melalui relawan di daerah masing-masing,Termasuk di kota palembang.
        </p>
    </div>
    <img src="san.png" alt="SAN">
</div>

<!-- VISI MISI -->
<div class="info">
    <div class="card">
        <h3>Visi (Visi SAN)</h3>
        <p>
            Menjadi wadah bagi pemuda Indonesia untuk mengabdi dan
            menginspirasi anak-anak bangsa, mencetak generasi hebat
            bagi Nusa dan Bangsa, terutama di daerah tertinggal.
        </p>
    </div>

    <div class="card">
        <h3>Misi (Misi SAN)</h3>
        <ul>
            <li><strong>Memotivasi:</strong> Memberikan semangat dan harapan.</li>
            <li><strong>Menginspirasi:</strong> Menumbuhkan jiwa sosial.</li>
            <li><strong>Mengedukasi:</strong> Memberikan life skill dan edukasi.</li>
        </ul>
    </div>

    <div class="card">
        <h3>Slogan Kami</h3>
        <p><strong>Senyum Anak Nusantara</strong><br>
        “Senyummu, Senyum Kita Semua”</p>
        <p><strong>SAN Chapter Palembang</strong><br>
        “Gerak Nyato, Generasi Kito”</p>
    </div>
</div>


</div>

<footer>
&copy; 2025 Senyum Anak Nusantara
</footer>

</body>
</html>
