<script>
function konfirmasi(id) {
  if(confirm("Apakah data akan dihapus?")==true){
    window.location.assign("./?page=hapus-dokumentasi&id="+id);
  }
}
</script>

<?php
$ftouring=(int)$_POST['ttouring'];
$syarat="";
if($ftouring>0){
  $syarat="where d.id_touring=$ftouring";
}
$data=$db->sql("select d.*, t.nama as namatouring from dokumentasi d join touring t on t.id=d.id_touring $syarat order by d.waktu desc");
$daftar=$db->sql("select id, nama from touring order by tanggal desc");
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Dokumentasi Touring</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dokumentasi</li>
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
                    <h3 class="card-title">Foto Dokumentasi</h3>
                  </div>
                  <div class="card-body">
                    <form method="post" action="#">
                    <table>
                      <tr><td><a href="./?page=tambah-dokumentasi" class="btn btn-success btn-xs">Upload Foto</a></td>
                        <td>
                          <select name="ttouring" class="form-control">
                            <option value="0">Semua touring</option>
                            <?php foreach ($daftar as $t) { ?>
                            <option value="<?=$t['id']?>" <?php if($ftouring==$t['id']){echo 'selected';}?>><?=$t['nama']?></option>
                            <?php } ?>
                          </select></td><td>
                          <input type="submit" name="ccari" value="Filter">
                        </td></tr>
                    </table>
                    </form>
                    <br>
                    <div class="row">
                    <?php
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      echo "<div class='col-md-3'><div class='card'>
                      <a href='../uploads/dokumentasi/$d[foto]' target='_blank'><img src='../uploads/dokumentasi/$d[foto]' class='card-img-top' style='height:180px;object-fit:cover'></a>
                      <div class='card-body'><b>$d[judul]</b><br><small>$d[namatouring]</small><br>
                      <a href='javascript:konfirmasi($d[id])' class='btn btn-danger btn-sm'>Hapus</a></div></div></div>";
                    }
                    if($n==0){
                      echo "<div class='col-12'>Belum ada foto dokumentasi.</div>";
                    }
                    ?>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
        <!--end::App Content-->
      </main>