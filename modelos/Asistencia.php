<?php
require "../config/Conexion.php";

class Asistencia {

    public function __construct(){ }

    public function marcar($kind_id, $date_at, $alumn_id, $team_id){
        $hoy = date('Y-m-d');

        // Evitar futuros
        if(strtotime($date_at) > strtotime($hoy)){
            return false; // No se puede marcar asistencia en el futuro
        }

        // Solo “Permiso” puede marcarse retroactivo
        if($kind_id != 4 && $date_at != $hoy){
            return false; // Solo hoy se puede marcar Asistió/Tarde/Falta
        }

        $sql = "SELECT id FROM assistance WHERE date_at='$date_at' AND alumn_id='$alumn_id' AND team_id='$team_id'";
        $existe = ejecutarConsultaSimpleFila($sql);

        if($existe){
            $id = $existe['id'];
            $sql = "UPDATE assistance SET kind_id='$kind_id' WHERE id='$id'";
            return ejecutarConsulta($sql);
        } else {
            $sql = "INSERT INTO assistance (kind_id,date_at,alumn_id,team_id) 
                    VALUES ('$kind_id','$date_at','$alumn_id','$team_id')";
            return ejecutarConsulta($sql);
        }
    }

    public function verificar($date_at,$alumn_id,$team_id){
        $sql="SELECT * FROM assistance WHERE date_at='$date_at' AND alumn_id='$alumn_id' AND team_id='$team_id'";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function desactivar($id){
        $sql="UPDATE assistance SET condicion='0' WHERE id='$id'";
        return ejecutarConsulta($sql);
    }

    public function activar($id){
        $sql="UPDATE assistance SET condicion='1' WHERE id='$id'";
        return ejecutarConsulta($sql);
    }

    public function mostrar($id){
        $sql="SELECT * FROM assistance WHERE id='$id'";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function listar(){
        $sql="SELECT * FROM assistance";
        return ejecutarConsulta($sql);
    }

    public function select(){
        $sql="SELECT * FROM assistance WHERE condicion=1";
        return ejecutarConsulta($sql);
    }
}
?>
