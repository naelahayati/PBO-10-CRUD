<?php 
class Database {
    var $host = "localhost";
    var $username = "root";
    var $password = "";
    var $database = "belajar_oop";
    var $koneksi;

    function __construct(){
        $this->koneksi = mysqli_connect($this->host, $this->username, $this->password, $this->database);
        if(mysqli_connect_error()){
            echo "Koneksi database gagal : " . mysqli_connect_error();
        }
    }

    function tampil_data(){
        $data = mysqli_query($this->koneksi, "select * from tb_barang");
        while($row = mysqli_fetch_array($data)){
            $hasil[] = $row;
        }
        return $hasil;
    }

    function tambah_data($nama_barang, $stok, $harga_beli, $harga_jual){
        mysqli_query($this->koneksi, "insert into tb_barang values ('', '$nama_barang', '$stok', '$harga_beli', '$harga_jual')");
    }

    function tampil_edit_data($id_barang){
        $data = mysqli_query($this->koneksi, "select * from tb_barang where id_barang='$id_barang'");
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

    function edit_data($id_barang, $nama_barang, $stok, $harga_beli, $harga_jual){
        mysqli_query($this->koneksi, "update tb_barang set nama_barang='$nama_barang', stok='$stok', harga_beli='$harga_beli', harga_jual='$harga_jual' where id_barang='$id_barang'");
    }

    function delete_data($id_barang){
        mysqli_query($this->koneksi, "delete from tb_barang where id_barang='$id_barang'");
    }

    // --- FUNGSI BARU UNTUK LOGIN ---
    function login_user($username, $password){
        // Escape string untuk keamanan
        $username = mysqli_real_escape_string($this->koneksi, $username);
        
        // Cari user berdasarkan username
        $data = mysqli_query($this->koneksi, "SELECT * FROM user WHERE username='$username'");
        $row = mysqli_fetch_assoc($data);
        
        // Cek apakah user ditemukan
        if ($row) {
            // Catatan: Jika Anda menggunakan password_hash(), cek menggunakan password_verify($password, $row['password'])
            // Untuk contoh sederhana ini, kita cek password teks biasa:
            if ($row['password'] == $password) {
                // Login berhasil
                return $row; 
            }
        }
        // Login gagal
        return false;
    }
    //FUNGSI CARI_DATA
    function cari_data($keyword){
        // Escape string untuk keamanan
        $keyword = mysqli_real_escape_string($this->koneksi, $keyword);
        
        // Query mencari di semua kolom (id, nama, stok, harga beli, harga jual)
        $sql = "SELECT * FROM tb_barang 
                WHERE nama_barang LIKE '%$keyword%'
                OR id_barang LIKE '%$keyword%'
                OR stok LIKE '%$keyword%'
                OR harga_beli LIKE '%$keyword%'
                OR harga_jual LIKE '%$keyword%'";
                
        $data = mysqli_query($this->koneksi, $sql);
        
        $hasil = [];
        if ($data) {
            while($row = mysqli_fetch_array($data)){
                $hasil[] = $row;
            }
        }
        return $hasil;
    }
    
}

?>