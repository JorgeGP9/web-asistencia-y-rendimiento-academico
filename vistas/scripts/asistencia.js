var tabla;

function init(){
    listar();

    $("#formulario_asis").on("submit", function(e){
        guardaryeditar_asis(e);
    });

    // Establecer fecha actual por defecto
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

    // Nombre fijo del grupo
    var nombre_grupo= "Primero de Primaria";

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
                    title: 'REGISTRO DE ASISTENCIA — ' + nombreGrupo, // <-- corregido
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
