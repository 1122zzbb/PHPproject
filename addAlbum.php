<!DOCTYPE html>
<html lang="en">
<?php
// 检查是否有 albumId 参数并且不为空
if (isset($_GET['albumId']) && !empty($_GET['albumId'])) {
    $str = "修改相册";
    $submit = '';
} else {
    $str = "创建相册";
    $submit = '';
}
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$str?></title>
</head>
<style>
    img {
        height: 100px;
        width: 100px;
    }

    * {
        box-sizing: border-box;
        /*宽度和高度会包括内边距和边框*/
    }

    div.search {
        padding: 10px 0;
        height: 50px;
    }

    form {
        position: relative;
        width: 300px;
        margin: 0 auto;
        /*设置宽度后，居中*/
    }

    input,
    button {
        border: none;
        /*无边框样式；元素的总宽度和高度包括边框的宽度 */
        outline: none;
        /*无轮廓样式；轮廓是在元素周围绘制的一条线，在边框之外并且可能与其他内容重叠，以凸显元素，元素的总宽度和高度不受轮廓线宽度的影响。*/
    }

    .search input {
        width: 100%;
        height: 42px;
        padding-left: 13px;
        border: 2px solid #c5464a;
        border-radius: 19px;
        /*border-radius 属性用于向元素添加圆角边框：*/
        background: transparent;
        /*背景透明*/
    }

    .search button {
        height: 42px;
        width: 42px;
        cursor: pointer;
        /*cursor属性定义了鼠标指针放在一个元素边界范围内时所用的光标形状*/
        position: absolute;
        background: #c5464a;
        border-radius: 0 19px 19px 0;
        width: 60px;
        right: 0;
    }

    .search button:hover {
        background-color: #c7585c;
        /*点击搜索按钮时的背景颜色*/
    }

    /* 在<button>元素后面插入内容，并设置所插入内容的样式： */
    .search button:before {
        content: "搜索";
        /*插入的内容*/
        font-size: 13px;
        /*插入内容的字体大小*/
        color: #F9F0DA;
        /*插入内容的字体颜色*/
    }

    /* 侧边栏 */
    .side-nav {
        position: fixed;
        top: 50%;
        right: 0;
        transform: translateY(-50%);
        background: rgba(232, 96, 96, 0.7);
        border-radius: 10px 0 0 10px;
        padding: 10px;
        z-index: 1000;
    }

    .side-nav-item {
        text-align: center;
        color: white;
        padding: 10px;
        margin: 5px 0;
        cursor: pointer;
        background: rgba(241, 5, 5, 0.1);
        border-radius: 5px;
        transition: background-color 0.3s, color 0.3s;
    }

    .side-nav-item:hover {
        background: #4895e7;
        color: #fff;
    }

    .bane {
        margin-top: 50px;
        height: 900px;
        width: 95%;
        border: #c7585c 1px solid;
    }

    .baneimg {
        margin-top: 50px;
        margin-left: 50px;
        height: 250px;
        width: 200px;
        border: #6a11d6 1px solid;
        display: inline-block;
        justify-content: center;
        align-items: center;
        /* 垂直居中 */
        border-radius: 12px;

        text-align: center;
        /* 文字居中 */
    }

    .baneimg img {
        max-width: 100%;
        /* 确保图片不会超出容器宽度 */
        height: auto;
        /* 保持图片的宽高比 */
        margin-top: 20px;
    }

    .baneimg a {
        text-decoration: none;
        color: #000;
    }

    .addinput {
        height: 35px;
        width: 80%;
        margin-top: 20px;
        border-radius: 12px;
    }

    .addimg {
        width: 200px;
        border: #c7585c 1px solid;
        border-radius: 10px;
        display: inline-block;
        justify-content: center;
        align-items: center;
        /* 垂直居中 */
        text-align: center;
        /* 文字居中 */
    }

    /* 修改相册部分的样式 */
    .addimg {
        position: fixed;
        /* 使用 fixed 定位 */
        top: 50%;
        /* 垂直居中 */
        right: 80px;
        
        /* 移动到最左边 */
        transform: translateY(-50%);
        /* 纵向居中调整 */
        border: #c7585c 1px solid;
        border-radius: 10px;
        padding: 10px;
        background: rgba(232, 96, 96, 0.7);
        /* 背景颜色与导航栏保持一致 */
        width: 300px;
        /* 设置一个宽度 */
        height: auto;
        /* 高度自适应内容 */
        
    }

    .side-nav-item {
        margin-top: 20px;

    }

    .bane {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
    }

    .baneimg {
        position: relative;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .baneimg img {

        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .baneimg h1 p {
        position: absolute;
        bottom: 0;
        left: 0;

        background-color: rgba(0, 0, 0, 0.5);
        color: #fff;
        padding: 10px;
        font-size: 18px;
        transform: translateY(100%);
        transition: transform 0.4s ease;
    }

    .baneimg:hover {
        transform: scale(1.05);
    }

    .baneimg:hover img {
        transform: translateY(-10px);
    }

    .baneimg:hover h1 p {
        transform: translateY(0);
    }

    .updata {
        max-width: 30px;
        float: right;
    }

    .hidden {
            display: none;
        }
        .visible {
            display: block;
        }
        h1{
            
        }
</style>
<body>
<?php

// 检查是否有 albumId 参数并且不为空
if (isset($_GET['albumId']) && !empty($_GET['albumId'])) {
    // 修改操作
    $str = "修改相册";
    $submit = '';
    include './function.php';
$link=mysqlmodel();
$sql="SELECT *FROM albumme WHERE picid={$_GET['albumId']}";
show($link,$sql);
$result = show($link,$sql);
//var_dump($result);
$name = $result[0]['name'];
$picp = $result[0]['picp'];
$pic = '<img src="./thumb/s_'.$result[0]['picurl'].'" alt="">';
$action='do_addAlbum.php?albumId='.$_GET['albumId'];
$picSrc='<input tyoe="hidden" name="picSrc" value="'.$result[0]['picurl'].'">';
} else {
    // 添加操作
    $str = "创建相册";
    $submit = '<input type="submit" value="创建">';
    $name = '';
    $picp = '';
    $pic ='';
    $picSrc='';
    $action='submit.php';
}
?>

<section class="addimg" id="addAlbum">
        <form action="<?=$action?>" method="post" enctype="multipart/form-data">
            <input placeholder="请输入相册名" name="name" type="text" class="addinput" value="<?=$name?>"><br>
            <input placeholder="请输入相册介绍" name="picp" type="text" class="addinput" value="<?=$picp?>">
            <input type="file" class="side-nav-item"  name="albumPic"><?=$pic?><br>
            <?=$picSrc?>

            <button class="side-nav-item"><?php echo isset($_GET['albumId']) ? '修改相册' : '创建相册'; ?></button>
        </form>
    </section>
</body>
</html>