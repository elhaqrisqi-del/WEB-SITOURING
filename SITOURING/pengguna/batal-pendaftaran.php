<?php

$id=$_GET['id'];
$uid=$_SESSION['id'];

if(!empty($id)){

	// hanya boleh batal pendaftaran sendiri yang masih menunggu
	$db->del("pendaftaran",['id'=>$id,'id_user'=>$uid,'status'=>'menunggu']);
	echo"<script>window.location.assign('./?page=pendaftaran');</script>";
}

?>