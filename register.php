<?php 
    include "conexion.php";
    session_start();
    if(isset($_POST['insertdata'])){
        
            $name = $_POST['nameDireccion'];

            $consulta = "INSERT INTO `direccion`(`nombre_direc`) VALUES ('$name')";

            $resultado = mysqli_query($conn, $consulta);
            
            if ($resultado) {
            
                echo '<script> alert("Data saved"); </script>';
                header('Location: ubicacion.php');
            
            }else {
            
                echo '<script> alert("Data not saved"); </script>';
                
            
            }
        
    } elseif (isset($_POST['insertUser'])) {

        $user = $_POST['usuario'];
        $password = $_POST['password'];
        $pass_encry = sha1($password);
        $nombre = $_POST['nombre'];
        $tipousuario = $_POST['tipo_usuario'];

            $consulta= "INSERT INTO `usuarios`(`id`,`usuario`, `password`, `nombre`, `tipo_usuario`) VALUES (NULL,'$user','$pass_encry','$nombre','$tipousuario')";

            $resultado = mysqli_query($conn, $consulta);
            
            if ($resultado) {
                header('Location: users.php');
                echo '<script> alert("Data saved"); </script>';
                
            
            }else {
            
                echo '<script> alert("Data not saved"); </script>';
                
            
            }
    } elseif (isset($_POST['insertDepar'])) {
      
        $nameDi = $_POST['nameDirec'];
        $nameDe = $_POST['nameDepar'];
  
            //$consulta = "INSERT INTO `direccion`(`nombre_direc`) VALUES ('$name')";
  
            $consulta= "INSERT INTO `departamento`(`nombre_direc`, `nombre_depar`) VALUES ('$nameDi','$nameDe')";
            $resultado = mysqli_query($conn, $consulta);
    
            if ($resultado) {
            
                echo '<script> alert("Data saved"); </script>';
                header('Location: ubicacion.php');
  
            
            }else {
            
                echo '<script> alert("Data not saved"); </script>';
                echo "error grave";
                
            }
    } elseif (isset($_POST['insertOffi'])) {
      
        $nameOff = $_POST['nameOffi'];
        $nameDep = $_POST['nameDepart'];
  
            $consulta= "INSERT INTO `oficina`(`nombre_ofic`, `nombre_depar`) VALUES ('$nameOff','$nameDep')";
            $resultado = mysqli_query($conn, $consulta);
    
            if ($resultado) {
            
                echo '<script> alert("Data saved"); </script>';
                header('Location: ubicacion.php');
  
            
            }else {
            
                echo '<script> alert("Data not saved"); </script>';
                echo "error grave";
                
            }
    }elseif (isset($_POST['insertInsu'])) {

        $cod_i = $_POST['cod'];
        $encargado = $_POST['encar'];
        $nombreIn = $_POST['nombreI'];
        $marca = $_POST['marca'];
        $model_i = $_POST['modelo'];
        $cantidad = $_POST['cantidad'];
        $detalle = $_POST['detalle'];
        $obser = $_POST['obser'];
        $namedepar = $_POST['depart'];
        $namedirec = $_POST['direc'];
        $nameOffi = $_POST['offi'];

        $consulta= "INSERT INTO `insumo`(`id`, `cod`, `nombre_insu`, `marca`, `modelo`, `cantidad`, `encargado`, `detalle`, 
        `nombre_direc`, `nombre_depar`, `nombre_ofic`, `observacion`, `fecha`) VALUES (NULL,'$cod_i','$nombreIn','$marca','$model_i',
        '$cantidad','$encargado','$detalle','$namedirec','$namedepar','$nameOffi','$obser',NOW())";

        $resultado = mysqli_query($conn, $consulta);

        if ($resultado) {
        
            echo '<script> alert("Data saved"); </script>';
            header('Location: insumos.php');

        
        }else {
        
            echo '<script> alert("Data not saved"); </script>';
            echo "error grave";
            
        }

    }

?>