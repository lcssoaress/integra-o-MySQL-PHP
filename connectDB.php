<?php 
$host = 'localhost';
$user = 'lucas';
$pwd = '123';
$db = 'dbloja';

$con = mysqli_connect($host,$db,$user,$pwd);

if (mysqli_connect_errno($con)) {
	echo "Erro ao conectar a base de dados". mysqli_connect_error();
}else{

echo "banco de dados conectado";
mysql_close();
}

 ?>