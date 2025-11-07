<?php
// BARIS BARU: Proteksi Session
session_start();
if(!isset($_SESSION['status']) ||$_SESSION['status']!="login"){
    header("location:login.php?pesan=belum_login");
    exit;}
include ('koneksi.php');
$koneksi = new database();

$action = $_GET['action'];

if($action == "add")
{
    $koneksi->tambah_data($_POST['nama_barang'], $_POST['stok'], $_POST['harga_beli'], $_POST['harga_jual']);
    header('location:index.php');
}

else if($action == "edit")
{
    $id_barang = $_GET['id_barang'];
    $koneksi->edit_data($_POST['id_barang'], $_POST['nama_barang'], $_POST['stok'], $_POST['harga_beli'], $_POST['harga_jual']);
    header('location:index.php');
}

else if($action == "delete")
{
    $id_barang = $_GET['id_barang'];
    $koneksi->delete_data($id_barang);
    header('location:index.php');
}

else if($action == "search")
{
    $nama_barang = $_POST['nama_barang'];
    $koneksi->cari_data($nama_barang);
    header('location:cari_data.php');
}

?>