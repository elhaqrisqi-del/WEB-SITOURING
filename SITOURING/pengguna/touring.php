<?php
$uid=$_SESSION['id'];
$data=$db->sql("select * from touring order by tanggal desc");
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Daftar Touring</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Daftar Touring</li>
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
                    <h3 class="card-title">Daftar Kegiatan Touring</h3>
                  </div>
                  <div class="card-body">
                    <table class='table table-striped table-hover'>
                    <tr><th>No</th><th>Nama Touring</th><th>Tanggal</th><th>Tujuan</th><th>Peserta</th><th>Status</th><th>Status Saya</th><th>Opsi</th></tr>
                    <?php
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      $j=$db->sql("select count(*) as jml from pendaftaran where id_touring=$d[id] and status<>'ditolak'");
                      $terisi=$j[0]['jml'];
                      $saya=$db->get("pendaftaran",['id_user'=>$uid,'id_touring'=>$d['id']]);
                      $ssaya="Belum daftar";
                      if($saya){
                        $ssaya=$saya['status'];
                      }
                      $tgl=date('d-m-Y',strtotime($d['tanggal']));
                      echo"<tr><td>$n</td><td>$d[nama]</td><td>$tgl</td><td>$d[tujuan]</td><td>$terisi / $d[kuota]</td><td>$d[status]</td><td>$ssaya</td><td>
                      <a href='./?page=detail-touring&id=$d[id]' class='btn btn-info'>Detail</a></td></tr>";
                    }
                    if($n==0){
                      echo "<tr><td colspan='8' align='center'>Belum ada kegiatan touring.</td></tr>";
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