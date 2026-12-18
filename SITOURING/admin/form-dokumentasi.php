<?php
$daftar=$db->sql("select id, nama from touring order by tanggal desc");

if($_POST['csimpan']){
  $ttouring=$_POST['ttouring'];
  $tjudul=$_POST['tjudul'];

  $namafile=$_FILES['tfoto']['name'];
  $ext=strtolower(pathinfo($namafile,PATHINFO_EXTENSION));

  if(in_array($ext,['jpg','jpeg','png','gif'])){
    $namabaru=time().".".$ext;
    move_uploaded_file($_FILES['tfoto']['tmp_name'],"../uploads/dokumentasi/".$namabaru);

    $db->insert("dokumentasi",[
    'id_touring'=>$ttouring,
    'judul'=>$tjudul,
    'foto'=>$namabaru,
    'waktu'=>date("Y-m-d H:i:s")
    ]);

    echo "<script>window.location.assign('./?page=dokumentasi');</script>";
  }else{
    echo "<script>alert('File harus berupa gambar (jpg, png, gif)');</script>";
  }
}
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Upload Dokumentasi</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form Dokumentasi</li>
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
                    <h3 class="card-title">Form Dokumentasi</h3>
                  </div>
                  <div class="card-body">
                    <form method="post" action="#" enctype="multipart/form-data">
                      <table>
                        <tr><td>Touring</td><td>
                          <select name="ttouring" class="form-control" required>
                            <?php foreach ($daftar as $t) { ?>
                            <option value="<?=$t['id']?>"><?=$t['nama']?></option>
                            <?php } ?>
                          </select>
                        </td></tr>
                        <tr><td>Judul Foto</td><td>
                          <input type="text" name="tjudul" class="form-control" required>
                        </td></tr>
                        <tr><td>File Foto</td><td>
                          <input type="file" name="tfoto" class="form-control" required>
                        </td></tr>
                        <tr><td></td><td>
                          <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
                          <a href="./?page=dokumentasi" class="btn btn-secondary">Kembali</a>
                        </td></tr>
                      </table>
                    </form>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
        <!--end::App Content-->
      </main>