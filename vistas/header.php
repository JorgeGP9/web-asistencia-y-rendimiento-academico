<?php 
if (strlen(session_id()) < 1) 
    session_start();

// Determinar la imagen del usuario
$usuario_img = !empty($_SESSION['imagen']) ? $_SESSION['imagen'] : 'imagen.jpg';
$path_img = "../files/usuarios/".$usuario_img;

// Verificar que el archivo exista, si no usar imagen por defecto
if(!file_exists($path_img)){
    $usuario_img = "imagen.jpg";
}

// Obtener el nombre del grupo si existe
$nombre_grupo = isset($_GET['idgrupo']) ? "GRUPO " . $_GET['idgrupo'] : '';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>| Colegio Jose Antonio Encinas |</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    
    <!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="../public/css/bootstrap.min.css">
    <link rel="stylesheet" href="../public/css/font-awesome.css">
    <link rel="stylesheet" href="../public/css/AdminLTE.min.css">
    <link rel="stylesheet" href="../public/css/_all-skins.min.css">
    <link rel="apple-touch-icon" href="../public/img/apple-touch-icon.png">
    <link rel="shortcut icon" href="../public/img/favicon.ico">

    <!-- DATATABLES (CDN) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="../public/css/bootstrap-select.min.css">

    <!-- DataTables y Buttons JS (CDN) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
</head>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

    <!-- INPUT HIDDEN PARA NOMBRE DEL GRUPO -->
    <input type="hidden" id="nombre_grupo" value="<?php echo $nombre_grupo; ?>">

    <!-- HEADER -->
    <header class="main-header">
        <!-- Logo -->
        <a href="escritorio.php" class="logo">
            <span class="logo-mini">
                <img src="../files/usuarios/logojpge.jpg" alt="Logo" style="width:40px; height:40px;">
            </span>
            <span class="logo-lg">
                <img src="../files/usuarios/logo.jpg" alt="Logo Colegio" style="height:40px; vertical-align:middle; margin-right:5px;">
                <b>I.E.</b> JOSE ANTONIO ENCINAS
            </span>
        </a>

        <!-- Navbar -->
        <nav class="navbar navbar-static-top">
            <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
                <span class="sr-only">Navegación</span>
            </a>

            <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                    <!-- User Account -->
                    <li class="dropdown user user-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <img src="../files/usuarios/<?php echo $usuario_img; ?>" class="user-image" alt="User Image">
                            <span class="hidden-xs"><?php echo isset($_SESSION['nombre']) ? $_SESSION['nombre'] : "Usuario"; ?></span>
                        </a>
                        <ul class="dropdown-menu">
                            <!-- User image -->
                            <li class="user-header">
                                <img src="../files/usuarios/<?php echo $usuario_img; ?>" class="img-circle" alt="User Image">
                                <p>
                                    <?php 
                                        echo (isset($_SESSION['nombre']) ? $_SESSION['nombre'] : "Usuario") . ' ' . 
                                             (isset($_SESSION['cargo']) ? $_SESSION['cargo'] : "");
                                    ?>
                                </p>
                            </li>
                            <!-- Footer -->
                            <li class="user-footer">
                                <div class="pull-left">
                                    <a href="#" class="btn btn-default btn-flat">Perfil</a>
                                </div>
                                <div class="pull-right">
                                    <a href="../ajax/usuario.php?op=salir" class="btn btn-default btn-flat">Salir</a>
                                </div>
                            </li>
                        </ul>
                    </li> 
                </ul>
            </div>
        </nav>
    </header>

    <!-- SIDEBAR -->
    <aside class="main-sidebar">
        <section class="sidebar">
            <div class="text-center" style="padding:10px;">
                <img src="../files/usuarios/logo.jpg" alt="Logo Colegio" style="width:120px; height:auto;">
            </div>

            <ul class="sidebar-menu" data-widget="tree">
                <br>
                <?php if(isset($_SESSION['escritorio']) && $_SESSION['escritorio']==1) { ?>
                    <li><a href="escritorio.php"><i class="fa fa-dashboard"></i> <span>Escritorio</span></a></li>
                <?php } ?>

                <?php if(isset($_SESSION['grupos']) && $_SESSION['grupos']==1) { ?>
                    <li class="treeview">
                        <a href="#"><i class="fa fa-shopping-cart"></i> <span>Grupos</span>
                            <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="grupos.php"><i class="fa fa-circle-o"></i> Grupos</a></li>
                        </ul>
                    </li>
                <?php } ?>

                <?php if(isset($_GET["idgrupo"])): ?>
                    <li class="treeview">
                        <a href="#"><i class="fa fa-check"></i> <span>Asistencia</span>
                            <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="asistencia.php?idgrupo=<?php echo $_GET["idgrupo"]; ?>"><i class="fa fa-circle-o"></i> Agregar</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </section>
    </aside>
