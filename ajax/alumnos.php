<?php 
require_once "../modelos/Alumnos.php";
if (strlen(session_id())<1) 
	session_start();

$alumnos=new Alumnos();

$id=isset($_POST["idalumno"])? limpiarCadena($_POST["idalumno"]):"";
$image=isset($_POST["imagen"])? limpiarCadena($_POST["imagen"]):"";
$name=isset($_POST["nombre"])? limpiarCadena($_POST["nombre"]):"";
$lastname=isset($_POST["apellidos"])? limpiarCadena($_POST["apellidos"]):"";
$email=isset($_POST["email"])? limpiarCadena($_POST["email"]):"";
$address=isset($_POST["direccion"])? limpiarCadena($_POST["direccion"]):"";
$phone=isset($_POST["telefono"])? limpiarCadena($_POST["telefono"]):"";
$c1_fullname=isset($_POST["c1_nombres"])? limpiarCadena($_POST["c1_nombres"]):"";
$c1_address=isset($_POST["c1_direccion"])? limpiarCadena($_POST["c1_direccion"]):"";
$c1_phone=isset($_POST["c1_telefono"])? limpiarCadena($_POST["c1_telefono"]):"";
$c1_note=isset($_POST["c1_nota"])? limpiarCadena($_POST["c1_nota"]):"";
$team_id=isset($_POST["idgrupo"])? limpiarCadena($_POST["idgrupo"]):"";
$user_id=$_SESSION["idusuario"];

// Funciones de validación
function validarEmailBackend($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validarTelefonoBackend($telefono) {
    return preg_match('/^[0-9]{9}$/', $telefono); // Exactamente 9 dígitos
}

switch ($_GET["op"]) {
	case 'guardaryeditar':

    // Validar campos obligatorios
    if (empty($email)) {
        echo "Error: El campo email es obligatorio";
        break;
    }
    
    if (empty($phone)) {
        echo "Error: El campo teléfono es obligatorio";
        break;
    }
    
    // Validar formato email
    if (!validarEmailBackend($email)) {
        echo "Error: El formato del email no es válido. Use formato: usuario@dominio.com";
        break;
    }
    
    // Validar formato teléfono
    if (!validarTelefonoBackend($phone)) {
        echo "Error: El teléfono debe contener exactamente 9 dígitos";
        break;
    }

	if (!file_exists($_FILES['imagen']['tmp_name'])|| !is_uploaded_file($_FILES['imagen']['tmp_name'])) {
		$image=$_POST["imagenactual"];
	}else{
		$ext=explode(".", $_FILES["imagen"]["name"]);
		if ($_FILES['imagen']['type']=="image/jpg" || $_FILES['imagen']['type']=="image/jpeg" || $_FILES['imagen']['type']=="image/png") {
			$image=round(microtime(true)).'.'. end($ext);
			move_uploaded_file($_FILES["imagen"]["tmp_name"], "../files/articulos/".$image);
		}
	}
	if (empty($id)) {
		$rspta=$alumnos->insertar($image,$name,$lastname,$email,$address,$phone,$c1_fullname,$c1_address,$c1_phone,$c1_note,$user_id,$team_id); 
		echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
	}else{
         $rspta=$alumnos->editar($id,$image,$name,$lastname,$email,$address,$phone,$c1_fullname,$c1_address,$c1_phone,$c1_note, $user_id,$team_id);
		echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos"; 
	}
		break;
	

	case 'desactivar':
		$rspta=$alumnos->desactivar($id);
		echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
		break;
	case 'activar':
		$rspta=$alumnos->activar($id);
		echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
	break;
	
	case 'mostrar':
		$rspta=$alumnos->mostrar($id);
		echo json_encode($rspta);
	break;


    case 'listar':
        $team_id=$_REQUEST["idgrupo"];
		$rspta=$alumnos->listar($user_id,$team_id);   
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
						"0"=>($reg->is_active)?'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->id.')"><i class="fa fa-pencil"></i></button>'.' '.'<button class="btn btn-danger btn-xs" onclick="desactivar('.$reg->id.')"><i class="fa fa-close"></i></button>':'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->id.')"><i class="fa fa-pencil"></i></button>'.' '.'<button class="btn btn-primary btn-xs" onclick="activar('.$reg->id.')"><i class="fa fa-check"></i></button>',
						"1"=>$reg->name, 
						"2"=>$reg->lastname,
						"3"=>$reg->phone,
						"4"=>$reg->address,
						"5"=>$reg->email
							);
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data); 
		echo json_encode($results);
		break;
}
?>