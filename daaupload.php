<?php
function uploadMultiple($pics, $path = './upload', $size = 1000000, array $type = array('image/jpeg', 'image/png', 'image/gif')) {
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
                    continue;
                case 2:
                    $info[] = '文件 ' . $fileName . ' 上传超过了file_max_size大小';
                    continue;
                case 3:
                    $info[] = '文件 ' . $fileName . ' 只有部分文件被上传';
                    continue;
                case 4:
                    $info[] = '文件 ' . $fileName . ' 没有文件上传';
                    continue;
                case 6:
                    $info[] = '文件 ' . $fileName . ' 找不到临时目录';
                    continue;
                case 7:
                    $info[] = '文件 ' . $fileName . ' 文件写入失败';
                    continue;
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
?>
