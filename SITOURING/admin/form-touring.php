<?php

$id=$_GET['id'];
if(!empty($id)){
  $data=$db->get("touring",['id'=>$id]);
}else{
  $data['kuota']=20;
  $data['status']='dibuka';
}

if($_POST['csimpan']){
  $isi=[
    'nama'=>$_POST['tnama'],
    'deskripsi'=>$_POST['tdeskripsi'],
    'tanggal'=>$_POST['ttanggal'],
    'jam'=>$_POST['tjam'],
    'titikkumpul'=>$_POST['ttitik'],
    'tujuan'=>$_POST['ttujuan'],
    'linkmaps'=>$_POST['tmaps'],
    'kuota'=>$_POST['tkuota'],
    'status'=>$_POST['tstatus']
  ];

  if(empty($id)){
    $db->insert("touring",$isi);
  }else{
    $db->save("touring",$isi,['id'=>$id]);
  }

  echo "<script>window.location.assign('./?page=touring');</script>";
}
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3"><?php echo empty($id)?"Tambah":"Edit";?> Touring</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form Touring</li>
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
                    <h3 class="card-title">Form Kegiatan Touring</h3>
                  </div>
                  <div class="card-body">
                    <form method="post" action="#">
                      <table>
                        <tr><td>Nama Touring</td><td>
                          <input type="text" name="tnama" class="form-control" required value="<?=$data['nama']?>">
                        </td></tr>
                        <tr><td>Deskripsi</td><td>
                          <textarea class="form-control" name="tdeskripsi"><?=$data['deskripsi']?></textarea>
                        </td></tr>
                        <tr><td>Tanggal</td><td>
                          <input type="date" name="ttanggal" class="form-control" required value="<?=$data['tanggal']?>">
                        </td></tr>
                        <tr><td>Jam Berangkat</td><td>
                          <input type="time" name="tjam" class="form-control" required value="<?=$data['jam']?>">
                        </td></tr>
                        <tr><td>Titik Kumpul</td><td>
                          <input type="text" name="ttitik" class="form-control" required value="<?=$data['titikkumpul']?>">
                        </td></tr>
                        <tr><td>Lokasi Tujuan</td><td>
                          <input type="text" name="ttujuan" class="form-control" required value="<?=$data['tujuan']?>">
                        </td></tr>
                        <tr><td>Link Google Maps</td><td>
                          <input type="text" name="tmaps" class="form-control" value="<?=$data['linkmaps']?>">
                        </td></tr>
                        <tr><td>Kuota Peserta</td><td>
                          <input type="number" name="tkuota" class="form-control" required value="<?=$data['kuota']?>">
                        </td></tr>
                        <tr><td>Status</td><td>
                          <select name="tstatus" class="form-control">
                            <option value="dibuka" <?php if($data['status']=='dibuka'){echo 'selected';}?>>Dibuka</option>
                            <option value="ditutup" <?php if($data['status']=='ditutup'){echo 'selected';}?>>Ditutup</option>
                            <option value="selesai" <?php if($data['status']=='selesai'){echo 'selected';}?>>Selesai</option>
                          </select>
                        </td></tr>
                        <tr><td></td><td>
                          <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
                          <a href="./?page=touring" class="btn btn-secondary">Kembali</a>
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