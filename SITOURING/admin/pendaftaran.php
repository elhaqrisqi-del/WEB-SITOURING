<?php
$tstatus=$_POST['tstatus'];
if(empty($tstatus)){
  $tstatus=$_GET['status'];
}
$syarat="";
if(!empty($tstatus)){
  $syarat="where p.status='".addslashes($tstatus)."'";
}
$data=$db->sql("select p.*, u.nama as namauser, u.nohp, t.nama as namatouring from pendaftaran p join users u on u.id=p.id_user join touring t on t.id=p.id_touring $syarat order by p.tanggal desc");
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Pendaftaran Peserta</h1>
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
                    <h3 class="card-title">Data Pendaftaran Peserta</h3>
                  </div>
                  <div class="card-body">
                    <form method="post" action="./?page=pendaftaran">
                    <table>
                      <tr><td>
                        <select name="tstatus" class="form-control">
                          <option value="">Semua status</option>
                          <option value="menunggu" <?php if($tstatus=='menunggu'){echo 'selected';}?>>Menunggu</option>
                          <option value="diterima" <?php if($tstatus=='diterima'){echo 'selected';}?>>Diterima</option>
                          <option value="ditolak" <?php if($tstatus=='ditolak'){echo 'selected';}?>>Ditolak</option>
                        </select></td><td>
                          <input type="submit" name="ccari" value="Filter">
                        </td></tr>
                    </table>
                    </form>

                    <table class='table table-striped table-hover'>
                    <tr><th>No</th><th>Peserta</th><th>No. HP</th><th>Touring</th><th>Tanggal Daftar</th><th>Status</th><th>Opsi</th></tr>
                    <?php
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      echo"<tr><td>$n</td><td>$d[namauser]</td><td>$d[nohp]</td><td>$d[namatouring]</td><td>$d[tanggal]</td><td>$d[status]</td><td>
                      <a href='./?page=ubah-pendaftaran&id=$d[id]&status=diterima' class='btn btn-success'>Terima</a>
                      <a href='./?page=ubah-pendaftaran&id=$d[id]&status=ditolak' class='btn btn-danger'>Tolak</a></td></tr>";
                    }
                    if($n==0){
                      echo "<tr><td colspan='7' align='center'>Tidak ada data pendaftaran.</td></tr>";
                    }else{
                      echo "<tr><td colspan='7' align='center'> Ditampilkan <font color='green'>$n</font> data.</td></tr>";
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