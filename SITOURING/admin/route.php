<?php
$p=$_GET['page'];

switch ($p) {
	case 'touring': require_once 'touring.php'; break;
	case 'tambah-touring': require_once 'form-touring.php'; break;
	case 'edit-touring': require_once 'form-touring.php'; break;
	case 'detail-touring': require_once 'detail-touring.php'; break;
	case 'hapus-touring': require_once 'del-touring.php'; break;
	case 'pendaftaran': require_once 'pendaftaran.php'; break;
	case 'ubah-pendaftaran': require_once 'ubah-pendaftaran.php'; break;
	case 'pengumuman': require_once 'pengumuman.php'; break;
	case 'tambah-pengumuman': require_once 'form-pengumuman.php'; break;
	case 'edit-pengumuman': require_once 'form-pengumuman.php'; break;
	case 'hapus-pengumuman': require_once 'del-pengumuman.php'; break;
	case 'dokumentasi': require_once 'dokumentasi.php'; break;
	case 'tambah-dokumentasi': require_once 'form-dokumentasi.php'; break;
	case 'hapus-dokumentasi': require_once 'del-dokumentasi.php'; break;
	case 'pengguna': require_once 'pengguna.php'; break;
	case 'tambah-pengguna': require_once 'form-pengguna.php'; break;
	case 'edit-pengguna': require_once 'form-pengguna.php'; break;
	case 'hapus-pengguna': require_once 'del-pengguna.php'; break;
	case 'laporan': require_once 'laporan.php'; break;

	default:
		require_once 'dashboard.php';
		break;
}