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
$registros['mensaje']='No se pudo eliminar el registro';
include('conexion.php');
$method = $_SERVER['REQUEST_METHOD'];//obtenemos el método de acceso

if($method!='DELETE')
{
$registros['codigo']='-1';
$registros['mensaje']='Error -No se permite este método de accesso-';
echo json_encode($registros);
 exit();
}    

if($params)
{
$id=$params->id; //capturando el id que viene viajando por get
$sql="delete from usuarios where id=".$id;
$result=$mysqli->query($sql);
if($mysqli->affected_rows>0)//si eliminó
{
   $registros['codigo']='Ok';
   $registros['mensaje']='Registro Eliminado con Exito';
}
}
echo json_encode($registros);// {'id':1,'nombres':'pedro'}

?>