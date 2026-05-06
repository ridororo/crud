<?php
$conn = mysqli_connect("localhost", "root", "", "praktikumbla");


if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $npm  = $_POST['npm']; // Menambah variabel NPM
    mysqli_query($conn, "INSERT INTO mahasiswa (nama, npm) VALUES ('$nama', '$npm')");
    header("Location: index.php");
}


if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id=$id");
    header("Location: index.php");
}


$edit = false;
$row = ['id' => '', 'nama' => '', 'npm' => ''];
if (isset($_GET['edit'])) {
    $edit = true;
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id");
    $row = mysqli_fetch_assoc($result);
}


if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $npm  = $_POST['npm']; // Menambah variabel NPM
    mysqli_query($conn, "UPDATE mahasiswa SET nama='$nama', npm='$npm' WHERE id=$id");
    header("Location: index.php");
}

$data = mysqli_query($conn, "SELECT * FROM mahasiswa");
?>