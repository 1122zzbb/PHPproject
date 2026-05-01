<?php
//相册查询
include './function.php';
$link=mysqlmodel();
$sql="SELECT * FROM albumme ORDER BY picid ASC";
$result = show($link,$sql);
//var_dump($result);