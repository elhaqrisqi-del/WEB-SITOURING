<?php

$uid=$_SESSION['id'];
$id=(int)$_GET['id'];
$t=$db->get("touring",['id'=>$id]);

if(!$t){
	$pesan="Data touring tidak ditemukan";
}elseif($t['status']!="dibuka" || $t['tanggal']<date("Y-m-d")){
	$pesan="Pendaftaran sudah ditutup";
}elseif($db->countWhere("pendaftaran",['id_user'=>$uid,'id_touring'=>$id])>0){
	$pesan="Anda sudah terdaftar di touring ini";
}else{
	$j=$db->sql("select count(*) as jml from pendaftaran where id_touring=$id and status<>'ditolak'");
	if($j[0]['jml']>=$t['kuota']){
		$pesan="Kuota peserta sudah penuh";
	}else{
		$db->insert("pendaftaran",[
			'id_user'=>$uid,
			'id_touring'=>$id,
			'tanggal'=>date("Y-m-d H:i:s"),
			'status'=>'menunggu'
		]);
		$pesan="Pendaftaran berhasil, menunggu verifikasi admin";
	}
}

echo"<script>alert('$pesan');window.location.assign('./?page=pendaftaran');</script>";

?>