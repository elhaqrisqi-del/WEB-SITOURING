<?php

$id=$_GET['id'];
if(!empty($id)){
  $data=$db->get("users",['id'=>$id]);
}

if($_POST['csimpan']){
  $tuser=$_POST['tuser'];

  $isi=[
    'nama'=>$_POST['tnama'],
    'user'=>$tuser,
    'nohp'=>$_POST['thp'],
    'alamat'=>$_POST['talamat'],
    'role'=>'pengguna'
  ];

  if(empty($id)){
    // tambah baru
    if($db->countWhere("users",['user'=>$tuser])>0){
      echo "<script>alert('Username sudah dipakai');</script>";
    }else{
      $isi['pass']=md5($_POST['tpass']);
      $db->insert("users",$isi);
      echo "<script>window.location.assign('./?page=pengguna');</script>";
    }
  }else{
    // edit, password diganti hanya jika diisi
    if(!empty($_POST['tpass'])){
      $isi['pass']=md5($_POST['tpass']);
    }
    $db->save("users",$isi,['id'=>$id]);
    echo "<script>window.location.assign('./?page=pengguna');</script>";
  }
}
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3"><?php echo empty($id)?"Tambah":"Edit";?> Pengguna</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form Pengguna</li>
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
                    <h3 class="card-title">Form Pengguna</h3>
                  </div>
                  <div class="card-body">
                    <form method="post" action="#">
                      <table>
                        <tr><td>Nama Lengkap</td><td>
                          <input type="text" name="tnama" class="form-control" required value="<?=$data['nama']?>">
                        </td></tr>
                        <tr><td>Username</td><td>
                          <input type="text" name="tuser" class="form-control" required value="<?=$data['user']?>">
                        </td></tr>
                        <tr><td>Password</td><td>
                          <input type="password" name="tpass" class="form-control" <?php if(empty($id)){echo 'required';}?>>
                          <?php if(!empty($id)){echo "<small>Kosongkan jika tidak diganti</small>";}?>
                        </td></tr>
                        <tr><td>No. HP</td><td>
                          <input type="text" name="thp" class="form-control" value="<?=$data['nohp']?>">
                        </td></tr>
                        <tr><td>Alamat</td><td>
                          <textarea class="form-control" name="talamat"><?=$data['alamat']?></textarea>
                        </td></tr>
                        <tr><td></td><td>
                          <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
                          <a href="./?page=pengguna" class="btn btn-secondary">Kembali</a>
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