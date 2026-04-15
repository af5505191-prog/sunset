<?php
require_once('../../tools/mypathdb.php');
$sql = "SELECT * FROM categorias ORDER BY id DESC";
$resultado = mysqli_query($conn, $sql);
?>
<div class="card-body">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th style="width: 10px">#</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Imagen</th>
                <th>Fecha</th>
                <th style="width: 120px">Estatus</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $contador = 1;
            while ($row = mysqli_fetch_assoc($resultado)) { 
            ?>
            <tr class="align-middle">
                <td><?php echo $contador++; ?></td>
                <td><?php echo $row['nombre']; ?></td>
                <td><?php echo $row['descripcion']; ?></td>
                <td>
    <?php if (!empty($row['imagen'])) { 
        $datos = $row['imagen'];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $tipoMime = $finfo->buffer($datos);
        $base64 = base64_encode($datos);
    ?>
        <img src="data:<?php echo $tipoMime; ?>;base64,<?php echo $base64; ?>" width="50" height="50" style="object-fit: cover; border-radius: 5px;">
    <?php } else { ?>
        <span class="badge text-bg-secondary">Sin imagen</span>
    <?php } ?>
</td>
                <td><?php echo $row['fecha']; ?></td>
                <td>
                    <?php if ($row['status'] == 1) { ?>
                    <span class="badge text-bg-success">Activo</span>
                    <?php } else { ?>
                    <span class="badge text-bg-danger">Inactivo</span>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</div>
<?php mysqli_close($conn); ?>