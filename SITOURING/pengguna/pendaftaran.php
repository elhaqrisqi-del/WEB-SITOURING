<script>
function konfirmasi(id) {
  if(confirm("Batalkan pendaftaran ini?")==true){
    window.location.assign("./?page=batal-pendaftaran&id="+id);
  }
}
</script>

<?php
$uid=$_SESSION['id'];
$data=$db->sql("select p.*, t.nama as namatouring, t.tanggal as tgltouring, t.jam from pendaftaran p join touring t on t.id=p.id_touring where p.id_user=$uid order by p.tanggal desc");
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Pendaftaran Saya</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pendaftaran</li>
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
                    <h3 class="card-title">Riwayat Pendaftaran</h3>
                  </div>
                  <div class="card-body">
                    <table class='table table-striped table-hover'>
                    <tr><th>No</th><th>Touring</th><th>Tanggal Touring</th><th>Tanggal Daftar</th><th>Status</th><th>Opsi</th></tr>
                    <?php
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      $tgl=date('d-m-Y',strtotime($d['tgltouring']));
                      echo"<tr><td>$n</td><td>$d[namatouring]</td><td>$tgl</td><td>$d[tanggal]</td><td>$d[status]</td><td>
                      <a href='./?page=detail-touring&id=$d[id_touring]' class='btn btn-info'>Detail</a> ";
                      if($d['status']=="menunggu"){
                        echo "<a href='javascript:konfirmasi($d[id])' class='btn btn-danger'>Batal</a>";
                      }
                      echo "</td></tr>";
                    }
                    if($n==0){
                      echo "<tr><td colspan='6' align='center'>Anda belum mendaftar touring apa pun.</td></tr>";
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