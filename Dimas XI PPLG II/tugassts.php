<?php
// Proses hitung kubus
$hasil = "";
if (isset($_POST['hitung'])) {
    $rusuk = $_POST['rusuk'];
    if (is_numeric($rusuk)) {
        $hasil = "Volume Kubus = " . pow($rusuk, 3) . " cm³";
    } else {
        $hasil = "Input harus berupa angka!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Welcome To My Website DKD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="logo">
            <img src="logo.png" alt="Logo" width="80">
        </div>
            <h1>Welcome To My Website DKD</h1>
    </div>

    <div class="container">
        <div class="menu">
            <ul>
                <li><a href="?page=home">Home</a></li>
                <li><a href="?page=profile">Profile</a></li>
                <li><a href="?page=media">Media Sosial</a></li>
                <li><a href="?page=kubus">Hitung Kubus</a></li>
            </ul>
        </div>

        <div class="content">
            <?php
            if (isset($_GET['page'])) {
                $page = $_GET['page'];
                if ($page == "home") {
                    echo "<h3>Home</h3>";
                    echo "<img src='home.png' width='250'>";
                    echo "<p>Website ini berisi informasi tentang saya dan juga perhitungan volume kubus.</p>";
                } elseif ($page == "profile") {
                    echo "<h3>Profile</h3>";
                    echo "<img src='img.png' width='150'><br>";
                    echo "<p>Nama: Dimas Rizki MY<br>Kelas: XI RPL II<br>Sekolah: SMK Bakti Nusantara 666</p>";
                } elseif ($page == "media") {
                    echo "<h3>Media Sosial</h3>";
                    echo "<p>Instagram: <a href='https://instagram.com/_missyoumas.e' target='_blank'>@_missyoumas.e</a></p>";
                    echo "<p>YouTube: <a href='https://youtube.com/Dimas' target='_blank'>Channel Saya</a></p>";
                } elseif ($page == "kubus") {
                    echo "<h3>Hitung Volume Kubus</h3>";
                    echo "<form method='post'>
                            <label>Masukkan panjang rusuk (cm):</label><br>
                            <input type='text' name='rusuk' required>
                            <button type='submit' name='hitung'>Hitung</button>
                          </form>";
                    if ($hasil != "") {
                        echo "<p><b>$hasil</b></p>";
                    }
                }
            } else {
                echo "<h3>Selamat datang di website saya!</h3>";
                echo "<p>Pilih menu di samping untuk melihat isi website.</p>";
            }
            ?>
        </div>
    </div>

    <div class="footer">
        <p>Copyright @baknus666.sch.id</p>
    </div>
</body>
</html>