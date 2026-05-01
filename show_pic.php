<?php

if (isset($_GET['picid']) && !empty($_GET['picid'])) {
    include './function.php';
    //$name=$_GET['name']

    $link = mysqlModel();
    $sql = "SELECT * FROM picture WHERE pid={$_GET['picid']}";
    $result =show($link, $sql);

//     if ($result === false) {
//         echo '<script>alert("查询失败，请重试");location="./index.php"</script>';
//         die();
//     }
// } else {
//     echo '<script>alert("条件错误，请重试");location="./index.php"</script>';
//     die();
//var_dump($result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
     img{
        height: 100px;
        width: 100px;
    }
    * {
        box-sizing: border-box;  /*宽度和高度会包括内边距和边框*/
    }


div.search {
    padding: 10px 0;
    height: 50px;
}

form {
    position: relative;
    width: 300px;
    margin: 0 auto;  /*设置宽度后，居中*/
}

input,button {
    border: none;   /*无边框样式；元素的总宽度和高度包括边框的宽度 */
    outline: none;  /*无轮廓样式；轮廓是在元素周围绘制的一条线，在边框之外并且可能与其他内容重叠，以凸显元素，元素的总宽度和高度不受轮廓线宽度的影响。*/
}

.search input {
    width: 100%;
    height: 42px;
    padding-left: 13px;
    border: 2px solid #c5464a;
    border-radius: 19px;   /*border-radius 属性用于向元素添加圆角边框：*/
    background: transparent;  /*背景透明*/
}

.search button {
    height: 42px;
    width: 42px;
    cursor: pointer;  /*cursor属性定义了鼠标指针放在一个元素边界范围内时所用的光标形状*/
    position: absolute;
    background: #c5464a;
    border-radius: 0 19px 19px 0;
    width: 60px;
    right: 0;
}
.search button:hover {
    background-color: #c7585c;  /*点击搜索按钮时的背景颜色*/
}

/* 在<button>元素后面插入内容，并设置所插入内容的样式： */
.search button:before {
    content: "搜索";  /*插入的内容*/
    font-size: 13px;  /*插入内容的字体大小*/
    color: #F9F0DA;  /*插入内容的字体颜色*/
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

    .bane{
        margin-top: 50px;
        height: 900px;
        width: 95%;
        border: #c7585c 1px solid;
    }
    .baneimg{
        margin-top: 50px;
        margin-left: 50px;
        height: 250px;
        width: 200px;
        border: #6a11d6 1px solid;
        display:inline-block;
        justify-content: center; 
        align-items: center; /* 垂直居中 */
        border-radius: 12px;

        text-align: center; /* 文字居中 */
    }
    
.baneimg img {
    max-width: 100%; /* 确保图片不会超出容器宽度 */
    height: 100px; /* 保持图片的宽高比 */
}
#icon{
    height:auto;
}
a{
    color:black;
    text-decoration:none;
}
.baneimg a{
color: black;
}
.addinput{
height: 35px;
width: 80%;
margin-top: 20px;
border-radius: 12px;
}
.addimg{
width: 200px;
border: #c7585c 1px solid;
border-radius: 10px;
display
;
justify-content: center;
align-items: center; 
text-align: center; 
}

.addimg {
position: fixed; 
top: 50%; 
right: 150px; 
transform: translateY(-50%);
border: #c7585c 1px solid;
border-radius: 10px;
padding: 10px;
background: rgba(232, 96, 96, 0.7); 
width: 300px; 
height: auto;
display: none;
}
.side-nav-item{
margin-top: 20px;

}
.updata {
max-width: 30px;
height: 100px;
float: right;
margin-top: -60px;
}


.dle {
    display:none;
}

.p{
    margin-top: 70px;
    overflow: hidden;
   white-space:nowrap;
   text-overflow:ellipsis;
}
.baneimg img{
    margin-top: 20px;
}
</style>
<body>
<?php
        $sqll="SELECT picp FROM albumme WHERE picid={$_GET['picid']}";
        $resultt = show($link, $sqll);
        //var_dump($resultt);
        echo "<h1>{$resultt[0]["picp"]}</h1>";
        ?>

    <div><a href="./index.php">首页</a>><a href=""><?=$_GET['name']?></a></div>
    <div class="bane">
        <?php
    
        if (is_array($result) && count($result) > 0) {
            foreach ($result as $k => $v) {
                $path = './upload/'.$v['name']; // 假设图片路径存储在数据库的path字段中
                //echo $path;
                $str = <<<EOF
                <div class="baneimg">
                    <a href="showp.php?picid={$_GET['picid']}&name={$_GET['name']}">
                        <img src="{$path}" alt="">
                        <p class="p" title="{$v['name']}">{$v['name']}</p>
                        <a href="del.php?id={$v['id']}" class="updata dle"><img id="icon" src="icon/删除.png" alt=""></a>
                    </a>
                </div>
                EOF;

                echo $str;
            }
        } else {
            echo '<p style="text-align:center;width:100%;color:#999;margin-top:100px;font-size:18px;">这个相册还没有照片，点右侧「添加照片」上传</p>';
        }
        ?>
    </div>
    <!-- 侧边栏 -->
    <div class="side-nav">
        <div class="side-nav-item" onclick="scrollToSection('box1')"><a href="index.php">我的相册</a></div>
        <div class="side-nav-item" id="createAlbum" onclick="scrollToSection('box2')">添加照片</div>
        <div class="side-nav-item" onclick="scrollToSection('box3')" id="box3">删除图片</div>
    </div>
    <section class="addimg" id="addAlbum">
        <form action="do_addupload.php?picid=<?=$_GET['picid']?>&&name=<?=$_GET['name']?>"  method="post" enctype="multipart/form-data">
            <input type="file" name="name" class="side-nav-item">
            <button class="side-nav-item">添加图片</button>
        </form>
    </section>
    <script>
        // 点击跳转
        function scrollToSection(sectionId) {
            document.getElementById(sectionId).scrollIntoView({ behavior: 'smooth' });
        }

        window.onscroll = function () {
            let sections = ['box1', 'box2', 'box3', 'box4'];
            sections.forEach(section => {
                let element = document.getElementById(section);
                let position = element.getBoundingClientRect();
                if (position.top <= 150 && position.bottom >= 150) {
                    document.querySelectorAll('.side-nav-item').forEach(div => {
                        div.classList.remove('active');
                    });
                    document.querySelector(`.side-nav-item[onclick="scrollToSection('${section}')"]`).classList.add('active');
                }
            });
        };

        document.addEventListener('DOMContentLoaded', function() {
            var btn = document.getElementById("createAlbum");
            btn.onclick = function() {
                var addAlbum = document.getElementById('addAlbum');
                if (addAlbum.style.display === 'block') {
                    addAlbum.style.display = 'none';
                } else {
                    addAlbum.style.display = 'block';
                }
            };

            var btn3 = document.getElementById("box3");
            btn3.onclick = function () {
                var dle = document.getElementsByClassName("dle");
                Array.from(dle).forEach(function(element) {
                    if (element.style.display === 'block') {
                        element.style.display = 'none';
                    } else {
                        element.style.display = 'block';
                    }
                });
            }
        });
    </script>
</body>
</html>
