<?php

$id=$_GET['id'];

if(!empty($id)){

	$d=$db->get("dokumentasi",['id'=>$id]);
	unlink("../uploads/dokumentasi/".$d['foto']);
	$db->del("dokumentasi",['id'=>$id]);
	echo"<script>window.location.assign('./?page=dokumentasi');</script>";
}

?>