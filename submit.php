<?php

include './function.php';

var_dump($_POST);
var_dump($_FILES);
if (empty($_FILES['name']['name'])) {
    // 用户没有传入相册封面
    $pic = 'a.jpg';
} else {
    $r = upload('name', './thumb');
    if (is_array($r) && isset($r['name'])) {
        $pic = $r['name'];
    } else {
        // 上传失败，处理错误
        echo $r;
        exit;
    }
}

$time = time();
$datetime = date("Y-m-d H:i:s", $time);
$sql = "INSERT INTO albumme (name, time, picurl,picp) VALUES ('{$_POST['name']}', '{$datetime}', '{$pic}','{$_POST['picp']}')";
echo $sql;
$link=mysqlmodel();
if ($link) {
    // 执行插入操作
    $insert_id = insert($link, $sql);
    if ($insert_id) {
        echo "记录插入成功，ID: " . $insert_id;
    } else {
        echo "插入失败: " . mysqli_error($link);
    }

    mysqli_close($link); // 所有操作完成后关闭连接
} else {
    echo "数据库连接失败: " . mysqli_connect_error();
}

if($insert_id){
    echo '<script>alert("创建相册'.$_POST['name'].'成功");location="./index.php"</script>';
}else{
    echo '<script>alert("创建相册'.$_POST['name'].'失败");location="./index.php"</script>';
}