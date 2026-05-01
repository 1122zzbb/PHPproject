<?php
include './function.php';
$link = mysqlmodel();
$sql="DELETE FROM picture WHERE id={$_GET['id']}";
$ru=del($link, $sql);
if ($ru) {
    echo '<script>alert("删除成功");location="./index.php"</script>';
}else{
    echo '<script>alert("删除失败");location="./index.php"</script>';
}