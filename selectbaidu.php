<?php
include './function.php';
$link = mysqlmodel();
$sql="SELECT * FROM albumme WHERE name ='{$_POST['keyword']}'";
$result =show($link, $sql);
var_dump($result);
echo $_POST['keyword']
?>
