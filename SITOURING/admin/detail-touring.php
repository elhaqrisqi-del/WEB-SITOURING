<?php
$id=(int)$_GET['id'];
$t=$db->get("touring",['id'=>$id]);
$peserta=$db->sql("select p.*, u.nama as namauser, u.nohp from pendaftaran p join users u on u.id=p.id_user where p.id_touring=$id order by p.tanggal");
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
                      <tr><td>Kuota</td><td><?=$t['kuota']?> peserta</td></tr>
                      <tr><td>Status</td><td><?=$t['status']?></td></tr>
                    </table>
                    <?php if(!empty($t['linkmaps'])){ ?>
                    <a href="<?=$t['linkmaps']?>" target="_blank" class="btn btn-danger">Buka Google Maps</a>
                    <?php } ?>
                    <a href="./?page=touring" class="btn btn-secondary">Kembali</a>
                  </div>
                </div>
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Peserta Mendaftar</h3>
                  </div>
                  <div class="card-body">
                    <table class='table table-striped table-hover'>
                    <tr><th>No</th><th>Nama</th><th>No. HP</th><th>Tanggal Daftar</th><th>Status</th></tr>
                    <?php
                    $n=0;
                    foreach ($peserta as $p) {
                      $n++;
                      echo "<tr><td>$n</td><td>$p[namauser]</td><td>$p[nohp]</td><td>$p[tanggal]</td><td>$p[status]</td></tr>";
                    }
                    if($n==0){
                      echo "<tr><td colspan='5' align='center'>Belum ada peserta.</td></tr>";
                    }
                    ?>
                    </table>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
        <!--end::App Content-->
      </main>