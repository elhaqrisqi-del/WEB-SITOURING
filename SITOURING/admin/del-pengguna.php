<?php

$id=$_GET['id'];

if(!empty($id)){

	$db->del("pendaftaran",['id_user'=>$id]);
	$db->del("users",['id'=>$id,'role'=>'pengguna']);
	echo"<script>window.location.assign('./?page=pengguna');</script>";
}

?>