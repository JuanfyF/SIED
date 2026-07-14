<?php
include "conexion.php";


    if(isset($_POST['updatedata']))
    {   
        $id = $_POST['up_id'];
        $codi = $_POST['update_id'];      
        $nameI = $_POST['nombreI'];
        $marc = $_POST['marca'];
        $model_i = $_POST['model'];
        $cant = $_POST['cantidad'];
        $encarg = $_POST['encar'];
        $detal = $_POST['detalle'];
        $direc = $_POST['direc'];
        $depar = $_POST['depart'];
        $offi = $_POST['offi'];
        $obser = $_POST['observacion'];

        $query = "UPDATE `insumo` SET `cod`='$codi',`nombre_insu`='$nameI',`marca`='$marc', `modelo`='$model_i',`cantidad`='$cant',
        `encargado`='$encarg',`detalle`='$detal',`nombre_direc`='$direc',`nombre_depar`='$depar',
        `nombre_ofic`='$offi', `observacion`='$obser' WHERE `id`=$id ";

        $query_run = mysqli_query($conn, $query);

        if($query_run)
        {
            echo '<script> alert("Actualizado"); </script>';
            header("Location:insumos.php");
            
        }
        else
        {
            echo '<script> alert("Data Not Updated"); </script>';
            echo $query;
            
        }
    }elseif (isset($_POST['updateUser'])) {
       
        $id = $_POST['update_id'];
        $pass = $_POST['passwordU'];
       
        $sql="SELECT `password` FROM `usuarios` WHERE `id`='$id' ";

        $result= mysqli_query($conn,$sql);

        while ($row = mysqli_fetch_array($result)) {
            $passB = $row['password'];
        }

       if ($passB==$pass) {

        $id = $_POST['update_id'];
        $userU = $_POST['usuarioU'];
        $nameU = $_POST['nombreU'];
        $tipoU = $_POST['tipo_usuarioU'];

        $query = "UPDATE `usuarios` SET `usuario`='$userU',
        `nombre`='$nameU',`tipo_usuario`='$tipoU' WHERE `id`='$id' ";
        
        $query_run = mysqli_query($conn, $query);

        if($query_run)
        {
            echo '<script> alert("Data Updated"); </script>';
            header("Location:users.php");
            
        }
        else
        {
            echo '<script> alert("Data Not Updated"); </script>';
        }
       } else {
           
        $id = $_POST['update_id'];
        $userU = $_POST['usuarioU'];
        $nameU = $_POST['nombreU'];

        $password = $_POST['passwordU'];
        $pass_encry = sha1($password);

        $tipoU = $_POST['tipo_usuarioU'];

        $query = "UPDATE `usuarios` SET `usuario`='$userU',`password`='$pass_encry',
        `nombre`='$nameU',`tipo_usuario`='$tipoU' WHERE `id`='$id' ";
        
        $query_run = mysqli_query($conn, $query);

        if($query_run)
        {
            echo '<script> alert("Data Updated"); </script>';
            header("Location:users.php");
            
        }
        else
        {
            echo '<script> alert("Data Not Updated"); </script>';
        }
       }
       
        
    }
?>