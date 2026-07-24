<?php 
include 'conexion.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit;
}

if (!validateCSRFToken()) {
    die("Token CSRF invalido.");
}

if (isset($_POST['deleteid'])) {
    $id = $_POST['delete_id'];

    $stmt = $conn->prepare("DELETE FROM insumo WHERE id=?");
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();
    if ($result) {
        header('Location: insumos.php');
        exit;
    } else {
        echo '<script>alert("Error al eliminar");</script>';
    }
} elseif (isset($_POST['deleteidU'])) {
    $id = $_POST['delete_id'];

    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id=?");
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();
    if ($result) {
        header('Location: users.php');
        exit;
    } else {
        echo '<script>alert("Error al eliminar");</script>';
    }
}
?>
