<?php
require_once('../../tools/mypathdb.php'); 
$option = $_GET['option'];
if ($option == "incluir") { 
    $nombre      = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $status     = $_POST['status'];
    // Validar nombre (solo letras y espacios)
    $validanombre = preg_match('/^[a-zA-ZñÑáéíóúü ]+$/', $nombre);
    if ($validanombre == 0) { 
        $data = array("error" => '3');
        die(json_encode($data));
    }
    // Validar campos vacíos
    if (empty($nombre) OR empty($descripcion) OR empty($status)) {
        $data = array("error" => '2');
        die(json_encode($data));
    }
  // ==============================
    // PROCESAR IMAGEN
    // ==============================
    $nombreImagen = ""; 
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        
        $binarios = file_get_contents($_FILES['imagen']['tmp_name']);
        
        
        $nombreImagen = mysqli_real_escape_string($conn, $binarios);
    }
$verificar = "SELECT id FROM categorias WHERE nombre='$nombre' LIMIT 1";
$resultado = mysqli_query($conn, $verificar);

if (mysqli_num_rows($resultado) > 0) {
    $data = array("error" => '1');
    die(json_encode($data));
}

    
    // ==============================
    // INSERT
    // ==============================
    $sql = "INSERT INTO `categorias`
            (`id`, `nombre`, `descripcion`, `fecha`, `imagen`, `status`)
            VALUES
            (NULL, '$nombre', '$descripcion', NOW(), '$nombreImagen', '$status')";
    if (mysqli_query($conn, $sql)) {
        mysqli_close($conn);
        $data = array("exito" => '1');
        die(json_encode($data));
    } else {
        $data = array("error" => '1');
        die(json_encode($data));

    }
}
?>