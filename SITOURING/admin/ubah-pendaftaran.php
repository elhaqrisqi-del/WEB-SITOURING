<?php

$id=$_GET['id'];
$status=$_GET['status'];

if(!empty($id) && in_array($status,['menunggu','diterima','ditolak'])){
	$db->save("pendaftaran",['status'=>$status],['id'=>$id]);
	echo"<script>window.location.assign('./?page=pendaftaran');</script>";
}

?>