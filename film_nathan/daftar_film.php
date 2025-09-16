<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
}
include "koneksi.php";

/* ============ Tambah Film ============ */
if (isset($_POST['tambah'])) {
    $id_user    = $_SESSION['id_user'];
    $nama_film  = $_POST['nama_film'];
    $genre      = $_POST['genre'];
    $sutradara  = $_POST['sutradara'];
    $durasi     = $_POST['durasi'];
    $sinopsis   = $_POST['sinopsis'];
    $status     = $_POST['status'];

    $poster = "";
    if ($_FILES['poster']['name'] != "") {
        $target_dir = "uploads/";
        $file_name = time() . "_" . basename($_FILES['poster']['name']);
        $target_file = $target_dir . $file_name;

        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png"];

        if (in_array($imageFileType, $allowed)) {
            if (move_uploaded_file($_FILES['poster']['tmp_name'], $target_file)) {
                $poster = $target_file;
            }
        }
    }

    if ($poster != "") {
        mysqli_query($conn, "INSERT INTO film (id_user, nama_film, genre, sutradara, durasi, poster, sinopsis, status)
                             VALUES ('$id_user','$nama_film','$genre','$sutradara','$durasi','$poster','$sinopsis','$status')");
        echo "<script>alert('Film berhasil ditambahkan!');window.location='daftar_film.php';</script>";
    }
}

/* ============ Edit Film ============ */
if (isset($_POST['edit'])) {
    $id_film    = $_POST['id_film'];
    $nama_film  = $_POST['nama_film'];
    $genre      = $_POST['genre'];
    $sutradara  = $_POST['sutradara'];
    $durasi     = $_POST['durasi'];
    $sinopsis   = $_POST['sinopsis'];
    $status     = $_POST['status'];

    // ambil data lama
    $cek = mysqli_query($conn, "SELECT * FROM film WHERE id_film='$id_film'");
    $old = mysqli_fetch_assoc($cek);
    $poster = $old['poster'];

    // jika upload poster baru
    if ($_FILES['poster']['name'] != "") {
        $target_dir = "uploads/";
        $file_name = time() . "_" . basename($_FILES['poster']['name']);
        $target_file = $target_dir . $file_name;

        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png"];

        if (in_array($imageFileType, $allowed)) {
            if (move_uploaded_file($_FILES['poster']['tmp_name'], $target_file)) {
                // hapus poster lama
                if (file_exists($old['poster'])) {
                    unlink($old['poster']);
                }
                $poster = $target_file;
            }
        }
    }

    mysqli_query($conn, "UPDATE film SET 
                            nama_film='$nama_film', 
                            genre='$genre',
                            sutradara='$sutradara',
                            durasi='$durasi',
                            poster='$poster',
                            sinopsis='$sinopsis',
                            status='$status'
                          WHERE id_film='$id_film'");
    echo "<script>alert('Film berhasil diperbarui!');window.location='daftar_film.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Film</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<nav>
    <a href="index.php">Home</a>
    <a href="daftar_film.php">Daftar Film</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">
    <h2>Tambah Film Baru</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="nama_film" placeholder="Nama Film" required>
        <input type="text" name="genre" placeholder="Genre" required>
        <input type="text" name="sutradara" placeholder="Sutradara" required>
        <input type="number" name="durasi" placeholder="Durasi (menit)" required>
        <input type="file" name="poster" accept=".jpg,.jpeg,.png" required>
        <textarea name="sinopsis" placeholder="Sinopsis" required></textarea>
        <select name="status" required>
            <option value="now playing">Now Playing</option>
            <option value="upcoming">Upcoming</option>
        </select>
        <button type="submit" name="tambah">Tambah Film</button>
    </form>

    <h2>Daftar Film</h2>
    <table>
        <tr>
            <th>Poster</th>
            <th>Nama Film</th>
            <th>Genre</th>
            <th>Sutradara</th>
            <th>Durasi</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php
        $query = mysqli_query($conn, "SELECT * FROM film");
        while ($row = mysqli_fetch_assoc($query)) {
            echo "<tr>
                    <td><img src='".$row['poster']."' width='60'></td>
                    <td>".$row['nama_film']."</td>
                    <td>".$row['genre']."</td>
                    <td>".$row['sutradara']."</td>
                    <td>".$row['durasi']." menit</td>
                    <td>".$row['status']."</td>
                    <td>
                        <button onclick=\"document.getElementById('edit".$row['id_film']."').style.display='block'\">Edit</button>
                    </td>
                  </tr>";

    
            echo "<div id='edit".$row['id_film']."' class='modal'>
                    <div class='modal-content'>
                        <span onclick=\"document.getElementById('edit".$row['id_film']."').style.display='none'\" class='close'>&times;</span>
                        <h2>Edit Film</h2>
                        <form method='post' enctype='multipart/form-data'>
                            <input type='hidden' name='id_film' value='".$row['id_film']."'>
                            <input type='text' name='nama_film' value='".$row['nama_film']."' required>
                            <input type='text' name='genre' value='".$row['genre']."' required>
                            <input type='text' name='sutradara' value='".$row['sutradara']."' required>
                            <input type='number' name='durasi' value='".$row['durasi']."' required>
                            <p>Poster Lama:</p>
                            <img src='".$row['poster']."' width='100'><br>
                            <input type='file' name='poster' accept='.jpg,.jpeg,.png'>
                            <textarea name='sinopsis' required>".$row['sinopsis']."</textarea>
                            <select name='status' required>
                                <option value='now playing' ".($row['status']=="now playing"?"selected":"").">Now Playing</option>
                                <option value='upcoming' ".($row['status']=="upcoming"?"selected":"").">Upcoming</option>
                            </select>
                            <button type='submit' name='edit'>Update Film</button>
                        </form>
                    </div>
                  </div>";
        }
        ?>
    </table>
</div>

<style>
/* Modal sederhana */
.modal {display:none; position:fixed; z-index:1; padding-top:60px; left:0; top:0; width:100%; height:100%; overflow:auto; background-color:rgba(0,0,0,0.4);}
.modal-content {background:#fff; margin:auto; padding:20px; border:1px solid #888; width:50%;}
.close {color:red; float:right; font-size:28px; font-weight:bold; cursor:pointer;}
</style>

</body>
</html>
