<?php
session_start();
$conn = new mysqli("localhost","root","","smart_notes");

/* =========================
   LOGIN
========================= */
if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = md5($_POST['password']);

    $q = $conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");

    if($q->num_rows > 0){
        $_SESSION['login'] = true;
    } else {
        echo "<script>alert('Login gagal!');</script>";
    }
}

/* =========================
   LOGOUT
========================= */
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: index.php");
}

/* =========================
   SIMPAN (CREATE + UPLOAD)
========================= */
if(isset($_POST['simpan'])){
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];

    $nama_file = "";

    if($_FILES['gambar']['name'] != ""){
        $nama_file = time()."_".$_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/".$nama_file);
    }

    $conn->query("INSERT INTO posts (judul, deskripsi, gambar)
                  VALUES ('$judul','$deskripsi','$nama_file')");
}

/* =========================
   DELETE
========================= */
if(isset($_GET['hapus'])){
    $conn->query("DELETE FROM posts WHERE id=".$_GET['hapus']);
}

/* =========================
   AMBIL DATA
========================= */
$data = $conn->query("SELECT * FROM posts ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Smart Noted</title>

<style>
:root {
    --primary: #4a90e2;
    --secondary: #f3f4f6;
    --danger: #e74c3c;
}

body {
    font-family: Arial;
    background: #f8f9fa;
    margin: 0;
    padding: 20px;
}

.container {
    max-width: 900px;
    margin: auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
}

h1 {text-align:center; color:var(--primary);}

input, textarea {
    width: 100%;
    padding: 10px;
    margin: 5px 0;
}

button {
    width: 100%;
    padding: 10px;
    background: var(--primary);
    color: white;
    border: none;
}

table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
}

td, th {
    border: 1px solid #ddd;
    padding: 10px;
}

img {
    width: 80px;
}

a {color: red;}
</style>

</head>
<body>

<div class="container">

<?php if(!isset($_SESSION['login'])): ?>

<!-- LOGIN -->
<h1>Login Smart Noted</h1>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="login">Login</button>
</form>

<?php else: ?>

<!-- DASHBOARD -->
<h1>Dashboard Smart Noted</h1>

<a href="?logout=true">Logout</a>

<h3>Tambah Data</h3>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="judul" placeholder="Judul" required>
    <textarea name="deskripsi" placeholder="Deskripsi"></textarea>
    <input type="file" name="gambar" required>
    <button name="simpan">Simpan</button>
</form>

<h3>Data</h3>

<table>
<tr>
    <th>Gambar</th>
    <th>Judul</th>
    <th>Deskripsi</th>
    <th>Aksi</th>
</tr>

<?php while($row = $data->fetch_assoc()): ?>
<tr>
    <td><img src="uploads/<?= $row['gambar']; ?>"></td>
    <td><?= $row['judul']; ?></td>
    <td><?= $row['deskripsi']; ?></td>
    <td>
        <a href="?hapus=<?= $row['id']; ?>" onclick="return confirm('Hapus?')">Hapus</a>
    </td>
</tr>
<?php endwhile; ?>

</table>

<?php endif; ?>

</div>

</body>
</html>