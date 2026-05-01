<?php
include './function.php';
$link = mysqlmodel();
    $sql = "SELECT * FROM picture WHERE pid={$_GET['albumId']}";
    //echo $_GET['albumId'];
    $result = show($link, $sql);
    //var_dump($result) ;
    if ($result == false) {
        $sqll="DELETE FROM albumme WHERE picid='{$_GET['albumId']}'";
        $ru=del($link, $sqll);
if ($ru) {
    echo '<script>alert("删除成功");location="./index.php"</script>';
}else{
    echo '<script>alert("删除失败");location="./index.php"</script>';
}
    }else{
        echo '<script>alert("相册不为空，无法删除");location="./index.php"</script>';
    }
