<?php
/**
 * Class VSFile
 */
require_once VS_VENDOR_PATH . 'JBZoo-Utils' . DS . 'src' . DS . 'FS' . PHP_EXT;

class VSFile
{
    // public static function create($folder, $mode = 0777, $recursive = true)
    // {
    //     mkdir($folder, $mode, $recursive);
    // }

    public static function getEntityPath($className = "")
    {
        $entityName = VSString::getEntityName($className);

        $reflector = new ReflectionClass($className);

        // First check if entity is in same folder with model called it
        $callerPath = VSDir::getPath($reflector->getFileName());
        $entityPath = $callerPath . DS . $entityName . PHP_EXT;

        if (file_exists($entityPath)) {
            return $entityPath;
        }

        // If not, check if entity is in same folder with parent model
        $parentClass = $reflector->getParentClass();
        $parentPath  = VSDir::getPath($parentClass->getFileName());
        $entityPath  = $parentPath . DS . $entityName . PHP_EXT;
        if (file_exists($entityPath)) {
            return $entityPath;
        }

        // Still not exists? Just gen VSEntity
        return VS_LIBS_PATH . ENTITY . DS . VS . ENTITY . PHP_EXT;
    }

    public static function getClassPath($className)
    {
        $reflector = new ReflectionClass($className);
        return $reflector->getFileName();
    }

    public static function read($file)
    {
        if (($handle = fopen($file, 'r')) == false) {
            return false;
        }

        if (($contents = fread($handle, filesize($file))) == false) {
            return false;
        }

        fclose($handle);
        return $contents;
    }

    public static function write($file, $contents, $flag = 'w+')
    {
        if (($handle = fopen($file, $flag)) == false) {
            return false;
        }

        if (fwrite($handle, $contents) == false) {
            return false;
        }

        return true;
    }

    public static function searchR($folder, $pattern = null, $depth = -1, $flags = \RecursiveIteratorIterator::SELF_FIRST)
    {
        $dir_iter  = new \RecursiveDirectoryIterator($folder, \FilesystemIterator::SKIP_DOTS);
        $flat_iter = new \RecursiveIteratorIterator($dir_iter, $flags);
        $flat_iter->setMaxDepth($depth);
        if (is_null($pattern)) {
            return $flat_iter;
        } else {
            return new \RegexIterator($flat_iter, $pattern);
        }

    }

    public static function search($folder, $pattern = null)
    {
        return self::searchR($folder, $pattern, 0);
    }

    public static function deleteR($folder, $pattern = null, $depth = -1)
    {
        foreach (self::searchR($folder, $pattern, $depth, \RecursiveIteratorIterator::CHILD_FIRST) as $file) {
            if ($file->isFile()) {
                unlink($file);
            } elseif ($file->isDir()) {
                @rmdir($file);
            }

        }
    }

    public static function delete($folder_or_file, $pattern = null)
    {
        if (is_file($folder_or_file)) {
            unlink($folder_or_file);
        } else {
            self::deleteR($folder_or_file, $pattern, 0);
        }

    }

    public static function md5($filePath = '')
    {
        if (!file_exists($filePath)) {
            return false;
        }

        return md5_file($filePath);

    }

    public function cleanTmpFiles($path)
    {
        $listFiles = Dir::all($path);

        $total = count($listFiles);

        if (isset($listFiles[0])) {
            for ($i = 0; $i < $total; $i++) {
                $theName = $listFiles[$i];

                if (preg_match('/.*?\.(txt|zip|rar|jpg|bmp|png|gif)/i', $theName)) {
                    unlink($path . $theName);
                }

            }
        }

        if (is_dir($path . 'thumbnail')) {
            Dir::remove($path . 'thumbnail');

            mkdir($path . 'thumbnail');
        }

    }

    public static function unzipModule($fullPath, $remove = 'no')
    {
        if (!preg_match('/.*?\.(zip|rar)/i', $fullPath)) {
            return false;
        }

        $zip = new Unzip($fullPath);

        $zip->extract();

        if ($remove != 'no') {
            unlink($fullPath);
        }

        $dirPath = dirname($fullPath) . '/';

        $listFiles = Dir::listFiles($dirPath);

        return $listFiles;

    }
    public static function downloadModule($fileUrl, $savePath, $unzip = 'no')
    {
        // self::uploadFromUrl($fileUrl,$savePath);

        $imgData = Http::getDataUrl($fileUrl);

        // $fileName=basename($fileUrl);

        $fileName = PluginStoreApi::getFileName($fileUrl);

        $fullPath = ROOT_PATH . $savePath . $fileName;

        File::create($fullPath, $imgData);

        if ($unzip != 'no') {
            $listFiles = self::unzipModule($fullPath, 'yes');

            return $listFiles;
        }

        return $savePath . $fileName;

    }

    public static function uploadMultiModule($keyName = 'theFile', $savePath = 'contents/plugins/')
    {
        $resultData = self::uploadMultiple($keyName, $savePath);

        $total = count($resultData);

        for ($i = 0; $i < $total; $i++) {
            if (isset($resultData[$i][4])) {
                $thisPath = ROOT_PATH . $resultData[$i];

                self::unzipModule($thisPath, 'yes');
            }

        }
    }

    public static function exists($filePath = '')
    {
        if (isset($filePath[1]) && file_exists($filePath)) {
            return true;
        }

        return false;
    }

    public static function create($filePath = '', $fileData = '', $writeMode = 'w')
    {
        $path = dirname($filePath);

        if (!is_dir($path)) {
            VSDir::create($path);
        }

        if (file_exists($filePath)) {
            chmod($filePath, 0666);
        }

        $fp = fopen($filePath, $writeMode);
        fwrite($fp, $fileData);
        fclose($fp);

        chmod($filePath, 0644);

    }

    public static function writeoverride($filePath = '', $fileData = '')
    {
        self::create($filePath, $fileData);
    }

    // public static function write($filePath = '', $fileData = '')
    // {
    //     self::create($filePath, $fileData, 'a');
    // }

    // public static function read($filePath = '')
    // {
    //
    //     if (file_exists($filePath)) {
    //         $data = file_get_contents($filePath);
    //
    //         return $data;
    //     }
    //
    //     return false;
    // }

    public static function readallline($filePath = '')
    {
        if (file_exists($filePath)) {
            $data = file($filePath);

            return $data;
        }

        return false;
    }

    public static function getcontenttype($filePath = '')
    {
        /*
        'application/octet-stream'

        $mime_types = array(

        'txt' => 'text/plain',
        'htm' => 'text/html',
        'html' => 'text/html',
        'php' => 'text/html',
        'css' => 'text/css',
        'js' => 'application/javascript',
        'json' => 'application/json',
        'xml' => 'application/xml',
        'swf' => 'application/x-shockwave-flash',
        'flv' => 'video/x-flv',

        // images
        'png' => 'image/png',
        'jpe' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'jpg' => 'image/jpeg',
        'gif' => 'image/gif',
        'bmp' => 'image/bmp',
        'ico' => 'image/vnd.microsoft.icon',
        'tiff' => 'image/tiff',
        'tif' => 'image/tiff',
        'svg' => 'image/svg+xml',
        'svgz' => 'image/svg+xml',

        // archives
        'zip' => 'application/zip',
        'rar' => 'application/x-rar-compressed',
        'exe' => 'application/x-msdownload',
        'msi' => 'application/x-msdownload',
        'cab' => 'application/vnd.ms-cab-compressed',

        // audio/video
        'mp3' => 'audio/mpeg',
        'qt' => 'video/quicktime',
        'mov' => 'video/quicktime',

        // adobe
        'pdf' => 'application/pdf',
        'psd' => 'image/vnd.adobe.photoshop',
        'ai' => 'application/postscript',
        'eps' => 'application/postscript',
        'ps' => 'application/postscript',

        // ms office
        'doc' => 'application/msword',
        'rtf' => 'application/rtf',
        'xls' => 'application/vnd.ms-excel',
        'ppt' => 'application/vnd.ms-powerpoint',

        // open office
        'odt' => 'application/vnd.oasis.opendocument.text',
        'ods' => 'application/vnd.oasis.opendocument.spreadsheet',
        );

         */

        if (file_exists($filePath)) {
            return mime_content_type($filePath);
        }

        return false;
    }

    public static function getmodifytime($filePath = '')
    {
        if (file_exists($filePath)) {
            return filemtime($filePath);
        }

        return false;
    }

    public static function getcreatetime($filePath = '')
    {
        if (file_exists($filePath)) {
            return fileatime($filePath);
        }

        return false;
    }

    public static function getName($fileName = '')
    {
        if (!empty($fileName)) {
            return strstr($fileName, self::getExtension($fileName, true), true);
        }

        return false;
    }

    public static function getExtension($fileName = '', $dot = false)
    {
        if (preg_match('/\.(\w+)$/i', $fileName, $matches)) {
            return $dot ? $matches[0] : $matches[1];
        }

        return false;
    }

    public static function getsize($filePath = '')
    {
        if (file_exists($filePath)) {
            return filesize($filePath);
        }

        return false;

    }

    public static function download($filePath, $fileName = '')
    {
        if (isset($fileName[2])) {
            preg_match('/\.(\w+)$/i', $filePath, $matches);

            $fileName = Url::makeFriendly($fileName) . '.' . $matches[1];
        } else {
            $fileName = basename($filePath);
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=' . $fileName);
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filePath));
        ob_clean();
        flush();
        readfile($filePath);
        exit;
    }

    public static function move($fileSource = '', $fileDesc = '')
    {
        if (file_exists($fileSource)) {
            if (file_exists($fileDesc)) {
                unlink($fileDesc);
            }

            copy($fileSource, $fileDesc);

            unlink($fileSource);

            return true;
        }

        return false;

    }

    public static function copy($fileSource = '', $fileDesc = '')
    {
        if (file_exists($fileSource)) {
            if (file_exists($fileDesc)) {
                unlink($fileDesc);
            }

            copy($fileSource, $fileDesc);

            return true;
        }

        return false;

    }

    public static function fullCopy($source, $target)
    {
        if (is_dir($source)) {
            @mkdir($target);
            $d = dir($source);
            while (false !== ($entry = $d->read())) {
                if ($entry == '.' || $entry == '..') {
                    continue;
                }
                $Entry = $source . '/' . $entry;
                if (is_dir($Entry)) {
                    self::fullCopy($Entry, $target . '/' . $entry);
                    continue;
                }
                copy($Entry, $target . '/' . $entry);
            }

            $d->close();
        } else {
            copy($source, $target);
        }
    }

    public static function rename($oldName = '', $newName = '')
    {
        if (file_exists($oldName)) {
            $dir = dirname($oldName);

            rename($oldName, $dir . '/' . $newName);

            return true;
        }

        return false;

    }

    public static function name($Url = '')
    {
        return basename($Url);
    }

    public static function upload($keyName = 'image', $shortPath = 'uploads/files/')
    {
        $name = $_FILES[$keyName]['name'];

        if (!preg_match('/^.*?\.(\w+)$/i', $name, $match)) {
            return false;
        }

        $shortPath .= Http::get('host') . '/';

        $newName = String::randNumber(10);

        $shortPath .= $newName;

        if (!is_dir($shortPath)) {
            Dir::create(ROOT_PATH . $shortPath);
        }

        $shortPath .= '/' . $name;

        $fullPath = ROOT_PATH . $shortPath;

        move_uploaded_file($_FILES[$keyName]['tmp_name'], $fullPath);

        return $shortPath;
    }

    public static function uploadMultiple($keyName = 'image', $shortPath = 'uploads/files/')
    {
        $name = $_FILES[$keyName]['name'][0];

        $resultData = array();

        if (!preg_match('/^.*?\.\w+$/i', $name)) {
            return false;
        }

        $shortPath .= Http::get('host') . '/';

        if (!is_dir($shortPath)) {
            Dir::create(ROOT_PATH . $shortPath);
        }

        $total = count($_FILES[$keyName]['name']);

        $tmpShortPath = '';

        for ($i = 0; $i < $total; $i++) {
            $tmpShortPath = $shortPath;

            if (!preg_match('/.*?\.(\w+)/i', $_FILES[$keyName]['name'][$i], $matchName)) {
                continue;
            }

            $newName = String::randNumber(10);

            $theName = $_FILES[$keyName]['name'][$i];

            $tmpShortPath .= $newName;

            mkdir(ROOT_PATH . $tmpShortPath);

            $tmpShortPath .= '/' . $theName;

            $resultData[$i] = $tmpShortPath;

            $fullPath = ROOT_PATH . $tmpShortPath;

            move_uploaded_file($_FILES[$keyName]['tmp_name'][$i], $fullPath);
        }

        return $resultData;
    }

    public static function uploadFromUrl($imgUrl, $shortPath = 'uploads/files/')
    {
        $imgUrl = trim($imgUrl);

        if (!preg_match('/^http.*?\.(\w+)/i', $imgUrl, $match)) {
            return false;
        }

        $shortPath .= Http::get('host') . '/';

        if (!is_dir($shortPath)) {
            Dir::create(ROOT_PATH . $shortPath);
        }

        $newName = String::randNumber(10);

        $shortPath .= $newName;

        mkdir(ROOT_PATH . $shortPath);

        $shortPath .= '/' . basename($imgUrl);

        $fullPath = ROOT_PATH . $shortPath;

        $imgData = Http::getDataUrl($imgUrl);

        File::create($fullPath, $imgData);

        return $shortPath;
    }

    public static function remove($filePath)
    {
        if (preg_match('/.*?\.\w+/i', $filePath) && file_exists($filePath)) {
            unlink($filePath);

            $filePath = dirname($filePath);

            if (file_exists($filePath . '/index.html')) {
                unlink($filePath . '/index.html');
            }

            rmdir($filePath);
        }
    }

    public static function removeOnly($filePath)
    {
        if (preg_match('/.*?\.\w+/i', $filePath) && file_exists($filePath)) {
            unlink($filePath);
        }
    }

    public static function filterFileName($fileName)
    {
        $fileNameSafe = preg_replace('/[^a-zA-Z0-9_\.]+/', '-', $fileName);
        $ext          = self::getExtension($fileNameSafe, true);

        if ($fileNameSafe === "-$ext") {
            return md5($fileName) . $ext;
        }

        if (strlen($fileNameSafe) > 255) {
            $name = self::getName($fileNameSafe);

            return substr($name, 0, (250 - strlen($ext))) . $ext;
        }

        return $fileNameSafe;
    }

    /**
     * Formats the value like a 'human-readable' file size (i.e. '13 KB', '4.1 MB', '102 bytes', etc).
     *
     * @param     $bytes
     * @param int $decimalPlaces
     * @param int $bytesInKB
     * @return string
     */
    public static function formatSize($bytes, $decimalPlaces = 0, $bytesInKB = 1024)
    {
        $bytesInTB = $bytesInKB * $bytesInKB * $bytesInKB * $bytesInKB;
        $bytesInGB = $bytesInKB * $bytesInKB * $bytesInKB;
        $bytesInMB = $bytesInKB * $bytesInKB;

        if ($bytes >= $bytesInTB) {
            $bytes = number_format($bytes / $bytesInTB, $decimalPlaces) . ' TB';
        } elseif ($bytes >= $bytesInGB) {
            $bytes = number_format($bytes / $bytesInGB, $decimalPlaces) . ' GB';
        } elseif ($bytes >= $bytesInMB) {
            $bytes = number_format($bytes / $bytesInMB, $decimalPlaces) . ' MB';
        } elseif ($bytes >= $bytesInKB) {
            $bytes = number_format($bytes / $bytesInKB, $decimalPlaces) . ' KB';
        } elseif ($bytes > 1) {
            $bytes = $bytes . ' bytes';
        } elseif ($bytes == 1) {
            $bytes = $bytes . ' byte';
        } else {
            $bytes = '0 bytes';
        }
        return $bytes;
    }
}
