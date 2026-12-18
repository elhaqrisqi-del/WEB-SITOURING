<?php
$jenis=$_POST['tjenis'];
if(empty($jenis)){
  $jenis="touring";
}
?>
<style>
@media print {
  .app-sidebar, .app-header, .app-footer, .no-print, .app-content-header { display: none !important; }
  .app-main { margin: 0 !important; }
}
</style>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Laporan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Laporan</li>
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
                    <h3 class="card-title">Cetak Laporan</h3>
                  </div>
                  <div class="card-body">
                    <form method="post" action="./?page=laporan" class="no-print">
                    <table>
                      <tr><td>
                        <select name="tjenis" class="form-control">
                          <option value="touring" <?php if($jenis=='touring'){echo 'selected';}?>>Daftar Kegiatan Touring</option>
                          <option value="peserta" <?php if($jenis=='peserta'){echo 'selected';}?>>Daftar Peserta Touring</option>
                          <option value="rekap" <?php if($jenis=='rekap'){echo 'selected';}?>>Rekap Status Pendaftaran</option>
                        </select></td><td>
                          <input type="submit" name="ccari" value="Tampilkan">
                          <input type="button" value="Cetak" onclick="window.print()">
                        </td></tr>
                    </table>
                    </form>
                    <br>
                    <center><h4>SITOURING</h4></center>

                    <?php if($jenis=="touring"){ ?>
                    <center><b>Laporan Daftar Kegiatan Touring</b></center><br>
                    <table class='table table-bordered'>
                    <tr><th>No</th><th>Nama Touring</th><th>Tanggal</th><th>Jam</th><th>Titik Kumpul</th><th>Tujuan</th><th>Kuota</th><th>Status</th></tr>
                    <?php
                    $data=$db->sql("select * from touring order by tanggal desc");
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      $tgl=date('d-m-Y',strtotime($d['tanggal']));
                      $jam=substr($d['jam'],0,5);
                      echo"<tr><td>$n</td><td>$d[nama]</td><td>$tgl</td><td>$jam</td><td>$d[titikkumpul]</td><td>$d[tujuan]</td><td>$d[kuota]</td><td>$d[status]</td></tr>";
                    }
                    ?>
                    </table>
                    <?php } ?>

                    <?php if($jenis=="peserta"){ ?>
                    <center><b>Laporan Daftar Peserta Touring</b></center><br>
                    <table class='table table-bordered'>
                    <tr><th>No</th><th>Touring</th><th>Nama Peserta</th><th>No. HP</th><th>Tanggal Daftar</th><th>Status</th></tr>
                    <?php
                    $data=$db->sql("select p.*, u.nama as namauser, u.nohp, t.nama as namatouring from pendaftaran p join users u on u.id=p.id_user join touring t on t.id=p.id_touring order by t.tanggal desc, p.tanggal");
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      echo"<tr><td>$n</td><td>$d[namatouring]</td><td>$d[namauser]</td><td>$d[nohp]</td><td>$d[tanggal]</td><td>$d[status]</td></tr>";
                    }
                    ?>
                    </table>
                    <?php } ?>

                    <?php if($jenis=="rekap"){ ?>
                    <center><b>Laporan Rekap Status Pendaftaran</b></center><br>
                    <table class='table table-bordered'>
                    <tr><th>No</th><th>Touring</th><th>Kuota</th><th>Menunggu</th><th>Diterima</th><th>Ditolak</th></tr>
                    <?php
                    $data=$db->sql("select t.nama, t.kuota, ifnull(sum(p.status='menunggu'),0) as menunggu, ifnull(sum(p.status='diterima'),0) as diterima, ifnull(sum(p.status='ditolak'),0) as ditolak from touring t left join pendaftaran p on p.id_touring=t.id group by t.id order by t.tanggal desc");
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      echo"<tr><td>$n</td><td>$d[nama]</td><td>$d[kuota]</td><td>$d[menunggu]</td><td>$d[diterima]</td><td>$d[ditolak]</td></tr>";
                    }
                    ?>
                    </table>
                    <?php } ?>

                    <p>Dicetak pada: <?=date('d-m-Y H:i')?> WIB</p>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
        <!--end::App Content-->
      </main>