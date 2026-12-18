<?php
$uid=$_SESSION['id'];
$akun=$db->get("users",['id'=>$uid]);

// simpan profil
if($_POST['csimpan']){
  $db->save("users",[
    'nama'=>$_POST['tnama'],
    'nohp'=>$_POST['thp'],
    'alamat'=>$_POST['talamat']
  ],['id'=>$uid]);
  $_SESSION['nama']=$_POST['tnama'];
  echo "<script>alert('Profil berhasil disimpan');window.location.assign('./?page=profil');</script>";
}

// ganti password
if($_POST['cpassword']){
  if(md5($_POST['tlama'])!=$akun['pass']){
    echo "<script>alert('Password lama salah');</script>";
  }elseif($_POST['tbaru']!=$_POST['tbaru2']){
    echo "<script>alert('Konfirmasi password baru tidak sama');</script>";
  }else{
    $db->save("users",['pass'=>md5($_POST['tbaru'])],['id'=>$uid]);
    echo "<script>alert('Password berhasil diganti');window.location.assign('./?page=profil');</script>";
  }
}
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Profil Saya</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profil</li>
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
                    <h3 class="card-title">Data Profil</h3>
                  </div>
                  <div class="card-body">
                    <form method="post" action="#">
                      <table>
                        <tr><td>Username</td><td>
                          <input type="text" class="form-control" value="<?=$akun['user']?>" disabled>
                        </td></tr>
                        <tr><td>Nama Lengkap</td><td>
                          <input type="text" name="tnama" class="form-control" required value="<?=$akun['nama']?>">
                        </td></tr>
                        <tr><td>No. HP</td><td>
                          <input type="text" name="thp" class="form-control" value="<?=$akun['nohp']?>">
                        </td></tr>
                        <tr><td>Alamat</td><td>
                          <textarea class="form-control" name="talamat"><?=$akun['alamat']?></textarea>
                        </td></tr>
                        <tr><td></td><td>
                          <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
                        </td></tr>
                      </table>
                    </form>
                  </div>
                </div>
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Ganti Password</h3>
                  </div>
                  <div class="card-body">
                    <form method="post" action="#">
                      <table>
                        <tr><td>Password Lama</td><td>
                          <input type="password" name="tlama" class="form-control" required>
                        </td></tr>
                        <tr><td>Password Baru</td><td>
                          <input type="password" name="tbaru" class="form-control" required>
                        </td></tr>
                        <tr><td>Ulangi Password Baru</td><td>
                          <input type="password" name="tbaru2" class="form-control" required>
                        </td></tr>
                        <tr><td></td><td>
                          <input type="submit" name="cpassword" value="Ganti Password" class="btn btn-warning">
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