<?php

$id=$_GET['id'];
if(!empty($id)){
  $data=$db->get("pengumuman",['id'=>$id]);
}

if($_POST['csimpan']){
  $tjudul=$_POST['tjudul'];
  $tisi=$_POST['tisi'];

  $waktu=date("Y-m-d H:i:s");

  if(empty($id)){
    $db->insert("pengumuman",[
    'judul'=>$tjudul,
    'isipengumuman'=>$tisi,
    'waktu'=>$waktu
    ]);
  }else{
    $db->save("pengumuman",[
    'judul'=>$tjudul,
    'isipengumuman'=>$tisi,
    'waktu'=>$waktu
    ],['id'=>$id]);
  }

  echo "<script>window.location.assign('./?page=pengumuman');</script>";
}
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3"><?php echo empty($id)?"Tambah":"Edit";?> Pengumuman</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form Pengumuman</li>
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
                    <h3 class="card-title">Form Pengumuman</h3>
                  </div>
                  <div class="card-body">
                    <form method="post" action="#">
                      <table>
                        <tr><td>Judul Pengumuman</td><td>
          <input type="text" name="tjudul" class="form-control" required value="<?=$data['judul']?>">
                        </td></tr>
                        <tr><td>Isi Pengumuman</td><td>
                          <textarea class="form-control" name="tisi" required><?=$data['isipengumuman'];?></textarea>
                        </td></tr>
                        <tr><td></td><td>
                          <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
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