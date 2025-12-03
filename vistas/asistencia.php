<?php
ob_start();
session_start();

if (!isset($_SESSION['nombre'])) {
    header("Location: login.html");
} else {

require 'header.php';
?>
<link rel="stylesheet" href="../public/css/asistencia.css">

<?php
if ($_SESSION['grupos'] == 1) {

    $idgrupo = $_GET['idgrupo'];
    require_once "../modelos/Grupos.php";
    $grupos = new Grupos();
    $rspta = $grupos->mostrar_grupo($idgrupo);
    $reg = $rspta->fetch_object();
    $nombre_grupo = $reg->nombre; // Debe contener "Primero de Primaria"
?>

<!-- Input hidden para pasar nombre del grupo a JS -->
<input type="hidden" id="nombre_grupo" value="<?php echo $nombre_grupo; ?>">

<div class="content-wrapper">
    <section class="content">
        <div class="page-width">

            <div class="grupo-header">
                <div class="grupo-titulo">
                    <h1>REGISTRO DE ASISTENCIA — <span><?php echo $nombre_grupo; ?></span></h1>
                    <a href="../vistas/vista_grupo.php?idgrupo=<?php echo $idgrupo; ?>">
                        <button class="btn-agregar"><i class="fa fa-arrow-circle-left"></i> Volver</button>
                    </a>
                </div>
            </div>

            <!-- Selector de fecha -->
            <div style="margin-bottom:1rem;">
                <label>Seleccionar fecha:</label>
                <input type="date" id="fecha_asistencia" name="fecha_asistencia" 
                       value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>">
            </div>

            <div class="box">
                <div class="panel-body table-responsive" id="listadoregistros">
                    <table id="tbllistado" class="table table-striped table-hover">
                        <thead>
                            <th>Opciones</th>
                            <th>Nombre</th>
                            <th>Apellidos</th>
                            <th>Teléfono</th>
                            <th>Asistencia</th>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
</div>

<!-- Modal asistencia -->
<div class="modal fade" id="getCodeModal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Seleccione...</h4>
            </div>

            <div class="modal-body">
                <form name="formulario_asis" id="formulario_asis" method="POST">

                    <input type="hidden" id="idasistencia" name="idasistencia">
                    <input type="hidden" id="alumn_id" name="alumn_id">
                    <input type="hidden" id="fecha_asistencia_modal" name="fecha_asistencia">
                    <input type="hidden" id="idgrupo" name="idgrupo" value="<?php echo $idgrupo; ?>">

                    <div class="form-group">
                        <label>Fecha:</label>
                        <input type="date" id="fecha_asistencia_modal_input" name="fecha_asistencia" 
                               class="form-control" max="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="form-group">
                        <label>Tipo de asistencia:</label>
                        <select class="form-control" id="tipo_asistencia" name="tipo_asistencia">
                            <option value="1">Asistencia</option>
                            <option value="2">Tarde</option>
                            <option value="3">Falta</option>
                            <option value="4">Permiso</option>
                        </select>
                    </div>

                    <div class="form-actions" style="margin-top: 1rem;">
                        <button class="btn btn-primary" type="submit" id="btnGuardar_asis">
                            <i class="fa fa-save"></i> Guardar
                        </button>

                        <button class="btn btn-danger pull-right" data-dismiss="modal" type="button">
                            <i class="fa fa-arrow-circle-left"></i> Cancelar
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<?php 
} else {
    require 'noacceso.php';
}

require 'footer.php';
?>

<script src="scripts/asistencia.js"></script>
<script>
var tabla;

function init(){
    listar();

    $("#formulario_asis").on("submit", function(e){
        guardaryeditar_asis(e);
    });

    // Fecha actual por defecto
    var now = new Date();
    var day = ("0" + now.getDate()).slice(-2);
    var month = ("0" + (now.getMonth() + 1)).slice(-2);
    var today = now.getFullYear() + "-" + month + "-" + day;
    $("#fecha_asistencia").val(today);
    $("#fecha_asistencia_modal_input").attr("max", today);

    $("#fecha_asistencia").on("change", function(){
        tabla.ajax.reload();
    });
}

function listar(){
    var team_id = $("#idgrupo").val();
    var nombreGrupo = "<?php echo $nombre_grupo; ?>"; // nombre real desde PHP

    tabla = $('#tbllistado').DataTable({
        "aProcessing": true,
        "aServerSide": true,
        dom: 'Bfrtip',
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            {
                extend: 'pdfHtml5',
                text: '<span class="fa fa-file-pdf-o"></span> PDF',
                title: 'REGISTRO DE ASISTENCIA — ' + nombreGrupo,
                exportOptions: {
                    columns: [0,1,2,3,4]
                }
            }
        ],
        "ajax": {
            url: '../ajax/asistencia.php?op=listar',
            type: "GET",
            data: function(d){
                d.idgrupo = team_id;
                d.fecha = $("#fecha_asistencia").val();
            },
            dataType: "json",
            error: function(e){ console.log(e.responseText); }
        },
        "bDestroy": true,
        "iDisplayLength": 10,
        "order": [[0,"desc"]]
    });
}

function verificar(id){
    var fecha = $("#fecha_asistencia").val();
    if(!fecha){ alert("Seleccione una fecha"); return; }

    var idgrupo = $("#idgrupo").val();

    $.post("../ajax/asistencia.php?op=verificar", 
        { fecha_asistencia: fecha, alumn_id: id, idgrupo: idgrupo },
        function(data){
            data = JSON.parse(data);
            $("#getCodeModal").modal('show');

            var today = new Date().toISOString().slice(0,10);

            if(data){
                $("#idasistencia").val(data.id);
                $("#alumn_id").val(data.alumn_id);
                $("#fecha_asistencia_modal").val(data.date_at);
                $("#fecha_asistencia_modal_input").val(data.date_at);
                $("#tipo_asistencia").val(data.kind_id);

                if(data.kind_id == 4){
                    $("#tipo_asistencia").prop("disabled", false);
                    $("#fecha_asistencia_modal_input").prop("readonly", false);
                } else {
                    if(data.date_at == $("#fecha_asistencia").val()){
                        $("#tipo_asistencia").prop("disabled", false);
                    } else {
                        $("#tipo_asistencia").prop("disabled", true);
                    }
                    $("#fecha_asistencia_modal_input").prop("readonly", true);
                }

            } else {
                $("#idasistencia").val("");
                $("#alumn_id").val(id);
                $("#fecha_asistencia_modal").val(fecha);
                $("#fecha_asistencia_modal_input").val(fecha);
                $("#tipo_asistencia").val("1");

                if(fecha > today){
                    $("#tipo_asistencia").prop("disabled", true);
                    $("#fecha_asistencia_modal_input").prop("readonly", true);
                } else {
                    $("#tipo_asistencia").prop("disabled", false);
                    $("#fecha_asistencia_modal_input").prop("readonly", true);
                }
            }

            $("#tipo_asistencia").selectpicker('refresh');
        }
    );
}

function guardaryeditar_asis(e){
    e.preventDefault();
    $("#btnGuardar_asis").prop("disabled", true);
    var formData = new FormData($("#formulario_asis")[0]);

    $.ajax({
        url: "../ajax/asistencia.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(datos){
            bootbox.alert(datos, function(){
                $("#getCodeModal").modal('hide');
                tabla.ajax.reload(null, false);
            });
            $("#btnGuardar_asis").prop("disabled", false);
        }
    });
}

init();
</script>

<?php
}
ob_end_flush();
?>
