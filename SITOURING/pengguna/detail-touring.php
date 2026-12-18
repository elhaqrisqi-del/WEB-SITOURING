<?php
$uid=$_SESSION['id'];
$id=(int)$_GET['id'];
$t=$db->get("touring",['id'=>$id]);
$j=$db->sql("select count(*) as jml from pendaftaran where id_touring=$id and status<>'ditolak'");
$terisi=$j[0]['jml'];
$saya=$db->get("pendaftaran",['id_user'=>$uid,'id_touring'=>$id]);
$bisa=false;
if(!$saya && $t['status']=='dibuka' && $t['tanggal']>=date('Y-m-d') && $terisi<$t['kuota']){
  $bisa=true;
}
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Detail Touring</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail Touring</li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title"><?=$t['nama']?></h3>
                  </div>
                  <div class="card-body">
                    <table class="table table-sm">
                      <tr><td width="200">Deskripsi</td><td><?=$t['deskripsi']?></td></tr>
                      <tr><td>Tanggal</td><td><?=date('d-m-Y',strtotime($t['tanggal']))?></td></tr>
                      <tr><td>Jam Berangkat</td><td><?=substr($t['jam'],0,5)?> WIB</td></tr>
                      <tr><td>Titik Kumpul</td><td><?=$t['titikkumpul']?></td></tr>
                      <tr><td>Lokasi Tujuan</td><td><?=$t['tujuan']?></td></tr>
                      <tr><td>Kuota</td><td><?=$terisi?> / <?=$t['kuota']?> terisi</td></tr>
                      <tr><td>Status Touring</td><td><?=$t['status']?></td></tr>
                      <tr><td>Status Saya</td><td><?php if($saya){echo $saya['status'];}else{echo "Belum mendaftar";}?></td></tr>
                    </table>
                    <?php if($bisa){ ?>
                    <a href="./?page=daftar-touring&id=<?=$id?>" class="btn btn-success">Daftar Touring</a>
                    <?php } ?>
                    <?php if(!empty($t['linkmaps'])){ ?>
                    <a href="<?=$t['linkmaps']?>" target="_blank" class="btn btn-danger">Buka Google Maps</a>
                    <?php } ?>
                    <a href="./?page=touring" class="btn btn-secondary">Kembali</a>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
        <!--end::App Content-->
      </main>