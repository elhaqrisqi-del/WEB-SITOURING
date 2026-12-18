<?php
$data=$db->sql("select * from pengumuman order by waktu desc");
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Pengumuman</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pengumuman</li>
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
<?php
foreach ($data as $d) {
  echo "<div class='card'><div class='card-header'><h3 class='card-title'>$d[judul]</h3>
  <div class='card-tools'><small>$d[waktu]</small></div></div>
  <div class='card-body'>$d[isipengumuman]</div></div>";
}
if(count($data)==0){
  echo "Belum ada pengumuman.";
}
?>
              </div>
            </div>
          </div>
        </div>
        <!--end::App Content-->
      </main>