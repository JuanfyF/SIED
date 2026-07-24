<?php 
    include "conexion.php";
    session_start();

    if (!validateCSRFToken()) {
        die("Token CSRF invalido.");
    }

    if (isset($_POST['insertdata'])) {
        $name = validate_input($_POST['nameDireccion']);
        if ($name === false) { die("Datos invalidos."); }
        $stmt = $conn->prepare("INSERT INTO `direccion`(`nombre_direc`) VALUES (?)");
        $stmt->bind_param("s", $name);
        $resultado = $stmt->execute();
        
        if ($resultado) {
            header('Location: principal.php');
            exit;
        } else {
            echo '<script>alert("Data not saved");</script>';
        }
    
    } elseif (isset($_POST['insertUser'])) {
        $user = validate_input($_POST['usuario']);
        $password = $_POST['password'];
        $pass_encry = password_hash($password, PASSWORD_DEFAULT);
        $nombre = validate_input($_POST['nombre']);
        $tipousuario = validate_input($_POST['tipo_usuario'], 'int');
        if ($user === false || $nombre === false || $tipousuario === false) { die("Datos invalidos."); }

        $stmt = $conn->prepare("INSERT INTO `usuarios`(`id`,`usuario`, `password`, `nombre`, `tipo_usuario`) VALUES (NULL,?,?,?,?)");
        $stmt->bind_param("sssi", $user, $pass_encry, $nombre, $tipousuario);
        $resultado = $stmt->execute();
        
        if ($resultado) {
            header('Location: users.php');
            exit;
        } else {
            echo '<script>alert("Data not saved");</script>';
        }

    } elseif (isset($_POST['insertDepar'])) {
        $nameDi = validate_input($_POST['nameDirec']);
        $nameDe = validate_input($_POST['nameDepar']);
        if ($nameDi === false || $nameDe === false) { die("Datos invalidos."); }

        $stmt = $conn->prepare("INSERT INTO `departamento`(`nombre_direc`, `nombre_depar`) VALUES (?,?)");
        $stmt->bind_param("ss", $nameDi, $nameDe);
        $resultado = $stmt->execute();
    
        if ($resultado) {
            header('Location: principal.php');
            exit;
        } else {
            echo '<script>alert("Data not saved");</script>';
        }

    } elseif (isset($_POST['insertOffi'])) {
        $nameOff = validate_input($_POST['nameOffi']);
        $nameDep = validate_input($_POST['nameDepart']);
        if ($nameOff === false || $nameDep === false) { die("Datos invalidos."); }

        $stmt = $conn->prepare("INSERT INTO `oficina`(`nombre_ofic`, `nombre_depar`) VALUES (?,?)");
        $stmt->bind_param("ss", $nameOff, $nameDep);
        $resultado = $stmt->execute();
    
        if ($resultado) {
            header('Location: principal.php');
            exit;
        } else {
            echo '<script>alert("Data not saved");</script>';
        }

    } elseif (isset($_POST['insertInsu'])) {
        $cod_i = validate_input($_POST['cod']);
        $encargado = validate_input($_POST['encar']);
        $nombreIn = validate_input($_POST['nombreI']);
        $marca = validate_input($_POST['marca']);
        $model_i = validate_input($_POST['modelo']);
        $cantidad = validate_input($_POST['cantidad'], 'int');
        $detalle = validate_input($_POST['detalle'], 'string', 500);
        $obser = validate_input($_POST['obser'], 'string', 500);
        $namedepar = validate_input($_POST['depart']);
        $namedirec = validate_input($_POST['direc']);
        $nameOffi = validate_input($_POST['offi']);
        if ($cod_i === false || $encargado === false || $nombreIn === false || $marca === false || $model_i === false || $cantidad === false) { die("Datos invalidos."); }

        $stmt = $conn->prepare("INSERT INTO `insumo`(`id`, `cod`, `nombre_insu`, `marca`, `modelo`, `cantidad`, `encargado`, `detalle`, `nombre_direc`, `nombre_depar`, `nombre_ofic`, `observacion`, `fecha`) VALUES (NULL,?,?,?,?,?,?,?,?,?,?,?,NOW())");
        $stmt->bind_param("sssssissssss", $cod_i, $nombreIn, $marca, $model_i, $cantidad, $encargado, $detalle, $namedirec, $namedepar, $nameOffi, $obser);
        $resultado = $stmt->execute();

        if ($resultado) {
            header('Location: insumos.php');
            exit;
        } else {
            echo '<script>alert("Data not saved");</script>';
        }
    }
?>
