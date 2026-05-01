<?php
$picid = $picid ?? 0;
$name = $name ?? '';

if (!empty($picid)) {
    include './function.php';

    $link = mysqlModel();
    $sql = "SELECT * FROM picture WHERE pid={$picid}";
    $result = show($link, $sql);
} else {
    $result = [];
}

// 获取单张图片详情（大图查看模式）
$single_img = null;
if (isset($_GET['img']) && !empty($_GET['img']) && !empty($picid)) {
    include './function.php';
    $link = mysqlModel();
    $sql = "SELECT * FROM picture WHERE id={$_GET['img']} AND pid={$picid}";
    $single_result = show($link, $sql);
    if (is_array($single_result) && count($single_result) > 0) {
        $single_img = $single_result[0];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>相册 - <?=$name ?? ''?></title>
</head>
<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: Arial, sans-serif;
        background: #f5f5f5;
    }

    .top-bar {
        background: #c5464a;
        color: white;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .top-bar a {
        color: white;
        text-decoration: none;
        font-size: 14px;
    }

    .top-bar a:hover {
        text-decoration: underline;
    }

    .top-bar .title {
        font-size: 18px;
        font-weight: bold;
    }

    /* 大图查看模式 */
    .big-image-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 30px;
        min-height: 80vh;
    }

    .big-image-container img {
        max-width: 90vw;
        max-height: 75vh;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }

    .big-image-container .img-name {
        margin-top: 15px;
        font-size: 16px;
        color: #666;
    }

    .big-image-container .back-link {
        margin-top: 20px;
        padding: 10px 24px;
        background: #c5464a;
        color: white;
        border-radius: 6px;
        text-decoration: none;
    }

    .big-image-container .back-link:hover {
        background: #a33539;
    }

    /* 缩略图网格模式 */
    .bane {
        padding: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
    }

    .baneimg {
        width: 220px;
        border: 1px solid #ddd;
        border-radius: 10px;
        overflow: hidden;
        background: white;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: transform 0.2s;
        position: relative;
    }

    .baneimg:hover {
        transform: scale(1.03);
    }

    .baneimg img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        display: block;
    }

    .baneimg .p {
        padding: 8px;
        font-size: 13px;
        color: #333;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .dle {
        display: none;
        position: absolute;
        top: 5px;
        right: 5px;
        background: rgba(0,0,0,0.5);
        border-radius: 50%;
        padding: 4px;
    }

    .dle img {
        width: 24px;
        height: 24px;
    }

    .side-nav {
        position: fixed;
        top: 50%;
        right: 0;
        transform: translateY(-50%);
        background: rgba(232, 96, 96, 0.85);
        border-radius: 10px 0 0 10px;
        padding: 12px;
        z-index: 1000;
    }

    .side-nav-item {
        text-align: center;
        color: white;
        padding: 10px 14px;
        margin: 5px 0;
        cursor: pointer;
        background: rgba(255,255,255,0.15);
        border-radius: 6px;
        transition: background 0.3s;
        white-space: nowrap;
    }

    .side-nav-item:hover {
        background: #4895e7;
    }

    .side-nav-item a {
        color: white;
        text-decoration: none;
    }

    .addimg {
        position: fixed;
        top: 50%;
        right: 150px;
        transform: translateY(-50%);
        border: 1px solid #c7585c;
        border-radius: 10px;
        padding: 20px;
        background: rgba(232, 96, 96, 0.9);
        width: 280px;
        display: none;
        z-index: 1001;
    }

    .addimg input[type="text"],
    .addimg input[type="file"] {
        width: 100%;
        padding: 8px;
        margin: 8px 0;
        border: 1px solid #ddd;
        border-radius: 6px;
        box-sizing: border-box;
    }

    .addimg button {
        width: 100%;
        padding: 10px;
        background: #c5464a;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 15px;
    }

    .addimg button:hover {
        background: #a33539;
    }
</style>
</head>
<body>
    <?php if ($single_img): ?>
    <!-- 大图查看模式 -->
    <div class="top-bar">
        <a href="./index.php">首页</a>
        <span>&gt;</span>
        <a href="showp.php?picid=<?=$picid?>&name=<?=$name?>"><?=$name ?? ''?></a>
        <span>&gt;</span>
        <span class="title">查看图片</span>
    </div>
    <div class="big-image-container">
        <img src="./upload/<?=$single_img['name']?>" alt="<?=$single_img['name']?>">
        <p class="img-name"><?=$single_img['name']?></p>
        <a class="back-link" href="showp.php?picid=<?=$picid?>&name=<?=$name?>">← 返回相册</a>
    </div>
    <?php else: ?>
    <!-- 缩略图网格模式 -->
    <div class="top-bar">
        <a href="./index.php">首页</a>
        <span>&gt;</span>
        <span class="title"><?=$name ?? ''?></span>
    </div>
    <div class="bane">
        <?php
        if (isset($result) && is_array($result) && count($result) > 0) {
            foreach ($result as $k => $v) {
                $img_path = './upload/'.$v['name'];
                $str = <<<EOF
                <div class="baneimg">
                    <a href="showp.php?picid={$picid}&name={$name}&img={$v['id']}">
                        <img src="{$img_path}" alt="{$v['name']}">
                    </a>
                    <p class="p">{$v['name']}</p>
                    <a href="del.php?id={$v['id']}" class="dle"><img src="icon/删除.png" alt="删除"></a>
                </div>
                EOF;
                echo $str;
            }
        } else {
            echo '<p style="text-align:center;width:100%;color:#999;margin-top:100px;font-size:18px;">这个相册还没有照片，点右侧「添加照片」上传</p>';
        }
        ?>
    </div>

    <div class="side-nav">
        <div class="side-nav-item"><a href="index.php">我的相册</a></div>
        <div class="side-nav-item" id="createAlbum">添加照片</div>
        <div class="side-nav-item" id="box3">删除图片</div>
    </div>
    <section class="addimg" id="addAlbum">
        <form action="do_addupload.php?picid=<?=$picid?>&name=<?=$name?>" method="post" enctype="multipart/form-data">
            <p style="color:white;font-size:16px;margin-bottom:10px;">上传照片</p>
            <input type="file" name="name" required>
            <button type="submit">添加图片</button>
        </form>
    </section>
    <?php endif; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var btn = document.getElementById("createAlbum");
            if (btn) {
                btn.onclick = function() {
                    var addAlbum = document.getElementById('addAlbum');
                    if (addAlbum.style.display === 'block') {
                        addAlbum.style.display = 'none';
                    } else {
                        addAlbum.style.display = 'block';
                    }
                };
            }

            var btn3 = document.getElementById("box3");
            if (btn3) {
                btn3.onclick = function () {
                    var dle = document.getElementsByClassName("dle");
                    Array.from(dle).forEach(function(element) {
                        element.style.display = element.style.display === 'block' ? 'none' : 'block';
                    });
                };
            }
        });
    </script>
</body>
</html>
