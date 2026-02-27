<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Origin, X-Requestes-Whit, Content-Type, Accept');
header("Content-Type: application/json; charset=UTF-8");
header('Content-Type: application/json');
header("Access-Control-Allow-Headers", "Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods", "GET, POST, PUT, DELETE, OPTIONS");
$json=file_get_contents('php://input');//captura el parametro en json {'id':1}
$params=json_decode($json);//paramteros
$registros['codigo']='-1';
$registros['mensaje']='No se pudo actualizar el registro';
include('conexion.php');
$method = $_SERVER['REQUEST_METHOD'];//obtenemos el método de acceso

if($method!='PUT')
{
$registros['codigo']='-1';
$registros['mensaje']='Error -No se permite este método de accesso-';
echo json_encode($registros);
 exit();
}    

if($params)
{
$id=$params->id; //capturando el id que viene viajando por get
$documento=$params->documento;
$nombres=$params->nombres;
$apellidos=$params->apellidos;
$direccion=$params->direccion;
$telefono=$params->telefono;
$correo=$params->correo;

$sql="UPDATE usuarios SET documento=?,nombres=?,apellidos=?,direccion=?,telefono=?,correo=? where id=?";
$stmt = $mysqli->prepare($sql);
$numparam = "sssssss"; //cantidad de caracteres debe ser igual al numero de parametros
$stmt->bind_param($numparam,$documento,$nombres,$apellidos,$direccion,$telefono,$correo,$id);
$stmt->execute();


if($mysqli->affected_rows>0)//si eliminó
{
   $registros['codigo']='Ok';
   $registros['mensaje']='Registro Actualizado con Exito';
}
}
echo json_encode($registros);

?>
  