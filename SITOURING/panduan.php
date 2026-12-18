<?php
// mengambil koneksi
require_once 'config.php';

// membuat objek database
$db=new Database();

// menampilkan data dari tabel users
$data=$db->show("users");
foreach ($data as $d) {
	echo $d['user']."<br>";
}

// menambahkan data ke tabel users
$db->insert("users",[
	'nama'=>'Pengguna 3',
	'user'=>'pengguna3',
	'pass'=>md5('pengguna3'),
	'role'=>'pengguna'
]);


// mengedit data
$db->save("users",[
	'user'=>'pengguna333'
],[
	'user'=>'pengguna3'
]);


// menghapus data
$db->del("users",['user'=>'pengguna333']);


// menjalankan SQL khusus
$db->sql("select * from users");

?>