<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Botón para abrir modal -->
<!-- Button trigger modal -->
<button class="btn btn-primary" onclick="Incluir()" data-bs-toggle="modal" data-bs-target="#modalroles">
 Nuevo Rol
 </button>
 <!-- Modal -->
 <div class="modal fade" id="modalroles" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
     <div class="modal-dialog">
         <div class="modal-content">
             <div class="modal-header headerRegister">
                 <h5 class="modal-title" id="modalTitle">Nuevo Rol</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                 <!--begin::Quick Example-->
                 <form class="form-horizontal" id="formroles" enctype="multipart/form-data">
                     <div class="mb-3">
                         <label for="nombre" class="form-label">Nombre</label>
                         <input type="text" class="form-control" id="nombre" name="nombre"
                             placeholder="Nombre de rol" required />
                     </div>
                     <div class="mb-3">
                         <label for="descripcion" class="form-label">Descripcion</label>
                         <input type="text" class="form-control" id="descripcion" name="descripcion"
                             placeholder=" Descripcion de rol" required />
                     </div>
                   <div class="mb-3">
    <label class="form-label">Permisos</label><br>

    <input type="checkbox" id="txtAcceso1" name="txtAcceso1" value="1">
    <label for="txtAcceso1">Acceso de usuarios</label><br>

    <input type="checkbox" id="txtAcceso2" name="txtAcceso2" value="1">
    <label for="txtAcceso2">Productos</label><br>

    <input type="checkbox" id="txtAcceso3" name="txtAcceso3" value="1">
    <label for="txtAcceso3">Dashboard</label><br>

    <input type="checkbox" id="txtAcceso4" name="txtAcceso4" value="1">
    <label for="txtAcceso4">Categorias</label>
</div>
                     <div class="mb-3">
                         <label for="fecha" class="form-label">Fecha</label>
                         <input type="text" class="form-control" id="fecha" name="fecha"
                             placeholder="<?php echo date("d-m-y"); ?>" disabled />
                     </div>
                     <div class="mb-3">
                         <label class="control-label">Estatus</label>
                         <select class="form-control" id="status" name="status">
                             <option value="1">Activo</option>
                             <option value="2">Inactivo</option>
                         </select>
                     </div>
                     <div class="input-group mb-3">
                         <input type="file" class="form-control" id="inputGroupFile02" name="imagen" required />
                     </div>
                     <!--end::Body-->
                     <!--begin::Footer-->
                     <button type="submit" class="btn btn-primary">Submit</button>
                     <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                     <!--end::Footer-->
                 </form>
                 <!--end::Quick Example-->
             </div>
         </div>
     </div>
 </div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>