<?php 
// Activamos almacenamiento en el buffer
ob_start();
session_start();

if (!isset($_SESSION['nombre'])) {
  header("Location: login.html");
} else {

require 'header.php';
?>

<!-- ===== Estilos Modernos ===== -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../public/css/vista-grupo.css">

<?php 
if ($_SESSION['grupos'] == 1) {
  $idgrupo = $_GET['idgrupo'];
  require_once "../modelos/Grupos.php";
  $grupos = new Grupos();
  $rspta = $grupos->mostrar_grupo($idgrupo);
  $reg = $rspta->fetch_object();
  $nombre_grupo = $reg->nombre;
?>
<div class="content-wrapper">
  <section class="content">
    <!-- CONTENEDOR COMÚN DE ANCHO -->
    <div class="page-width">
      <!-- ===== Header del grupo ===== -->
      <div class="grupo-header">
        <div class="grupo-titulo">
          <h1>GRUPO: <span><?php echo $nombre_grupo; ?></span></h1>
          <button class="btn-agregar" id="btnagregar">
            <i class="fa fa-plus-circle"></i> Agregar Alumno
          </button>
        </div>
        <div class="grupo-botones">
          <a id="btnasistencia" href="asistencia.php?idgrupo=<?php echo $idgrupo; ?>" class="btn-opcion asistencia">
            <i class='fa fa-check'></i> Asistencia
          </a>
          <a id="btnconducta" href="conducta.php?idgrupo=<?php echo $idgrupo; ?>" class="btn-opcion conducta">
            <i class='fa fa-smile-o'></i> Conducta
          </a>
          <a id="btncalificaciones" href="calificaciones.php?idgrupo=<?php echo $idgrupo; ?>" class="btn-opcion calificaciones">
            <i class='fa fa-tasks'></i> Calificaciones
          </a>
          <a id="btncursos" href="cursos.php?idgrupo=<?php echo $idgrupo; ?>" class="btn-opcion cursos">
            <i class='fa fa-th-large'></i> Cursos
          </a>
          <a id="btnlistas" href="listasis.php?idgrupo=<?php echo $idgrupo; ?>" class="btn-opcion listas">
            <i class='fa fa-th-list'></i> Listas
          </a>
        </div>
      </div>
      <!-- ===== Listado (dentro de .box) ===== -->
      <div class="box">
        <div class="panel-body table-responsive" id="listadoregistros">
          <table id="tbllistado" class="table table-striped table-hover">
            <thead>
              <th>Opciones</th>
              <th>Nombre</th>
              <th>Apellidos</th>
              <th>Teléfono</th>
              <th>Dirección</th>
              <th>Email</th>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
      <!-- ===== Formulario (opcional: también en .box para consistencia) ===== -->
      <div class="box">
        <div class="panel-body" id="formularioregistros">
          <form action="" name="formulario" id="formulario" method="POST">
            <input type="hidden" id="idgrupo" name="idgrupo" value="<?php echo $_GET['idgrupo']; ?>">
            <input type="hidden" name="idalumno" id="idalumno">
            <div class="form-row">
              <div class="form-group">
                <label>Nombres(*):</label>
                <input class="form-control" type="text" name="nombre" id="nombre" placeholder="Nombre" required>
              </div>
              <div class="form-group">
                <label>Apellidos(*):</label>
                <input class="form-control" type="text" name="apellidos" id="apellidos" placeholder="Apellidos" required>
              </div>
              <div class="form-group">
                <label>Dirección(*):</label>
                <input class="form-control" type="text" name="direccion" id="direccion" placeholder="Dirección" required>
              </div>
              <div class="form-group">
                <label>Email(*):</label>
                <input class="form-control" type="email" name="email" id="email" placeholder="ejemplo@correo.com" required>
                <small class="text-danger" id="emailError" style="display:none;">Formato de email inválido (ejemplo: usuario@dominio.com)</small>
              </div>
              <div class="form-group">
                <label>Teléfono(*):</label>
                <input class="form-control" type="tel" name="telefono" id="telefono" placeholder="Teléfono (9 dígitos)" maxlength="9" required>
                <small class="text-danger" id="telefonoError" style="display:none;">El teléfono debe contener exactamente 9 dígitos</small>
              </div>
              <div class="form-group">
                <label>Imagen:</label>
                <input class="form-control" type="file" name="imagen" id="imagen">
                <input type="hidden" name="imagenactual" id="imagenactual">
                <img src="" alt="" width="150" id="imagenmuestra" style="margin-top:10px;border-radius:10px;">
              </div>
            </div>
            <div class="form-actions">
              <button class="btn btn-primary" type="submit" id="btnGuardar">
                <i class="fa fa-save"></i> Guardar
              </button>
              <button class="btn btn-danger" onclick="cancelarform()" type="button">
                <i class="fa fa-arrow-circle-left"></i> Cancelar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div><!-- /.page-width -->
  </section>
</div>
<?php 
} else {
  require 'noacceso.php';
}
require 'footer.php';
?>
<script src="scripts/vista_grupo.js"></script>
<?php 
}
ob_end_flush();
?>