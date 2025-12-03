<?php
require_once "../modelos/Asistencia.php";
if (strlen(session_id())<1) session_start();

$asistencia = new Asistencia();

$id = isset($_POST["idasistencia"]) ? limpiarCadena($_POST["idasistencia"]) : "";
$kind_id = isset($_POST["tipo_asistencia"]) ? limpiarCadena($_POST["tipo_asistencia"]) : "";
$date_at = isset($_POST["fecha_asistencia"]) ? limpiarCadena($_POST["fecha_asistencia"]) : "";
$alumn_id = isset($_POST["alumn_id"]) ? limpiarCadena($_POST["alumn_id"]) : "";
$team_id = isset($_POST["idgrupo"]) ? limpiarCadena($_POST["idgrupo"]) : "";
$user_id = $_SESSION["idusuario"];

switch ($_GET["op"]) {

    case 'guardaryeditar':
        $rspta = $asistencia->marcar($kind_id,$date_at,$alumn_id,$team_id);
        echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
    break;

    case 'desactivar':
        $rspta = $asistencia->desactivar($id);
        echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar";
    break;

    case 'activar':
        $rspta = $asistencia->activar($id);
        echo $rspta ? "Datos activados correctamente" : "No se pudo activar";
    break;

    case 'mostrar':
        $rspta = $asistencia->mostrar($id);
        echo json_encode($rspta);
    break;

    case 'verificar':
        $fecha = isset($_POST['fecha_asistencia']) ? $_POST['fecha_asistencia'] : date('Y-m-d');
        $alumn_id = $_POST['alumn_id'];
        $team_id = $_POST['idgrupo'];

        $rspta = $asistencia->verificar($fecha, $alumn_id, $team_id);

        // Solo permitir edición retroactiva si es Permiso o día actual
        if ($rspta && $rspta['kind_id'] != 4 && $fecha != date('Y-m-d')) {
            $rspta = null; 
        }

        echo json_encode($rspta);
    break;

    case 'listar':
        require_once "../modelos/Alumnos.php";
        $alumnos = new Alumnos();
        $team_id = $_REQUEST["idgrupo"];
        $fecha = isset($_REQUEST["fecha"]) ? $_REQUEST["fecha"] : date("Y-m-d");

        $rspta = $alumnos->listar($user_id,$team_id);
        $data = array();

        while($reg = $rspta->fetch_object()){
            $asis = $asistencia->verificar($fecha,$reg->id,$team_id);
            $estado = "No marcado";
            $editable = false;

            if($asis){
                switch($asis['kind_id']){
                    case 1: $estado = "Asistió"; 
                            if($fecha == date('Y-m-d')) $editable = true; 
                            break;
                    case 2: $estado = "Tarde"; 
                            if($fecha == date('Y-m-d')) $editable = true; 
                            break;
                    case 3: $estado = "Falta"; 
                            if($fecha == date('Y-m-d')) $editable = true; 
                            break;
                    case 4: $estado = "Permiso"; 
                            if(strtotime($fecha) <= strtotime(date('Y-m-d'))) $editable = true; 
                            break;
                }
            } else {
                // Si no hay registro y es Permiso, editable si fecha <= hoy
                if(strtotime($fecha) <= strtotime(date('Y-m-d'))) $editable = true;
            }

            // Evitar futuros
            if(strtotime($fecha) > strtotime(date('Y-m-d'))) $editable = false;

            $boton = $editable
                      ? '<button class="btn btn-info btn-xs" onclick="verificar('.$reg->id.')">
                            <i class="fa fa-check"></i> Marcar/Editar
                        </button>'
                      : '';

            $data[] = array(
                "0" => ($reg->is_active)
                    ? '<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->id.')"><i class="fa fa-pencil"></i></button> 
                       <button class="btn btn-danger btn-xs" onclick="desactivar('.$reg->id.')"><i class="fa fa-close"></i></button>'
                    : '<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->id.')"><i class="fa fa-pencil"></i></button>
                       <button class="btn btn-primary btn-xs" onclick="activar('.$reg->id.')"><i class="fa fa-check"></i></button>',
                "1" => $reg->name,
                "2" => $reg->lastname,
                "3" => $reg->phone,
                "4" => $boton.' | Estado: '.$estado
            );
        }

        $results = array(
            "sEcho"=>1,
            "iTotalRecords"=>count($data),
            "iTotalDisplayRecords"=>count($data),
            "aaData"=>$data
        );

        echo json_encode($results);
    break;
}
?>
