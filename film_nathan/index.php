<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
}
include "koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php">Home</a>
    <a href="daftar_film.php">Daftar Film</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">
    <h2>Daftar Film</h2>
    <div class="card-container">
    <?php
    $query = mysqli_query($conn, "SELECT * FROM film");
    while ($film = mysqli_fetch_assoc($query)) {
        echo "<div class='card'>
                <img src='".$film['poster']."' alt='Poster Film'>
                <h3>".$film['nama_film']."</h3>
                <p><b>Genre:</b> ".$film['genre']."</p>
                <p><b>Sutradara:</b> ".$film['sutradara']."</p>
                <p><b>Status:</b> ".$film['status']."</p>
              </div>";
    }
    ?>
    </div>
</div>
</body>
</html>
