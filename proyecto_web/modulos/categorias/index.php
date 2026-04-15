<!doctype html>
<html lang="en">
  <!--begin::Head-->
    <?php
    include_once "../../tools/header.php";?>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="sidebar-expand-lg sidebar-open bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
     <?php
    include_once "../../tools/header.php";
    include_once "../../tools/navbar.php";
    include_once "../../tools/sidebar.php";
    $page_title = "Categorias";?>

      <!--end::Sidebar-->
      <!--begin::App Main-->
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6"><h3 class="mb-0">Ventas en Linea <?php echo $page_title; ?></h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                  <li class="breadcrumb-item active" aria-current="page"><?php echo $page_title; ?></li>
                </ol>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-12">
                <!-- Default box -->

                <div class="card mb-4">
                  <div class="card-header"><h3 class="card-title"><?php include_once('categoriasmodal.php');?></h3></div>

                  <!-- /.card-body -->
                </div>
</div>
<?php include_once('categoriastabla.php');?>
<!-- Modal -->
                  <!-- /.card-body -->
                </div>
                <!-- /.card -->
              </div>
            </div>
            <!--end::Row-->
          </div>
        </div>
        <!--end::App Content-->
      </main>
      <!--end::App Main-->
      <!--begin::Footer-->
<?php
include_once "../../tools/footer.php";?>
<script srt="categoriasfunciones.js"></script>