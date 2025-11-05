<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.html");
}else{

 

require 'header.php';
echo '<link rel="stylesheet" href="../public/css/escritorio-grupos.css">';

if ($_SESSION['escritorio']==1) {
$user_id=$_SESSION["idusuario"];
  require_once "../modelos/Consultas.php";
  $consulta = new Consultas();
  $rsptav = $consulta->cantidadalumnos($user_id);
  $regv=$rsptav->fetch_object();
  $totalestudiantes=$regv->total_alumnos;
  $cap_almacen=3000;

 ?>
    <div class="content-wrapper">
    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="row">
        <div class="col-md-12">
      <div class="box">
<div class="panel-body">

<?php 
$rspta=$consulta->cantidadgrupos($user_id);
while ($reg=$rspta->fetch_object()) {
    $idgrupo=$reg->idgrupo;
    $nombre_grupo=$reg->nombre;
  // Elegir ícono y color según el nombre del grupo
  $icon = 'fa-users';
  $color = '#4a90e2';
  $nombre_lower = strtolower($nombre_grupo);
  if (strpos($nombre_lower, 'primero') !== false) { $icon = 'fa-child'; $color = '#42b983'; }
  else if (strpos($nombre_lower, 'segundo') !== false) { $icon = 'fa-graduation-cap'; $color = '#f39c12'; }
  else if (strpos($nombre_lower, 'tercero') !== false) { $icon = 'fa-book'; $color = '#e74c3c'; }
  else if (strpos($nombre_lower, 'cuarto') !== false) { $icon = 'fa-star'; $color = '#8e44ad'; }
  else if (strpos($nombre_lower, 'quinto') !== false) { $icon = 'fa-lightbulb-o'; $color = '#16a085'; }
  else if (strpos($nombre_lower, 'sexto') !== false) { $icon = 'fa-trophy'; $color = '#d35400'; }
  else if (strpos($nombre_lower, 'preescolar') !== false) { $icon = 'fa-smile-o'; $color = '#00bcd4'; }
  else if (strpos($nombre_lower, 'secundaria') !== false) { $icon = 'fa-university'; $color = '#c0392b'; }
  // Contar alumnos
  $rsptas=$consulta->cantidadalumnos_porgrupo($user_id,$idgrupo);
  $total_alumnos = 0;
  while ($alumno=$rsptas->fetch_object()) {
    $total_alumnos++;
  }
?>
<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
  <div class="group-card">
    <div class="group-avatar" style="display:flex;align-items:center;justify-content:center;background:<?php echo $color; ?>;height:64px;width:64px;border-radius:50%;margin:0 auto 12px auto;font-size:2.2em;color:#fff;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
      <i class="fa <?php echo $icon; ?>"></i>
    </div>
    <div class="group-title"><?php echo $nombre_grupo; ?></div>
    <div class="group-count">
      <i class="fa fa-users"></i> <?php echo $total_alumnos; ?> alumno(s)
    </div>
    <a href="vista_grupo.php?idgrupo=<?php echo $idgrupo; ?>" class="btn btn-primary group-btn">Ver grupo <i class="fa fa-arrow-circle-right"></i></a>
  </div>
</div>
<?php } ?>


</div>

<!--fin centro-->
      </div>
      </div>
      </div>
      <!-- /.box -->

    </section>
    <!-- /.content -->
  </div>
<?php 
}else{
 require 'noacceso.php'; 
}

require 'footer.php';
 ?>

 <?php 
}

ob_end_flush();
  ?>

