<?php
// 单照片上传
function upload($pic, $path = './upload', $size = 100000000, array $type = array('image/jpeg', 'image/png', 'image/gif')) {
    $file = $_FILES[$pic];
    $info = [];
    if ($file['error'] > 0) {
        switch ($file['error']) {
            case 1:
                return '上传文件超过了upload_max_filesize大小';
            case 2:
                return '上传文件超过了file_max_size大小';
            case 3:
                return '只有部分文件被上传';
            case 4:
                return '没有文件上传';
            case 6:
                return '找不到临时目录';
            case 7:
                return '文件写入失败';
        }
    }
    if ($file['size'] > $size) {
        return '文件过大';
    }
    if (!in_array($file['type'], $type)) {
        return '文件类型不合法';
    }
    // 上传路径
    $path = rtrim($path, '/\\') . '/';
    if (!file_exists($path)) {
        mkdir($path, 0777, true);
    }
    // 重新上传文件
    $suffix = strrchr($file['name'], '.');
    do {
        $newName = md5(uniqid() . mt_rand(1, 1000) . time()) . $suffix;
    } while (file_exists($path . $newName));
    if (move_uploaded_file($file['tmp_name'], $path . $newName)) {
        $info['name'] = $newName;
        $info['path'] = $path;
        $info['pathName'] = $path . $newName;
    }
    return $info;
}

// 多图片上传
function uploads($pics, $path = './upload', $size = 1000000, array $type = array('image/jpeg', 'image/png', 'image/gif')) {
    $files = $_FILES[$pics];
    $info = [];

    for ($i = 0; $i < count($files['name']); $i++) {
        $fileError = $files['error'][$i];
        $fileSize = $files['size'][$i];
        $fileType = $files['type'][$i];
        $fileName = $files['name'][$i];
        $fileTmpName = $files['tmp_name'][$i];

        if ($fileError > 0) {
            switch ($fileError) {
                case 1:
                    $info[] = '文件 ' . $fileName . ' 上传超过了upload_max_filesize大小';
                    continue 2;
                case 2:
                    $info[] = '文件 ' . $fileName . ' 上传超过了file_max_size大小';
                    continue 2;
                case 3:
                    $info[] = '文件 ' . $fileName . ' 只有部分文件被上传';
                    continue 2;
                case 4:
                    $info[] = '文件 ' . $fileName . ' 没有文件上传';
                    continue 2;
                case 6:
                    $info[] = '文件 ' . $fileName . ' 找不到临时目录';
                    continue 2;
                case 7:
                    $info[] = '文件 ' . $fileName . ' 文件写入失败';
                    continue 2;
            }
        }
        if ($fileSize > $size) {
            $info[] = '文件 ' . $fileName . ' 过大';
            continue;
        }
        if (!in_array($fileType, $type)) {
            $info[] = '文件 ' . $fileName . ' 类型不合法';
            continue;
        }
        // 上传路径
        $path = rtrim($path, '/\\') . '/';
        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }
        // 重新上传文件
        $suffix = strrchr($fileName, '.');
        do {
            $newName = md5(uniqid() . mt_rand(1, 1000) . time()) . $suffix;
        } while (file_exists($path . $newName));
        if (move_uploaded_file($fileTmpName, $path . $newName)) {
            $info[] = [
                'name' => $newName,
                'path' => $path,
                'pathName' => $path . $newName,
            ];
        } else {
            $info[] = '文件 ' . $fileName . ' 上传失败';
        }
    }
    return $info;
}

// 图片缩放
function thumb($srcImg, $path, $w, $h, $pre = 's_') {
    $suffix = strtolower(trim(strrchr($srcImg, '.'), '.'));
    if ($suffix == 'jpg') {
        $suffix = 'jpeg';
    }
    $supportedFormats = ['jpeg', 'png', 'gif'];
    if (!in_array($suffix, $supportedFormats)) {
        return '不支持的图片格式';
    }

    $func = 'imagecreatefrom' . $suffix;
    if (!function_exists($func)) {
        return '不支持的图片格式';
    }

    $srcImage = $func($srcImg);
    if (!$srcImage) {
        return '无法加载源图像';
    }

    $srcWidth = imagesx($srcImage);
    $srcHeight = imagesy($srcImage);

    $thumbImage = imagecreatetruecolor($w, $h);
    if (!$thumbImage) {
        return '无法创建缩略图图像';
    }

    if (!imagecopyresampled($thumbImage, $srcImage, 0, 0, 0, 0, $w, $h, $srcWidth, $srcHeight)) {
        return '无法调整图像大小';
    }

    $saveFunc = 'image' . $suffix;
    $savePath = rtrim($path, '/\\') . '/' . $pre . basename($srcImg);
    if (!$saveFunc($thumbImage, $savePath)) {
        return '无法保存缩略图图像';
    }

    imagedestroy($srcImage);
    imagedestroy($thumbImage);

    return $savePath;
}

// 对数据的增删改查
function mysqlmodel() {
    include './config.php';
    $link = @mysqli_connect(HOST, USER, PWD, DBNAME);
    if (!$link) {
        return false;
    }
    mysqli_set_charset($link, CHARSET);
    return $link;
}

function insert($link, $sql) {
    $result = mysqli_query($link, $sql);
    if ($result && mysqli_affected_rows($link) > 0) {
        return mysqli_insert_id($link);
    } else {
        return false;
    }
}

function update($link, $sql) {
    $result = mysqli_query($link, $sql);
    if ($result && mysqli_affected_rows($link) > 0) {
        return mysqli_affected_rows($link);
    } else {
        return false;
    }
}

function del($link, $sql) {
    $result = mysqli_query($link, $sql);
    if ($result && mysqli_affected_rows($link) > 0) {
        return mysqli_affected_rows($link);
    } else {
        return false;
    }
}

function show($link, $sql) {
    $arr = [];
    $result = mysqli_query($link, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $arr[] = $row;
        }
        return $arr;
    } else {
        return false;
    }
}
?>
