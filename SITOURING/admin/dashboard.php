<?php
$jtouring=count($db->show("touring"));
$jmenunggu=$db->countWhere("pendaftaran",['status'=>'menunggu']);
$jditerima=$db->countWhere("pendaftaran",['status'=>'diterima']);
$jpengguna=$db->countWhere("users",['role'=>'pengguna']);
$jdok=count($db->show("dokumentasi"));
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Selamat Datang Admin...</h1>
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
    <div class="inner"><h3><?=$jtouring?></h3><p>Kegiatan Touring</p></div>
    <a href="./?page=touring" class="small-box-footer link-light link-underline-opacity-0 p-2 d-block">Lihat data</a>
  </div>
</div>
<div class="col-lg-3 col-6">
  <div class="small-box text-bg-warning">
    <div class="inner"><h3><?=$jmenunggu?></h3><p>Menunggu Verifikasi</p></div>
    <a href="./?page=pendaftaran&status=menunggu" class="small-box-footer link-light link-underline-opacity-0 p-2 d-block">Lihat data</a>
  </div>
</div>
<div class="col-lg-3 col-6">
  <div class="small-box text-bg-success">
    <div class="inner"><h3><?=$jditerima?></h3><p>Peserta Diterima</p></div>
    <a href="./?page=pendaftaran&status=diterima" class="small-box-footer link-light link-underline-opacity-0 p-2 d-block">Lihat data</a>
  </div>
</div>
<div class="col-lg-3 col-6">
  <div class="small-box text-bg-danger">
    <div class="inner"><h3><?=$jpengguna?></h3><p>Pengguna Terdaftar</p></div>
    <a href="./?page=pengguna" class="small-box-footer link-light link-underline-opacity-0 p-2 d-block">Lihat data</a>
  </div>
</div>
</div>
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">SITOURING</h3>
                  </div>
                  <div class="card-body">
Sistem Informasi Manajemen Kegiatan Touring.<br>
Total foto dokumentasi: <b><?=$jdok?></b>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
        <!--end::App Content-->
      </main>