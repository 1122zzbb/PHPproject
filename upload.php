<?php
function upload($pic, $path = './upload', $size = 1000000, array $type = array('image/jpeg', 'image/png', 'image/gif')){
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
?>
