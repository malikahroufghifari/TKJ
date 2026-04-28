<?php
// Data kelompok (dinamis menggunakan array)
$nama_kelompok = "Kelompok 5";

$kelas = "XI RPL 7";

$anggota = [
    [
        "nama" => "Azzahra Tungga Dewi",
        "absen" => 6,
        "foto" => "foto/AzzahraTungga.jpg"
    ],
    [
        "nama" => "Farizcha Amalia Ramadhani",
        "absen" => 12,
        "foto" => "foto/FarizchaAmalia.jpeg"
    ],
    [
        "nama" => "Malikah Ro'uf Ghifari",
        "absen" => 18,
        "foto" => "foto/MalikahRouf.jpeg"
    ],
    [
        "nama" => "Muhammad Bintang Nabil Widyawan",
        "absen" => 22,
        "foto" => "foto/MBintangNabil.jpeg"
    ],
    [
        "nama" => "Muhammad Burhanudin Hamzah",
        "absen" => 23,
        "foto" => "foto/MBurhanudin.jpeg"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelompok</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Halaman Web Dinamis PHP</h1>

    <div class="info">
        <p><b>Nama Kelompok:</b> <?= $nama_kelompok; ?></p>
        <p><b>Kelas:</b> <?= $kelas; ?></p>
    </div>

    <h2>Daftar Anggota</h2>

    <div class="grid">
        <?php foreach ($anggota as $a) : ?>
            <div class="card">
                <img src="<?= $a['foto']; ?>" alt="Foto <?= $a['nama']; ?>">
                <div class="card-body">
                    <p><b>Nama:</b> <?= $a['nama']; ?></p>
                    <p><b>No Absen:</b> <?= $a['absen']; ?></p>
                    <p><b>Kelas:</b> <?= $kelas; ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
