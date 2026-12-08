<?php 
$cn = new mysqli('localhost','root', '', 'jsproject');

if($cn->connect_error){
die('cant connect:' .$cn->connect_error);
}

?>
