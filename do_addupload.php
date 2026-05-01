<?php
$name = $_GET['name'] ?? '';
$picid = $_GET['picid'] ?? 0;

if (isset($picid) && !empty($picid)) {
    include './function.php';
    
    if (!empty($_FILES['name']['name'])) {
        $r = upload('name', './upload');
        
        if (is_array($r) && isset($r['name'])) {
            $link = mysqlmodel();
            $filename = $r['name'];
            $filepath = $r['pathName'];
            
            $sql = "INSERT INTO picture (name, save, pid) VALUES ('{$filename}', '{$filepath}', {$picid})";
            $result = insert($link, $sql);
            
            if ($result) {
                echo '<script>alert("添加成功");location="./show_pic.php?picid=' . $picid . '&name=' . $name . '"</script>';
            } else {
                echo '<script>alert("添加失败：数据库错误");location="./show_pic.php?picid=' . $picid . '&name=' . $name . '"</script>';
            }
        } else {
            $error_msg = is_string($r) ? $r : '上传失败';
            echo '<script>alert("添加失败：' . $error_msg . '");location="./show_pic.php?picid=' . $picid . '&name=' . $name . '"</script>';
        }
    } else {
        echo '<script>alert("请选择要上传的图片");location="./show_pic.php?picid=' . $picid . '&name=' . $name . '"</script>';
    }
} else {
    echo '<script>alert("参数错误");location="./index.php"</script>';
}
?>