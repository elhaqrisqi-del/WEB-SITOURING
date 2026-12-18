<?php
$uid=$_SESSION['id'];
$jdibuka=$db->countWhere("touring",['status'=>'dibuka']);
$jsaya=$db->countWhere("pendaftaran",['id_user'=>$uid]);
$jditerima=$db->countWhere("pendaftaran",['id_user'=>$uid,'status'=>'diterima']);
$jmenunggu=$db->countWhere("pendaftaran",['id_user'=>$uid,'status'=>'menunggu']);
$info=$db->sql("select * from pengumuman order by waktu desc limit 3");
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Selamat Datang, <?=$_SESSION['nama']?></h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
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
<div class="row">
<div class="col-lg-3 col-6">
  <div class="small-box text-bg-primary">
    <div class="inner"><h3><?=$jdibuka?></h3><p>Touring Dibuka</p></div>
    <a href="./?page=touring" class="small-box-footer link-light link-underline-opacity-0 p-2 d-block">Lihat data</a>
  </div>
</div>
<div class="col-lg-3 col-6">
  <div class="small-box text-bg-dark">
    <div class="inner"><h3><?=$jsaya?></h3><p>Total Pendaftaran Saya</p></div>
    <a href="./?page=pendaftaran" class="small-box-footer link-light link-underline-opacity-0 p-2 d-block">Lihat data</a>
  </div>
</div>
<div class="col-lg-3 col-6">
  <div class="small-box text-bg-success">
    <div class="inner"><h3><?=$jditerima?></h3><p>Pendaftaran Diterima</p></div>
    <a href="./?page=pendaftaran" class="small-box-footer link-light link-underline-opacity-0 p-2 d-block">Lihat data</a>
  </div>
</div>
<div class="col-lg-3 col-6">
  <div class="small-box text-bg-warning">
    <div class="inner"><h3><?=$jmenunggu?></h3><p>Menunggu Verifikasi</p></div>
    <a href="./?page=pendaftaran" class="small-box-footer link-light link-underline-opacity-0 p-2 d-block">Lihat data</a>
  </div>
</div>
</div>
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Pengumuman Terbaru</h3>
                  </div>
                  <div class="card-body">
                    <?php
                    foreach ($info as $i) {
                      echo "<p><b>$i[judul]</b><br><small>$i[waktu]</small><br>$i[isipengumuman]</p><hr>";
                    }
                    if(count($info)==0){
                      echo "Belum ada pengumuman.";
                    }
                    ?>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
        <!--end::App Content-->
      </main>