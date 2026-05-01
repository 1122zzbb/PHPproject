<?php
// 执行相册修改功能
if (isset($_GET['albumId']) && !empty($_GET['albumId'])) {
    include './function.php';
    //include './addAlbum.php';

    // 获取相册名称和介绍
    $name = $_POST['name'];
    $picp = $_POST['picp'];
    //$picurl=$result[0]['picurl'];

    // 判断是否修改图片
    if (empty($_FILES['albumPic']['name'])) {
        // 用户没有修改图片
        $pic = '';
        $true = false;
    } else {
        // 用户修改了图片
        $r = upload('albumPic', './thumb');
        $pic = ",picurl='{$r['name']}'";
        $true = true;
       
    }

    $link = mysqlModel();
    $sql = "UPDATE albumme SET name='{$_POST['name']}', picp='{$_POST['picp']}'{$pic} WHERE picid={$_GET['albumId']}";
    $result = update($link,$sql);

    // 执行 SQL 并检查结果
    if ($result) {
        // 判断用户是否改了封面
        if ($true && $_POST['picSrc'] != 'a.jpg') {
            unlink('./thumb/s_' . $_POST['picSrc']);
            unlink('./' . $_POST['picSrc']);
        }
        echo '<script>alert("修改相册成功");location="./index.php"</script>';
    } else {
        //unlink($r['pathname']);
        echo '<script>alert("修改相册失败:' . $link->error . '");location="./addAlbum.php?albumId=' . $_GET['albumId'] . '"</script>';
    }
} else {
    echo '<script>alert("修改条件错误，请重试");location="./index.php"</script>';
}
?>




<?php
// // 执行相册修改功能
// if (isset($_GET['albumId']) && !empty($_GET['albumId'])) {
//     include './function.php';

//     // 获取相册名称和介绍
//     $name = $_POST['name'];
//     $picp = $_POST['picp'];

//     // 判断是否修改图片
//     if (empty($_FILES['albumPic']['name'])) {
//         // 用户没有修改图片
//         $pic = '';
//         $true = false;
//     } else {
//         // 用户修改了图片
//         $r = upload('albumPic', './upload');
//         $pic = ', albumPic="' . $r['name'] . '"';
//         $true = true;
//     }

//     $link = mysqlModel();
//     $sql = "UPDATE albumme SET name='{$_POST['name']}', picp='{$_POST['picp']}' WHERE picid={$_GET['albumId']}";
//     $result = update($link, $sql);

//     if ($result) {
//         // 判断用户是否改了封面
//         if ($true && $picSrc != 'a.jpg') {
//             unlink('./thumb/s_' . $picSrc);
//             unlink('./' . $picSrc);
//         }
//         echo '<script>alert("修改相册成功");location="./index.php"</script>';
//     } else {
//         echo '<script>alert("修改相册失败");location="./addAlbum.php?albumId=' . $_GET['albumId'] . '"</script>';
//     }
// } else {
//     echo '<script>alert("修改条件错误，请重试");location="./index.php"</script>';
// }
?>
