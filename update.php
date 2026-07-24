<?php
include "conexion.php";
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit;
}

if (!validateCSRFToken()) {
    die("Token CSRF invalido.");
}

if (isset($_POST['updatedata'])) {   
    $id = validate_input($_POST['up_id'], 'int');
    $codi = validate_input($_POST['update_id']);
    $nameI = validate_input($_POST['nombreI']);
    $marc = validate_input($_POST['marca']);
    $model_i = validate_input($_POST['model']);
    $cant = validate_input($_POST['cantidad'], 'int');
    $encarg = validate_input($_POST['encar']);
    $detal = validate_input($_POST['detalle'], 'string', 500);
    $direc = validate_input($_POST['direc']);
    $depar = validate_input($_POST['depart']);
    $offi = validate_input($_POST['offi']);
    $obser = validate_input($_POST['observacion'], 'string', 500);
    if ($id === false || $codi === false || $nameI === false || $marc === false || $model_i === false || $cant === false || $encarg === false) { die("Datos invalidos."); }

    $stmt = $conn->prepare("UPDATE `insumo` SET `cod`=?,`nombre_insu`=?,`marca`=?, `modelo`=?,`cantidad`=?,`encargado`=?,`detalle`=?,`nombre_direc`=?,`nombre_depar`=?,`nombre_ofic`=?, `observacion`=? WHERE `id`=?");
    $stmt->bind_param("ssssisssssi", $codi, $nameI, $marc, $model_i, $cant, $encarg, $detal, $direc, $depar, $offi, $obser, $id);
    $query_run = $stmt->execute();

    if ($query_run) {
        header("Location:insumos.php");
        exit;
    } else {
        echo '<script>alert("Data Not Updated");</script>';
    }

} elseif (isset($_POST['updateUser'])) {
    $id = validate_input($_POST['update_id'], 'int');
    $pass = $_POST['passwordU'];
    if ($id === false) { die("Datos invalidos."); }
   
    $stmt = $conn->prepare("SELECT `password` FROM `usuarios` WHERE `id`=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $passB = $row['password'];

    if (password_verify($pass, $passB)) {
        $userU = validate_input($_POST['usuarioU']);
        $nameU = validate_input($_POST['nombreU']);
        $tipoU = validate_input($_POST['tipo_usuarioU'], 'int');
        if ($userU === false || $nameU === false || $tipoU === false) { die("Datos invalidos."); }

        $stmt = $conn->prepare("UPDATE `usuarios` SET `usuario`=?,`nombre`=?,`tipo_usuario`=? WHERE `id`=?");
        $stmt->bind_param("sssi", $userU, $nameU, $tipoU, $id);
        $query_run = $stmt->execute();

        if ($query_run) {
            header("Location:users.php");
            exit;
        } else {
            echo '<script>alert("Data Not Updated");</script>';
        }
    } else {
        $userU = validate_input($_POST['usuarioU']);
        $nameU = validate_input($_POST['nombreU']);
        $password = $_POST['passwordU'];
        $pass_encry = password_hash($password, PASSWORD_DEFAULT);
        $tipoU = validate_input($_POST['tipo_usuarioU'], 'int');
        if ($userU === false || $nameU === false || $tipoU === false) { die("Datos invalidos."); }

        $stmt = $conn->prepare("UPDATE `usuarios` SET `usuario`=?,`password`=?,`nombre`=?,`tipo_usuario`=? WHERE `id`=?");
        $stmt->bind_param("ssssi", $userU, $pass_encry, $nameU, $tipoU, $id);
        $query_run = $stmt->execute();

        if ($query_run) {
            header("Location:users.php");
            exit;
        } else {
            echo '<script>alert("Data Not Updated");</script>';
        }
    }
}
?>
