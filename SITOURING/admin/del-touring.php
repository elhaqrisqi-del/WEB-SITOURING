<?php

$id=$_GET['id'];

if(!empty($id)){

	// hapus foto dokumentasi milik touring ini
	$dok=$db->getWhere("dokumentasi",['id_touring'=>$id]);
	foreach ($dok as $d) {
		unlink("../uploads/dokumentasi/".$d['foto']);
	}
	$db->del("dokumentasi",['id_touring'=>$id]);
	$db->del("pendaftaran",['id_touring'=>$id]);
	$db->del("touring",['id'=>$id]);
	echo"<script>window.location.assign('./?page=touring');</script>";
}

?>