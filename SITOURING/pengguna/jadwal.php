<?php
$data=$db->sql("select * from touring where tanggal>=curdate() and status<>'selesai' order by tanggal, jam");
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Jadwal &amp; Rute</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Jadwal</li>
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
                    <h3 class="card-title">Jadwal Keberangkatan Touring</h3>
                  </div>
                  <div class="card-body">
                    <table class='table table-striped table-hover'>
                    <tr><th>No</th><th>Touring</th><th>Tanggal</th><th>Jam</th><th>Titik Kumpul</th><th>Tujuan</th><th>Rute</th></tr>
                    <?php
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      $tgl=date('d-m-Y',strtotime($d['tanggal']));
                      $jam=substr($d['jam'],0,5);
                      $rute="-";
                      if(!empty($d['linkmaps'])){
                        $rute="<a href='$d[linkmaps]' target='_blank' class='btn btn-danger'>Google Maps</a>";
                      }
                      echo"<tr><td>$n</td><td>$d[nama]</td><td>$tgl</td><td>$jam WIB</td><td>$d[titikkumpul]</td><td>$d[tujuan]</td><td>$rute</td></tr>";
                    }
                    if($n==0){
                      echo "<tr><td colspan='7' align='center'>Belum ada jadwal touring.</td></tr>";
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