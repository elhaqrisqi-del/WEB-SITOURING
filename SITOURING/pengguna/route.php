<?php
$p=$_GET['page'];

switch ($p) {
	case 'touring': require_once 'touring.php'; break;
	case 'detail-touring': require_once 'detail-touring.php'; break;
	case 'daftar-touring': require_once 'daftar-touring.php'; break;
	case 'pendaftaran': require_once 'pendaftaran.php'; break;
	case 'batal-pendaftaran': require_once 'batal-pendaftaran.php'; break;
	case 'jadwal': require_once 'jadwal.php'; break;
	case 'pengumuman': require_once 'pengumuman.php'; break;
	case 'dokumentasi': require_once 'dokumentasi.php'; break;
	case 'profil': require_once 'profil.php'; break;

	default:
		require_once 'dashboard.php';
		break;
}