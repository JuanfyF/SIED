<?php 

include 'conexion.php';
if (isset($_GET['deleteid'])) {
    $id=$_GET['delete_id'];

    $sql= "delete from insumo where id=$id";
    $result= mysqli_query($conn, $sql);
    if ($result) {
        header('Location:insumos.php');
    }else {
        echo "error";
    }
}elseif (isset($_GET['deleteidU'])) {
    $id=$_GET['delete_id'];

    $sql= "delete from usuarios where id=$id";
    $result= mysqli_query($conn, $sql);
    if ($result) {
        header('Location:users.php');
    }else {
        echo "error";
    }
}

?>


