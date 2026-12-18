<script>
function konfirmasi(id) {
  if(confirm("Apakah data akan dihapus?")==true){
    window.location.assign("./?page=hapus-touring&id="+id);
  }
}
</script>

<?php
$tcari=$_POST['tcari'];
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Data Kegiatan Touring</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Touring</li>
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
                    <form method="post" action="#">
                    <table>
                      <tr><td><a href="./?page=tambah-touring" class="btn btn-success btn-xs">Tambah</a></td>
                        <td><input type="text" name="tcari" class="form-control" value="<?=$tcari?>"></td><td>
                          <input type="submit" name="ccari" value="Cari">
                        </td></tr>
                    </table>
                    </form>

                    <table class='table table-striped table-hover'>
                    <tr><th>No</th><th>Nama Touring</th><th>Tanggal</th><th>Tujuan</th><th>Peserta</th><th>Status</th><th>Opsi</th></tr>
                    <?php
                    if(empty($tcari)){
                      $data=$db->sql("select * from touring order by tanggal desc");
                    }else{
                      $cari=addslashes($tcari);
                      $data=$db->sql("select * from touring where nama like '%$cari%' or tujuan like '%$cari%' order by tanggal desc");
                    }
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      $j=$db->sql("select count(*) as jml from pendaftaran where id_touring=$d[id] and status<>'ditolak'");
                      $terisi=$j[0]['jml'];
                      $tgl=date('d-m-Y',strtotime($d['tanggal']));
                      echo"<tr><td>$n</td><td>$d[nama]</td><td>$tgl</td><td>$d[tujuan]</td><td>$terisi / $d[kuota]</td><td>$d[status]</td><td>
                      <a href='./?page=detail-touring&id=$d[id]' class='btn btn-info'>Detail</a>
                      <a href='./?page=edit-touring&id=$d[id]' class='btn btn-warning'>Edit</a>
                      <a href='javascript:konfirmasi($d[id])' class='btn btn-danger'>Hapus</a></td></tr>";
                    }
                    if($n==0){
                      echo "<tr><td colspan='7' align='center'>Tidak ditemukan data berdasarkan kata kunci <font color='red'>$tcari</font></td></tr>";
                    }else{
                      if(!empty($tcari)){
                      echo "<tr><td colspan='7' align='center'> Ditemukan <font color='green'>$n</font> data berdasarkan kata kunci <font color='green'>$tcari</font></td></tr>";
                      }else{
                        echo "<tr><td colspan='7' align='center'> Ditampilkan <font color='green'>$n</font> data.</td></tr>";
                      }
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