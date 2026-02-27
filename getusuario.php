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
$registros['mensaje']='No hay registros';
include('conexion.php');
$method = $_SERVER['REQUEST_METHOD'];//obtenemos el método de acceso

if($method!='GET')
{
$registros['codigo']='-1';
$registros['mensaje']='Error -No se permite este método de accesso-';
echo json_encode($registros);
 exit();
}    

$sql="select * from usuarios";
if($params)
{
    $id=$params->id; //capturando el id que viene viajando por get
    $sql="select * from usuarios where id=".$id;
}
$result=$mysqli->query($sql);
if(mysqli_num_rows($result)>0)//si trajo registro
{
    $registros=mysqli_fetch_all($result,MYSQLI_ASSOC); //regsitro['id']=1,regsitro['nombres']='pedro'
}
echo json_encode($registros);// {'id':1,'nombres':'pedro'}

?>