<?php
/**
 * Class VSDir
 * @category Library
 * @package Dir
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once __DIR__.DS."VSDirectoryEntity".PHP_EXT;
// require_once VS_VENDOR_PATH . 'path-util' . DS . 'src' . DS . 'Url' . PHP_EXT;
// require_once VS_VENDOR_PATH . 'path-util' . DS . 'src' . DS . 'Path' . PHP_EXT;
// use Webmozart\PathUtil\Path;

class VSDir
{
    /**
     * Get the path to directory of a file.
     * @param $filePath (string) - a path to file
     * @return string - path of directory that hold the file
     */
    public static function getPath($filePath = "")
    {
        return dirname($filePath);
    }

    /**
     * Get path to directory that hold a class
     * @param $className (string) - Class name to get directory path
     * @return string - path to directory that hold class
     */
    public static function getClassPath($className = "")
    {
        $reflector = new ReflectionClass($className);
        return self::getPath($reflector->getFileName());
    }

    /**
     * Checks whether a directory exists
     * @param  string $dirPath Path to the directory
     * @return boolean Return TRUE if the directory specified by $dirPath exists, FALSE otherwise
     */
    public static function exists($dirPath)
    {
        $dirPath = VSString::rightTrim($dirPath,"/");
        return (self::valid($dirPath) && file_exists($dirPath));
    }

    public static function make($dirPath)
    {
        $dirPath = VSString::rightTrim($dirPath,"/");
        if (!self::exists($dirPath)) {
            mkdir($dirPath, 0755, true); // create folder
        }
    }

    public static function md5($dir)
    {
        if (!is_dir($dir)) {
            return false;
        }

        $filemd5s = array();
        $d        = dir($dir);

        while (false !== ($entry = $d->read())) {
            if ($entry != '.' && $entry != '..') {
                if (is_dir($dir . '/' . $entry)) {
                    $filemd5s[] = self::md5($dir . '/' . $entry);
                } else {
                    $filemd5s[] = md5_file($dir . '/' . $entry);
                }
            }
        }
        $d->close();

        return md5(implode('', $filemd5s));
    }

    public static function copy($source, $dest)
    {
        // Dir::copy(ROOT_PATH.'application/lang/',ROOT_PATH.'caches/');
        if (is_dir($source)) {
            $dir_handle = opendir($source);
            while ($file = readdir($dir_handle)) {
                if ($file != "." && $file != "..") {
                    if (is_dir($source . "/" . $file)) {
                        if (!is_dir($dest . "/" . $file)) {

                            mkdir($dest . "/" . $file);
                        }
                        self::copy($source . "/" . $file, $dest . "/" . $file);
                    } else {
                        copy($source . "/" . $file, $dest . "/" . $file);
                    }
                }
            }
            closedir($dir_handle);
        } else {
            copy($source, $dest);
        }
    }

    public static function remove($path)
    {
        // Dir::remove(ROOT_PATH.'test');
        $replaces = array(
            '/\/+/i' => '/',
        );

        $path = preg_replace(array_keys($replaces), array_values($replaces), $path);

        if ($path == VS_ROOT_PATH) {
            return false;
        }
        // Prevent to delete folder in root and out side of root
        // Only can delete from 2nd level
        $rootDepth = substr_count(VS_ROOT_PATH, "/");
        $pathDepth = substr_count($path, "/");
        if ($pathDepth <= ($rootDepth + 1)) {
            return false;
        }

        if (preg_match('/\.\./', $path)) {
            return false;
        }

        if (is_dir($path) === true) {
            $files = array_diff(scandir($path), array('.', '..'));

            foreach ($files as $file) {
                self::remove(realpath($path) . '/' . $file);
            }

            return rmdir($path);
        } else if (is_file($path) === true) {
            return unlink($path);
        }

        return false;
    }

    public static function create($dirPath = '')
    {
        $filterPath = str_replace(VS_ROOT_PATH, '', $dirPath);

        if (preg_match_all('/([a-zA-Z0-9_\.\-\_]+)/i', $filterPath, $matches)) {
            $total = count($matches[1]);

            $megerPath = VS_ROOT_PATH;

            for ($i = 0; $i < $total; $i++) {
                $megerPath = $megerPath . '/' . $matches[1][$i];

                if (!is_dir($megerPath)) {
                    mkdir($megerPath);
                    // mkdir($megerPath . '/index.html', '');
                }

            }
        } else {
            mkdir($dirPath);
            // mkdir($dirPath . '/index.html', '');
        }

    }

    /**
     * Check if a specified path is a directory.
     * @param  string $path
     * @return boolean
     */
    public static function valid($path = "") {
        return is_dir($path);
    }

    /**
     * Get all directories from a path.
     * @param  string $path - Directory path.
     * @return array - List of directories.
     */
    public static function allDir($path = "", $recursive = false)
    {
        if(!self::valid($path)) {
            throw new VSException(__METHOD__." - Path you specified is not a directory");
        }

        $directories = array();
        $ffs = scandir($path);
        foreach ($ffs as $ff) {
            $dirPath = $path.DS.$ff;
            if ($ff == '.' || $ff == '..' || !self::valid($dirPath)) continue;

            $directory = new VSDirectoryObject($ff, $dirPath);
            $directories[] = $directory;

            if(!$recursive) continue;

            $subDirectories = self::allDir($dirPath);
            $directory->addChildren($subDirectories);
        }

        return $directories;
    }

    public static function all($path = '', $recursive = false)
    {
        $path = VSString::rightTrim($path,"/");
        if (!self::valid($path)) {
            throw new VSException(__METHOD__." - Path you specified is not a directory");
        }

        $objects = array();
        $ffs = scandir($path);
        foreach ($ffs as $ff) {
            $isDirectory = false;
            $dirPath = $path.DS.$ff;
            if ($ff == '.' || $ff == '..') continue;

            if(self::valid($dirPath)) {
                $object = new VSDirectoryObject($ff, $dirPath);
                $isDirectory = true;
            }
            else $object = new VSFileObject($ff,$dirPath);

            $objects[] = $object;

            if(!$isDirectory || !$recursive) continue;

            $subObjects = self::all($dirPath, $recursive);
            $object->addChildren($subObjects);
        }

        return $objects;
    }

    public static function listMatch($pattern)
    {
        // $listTxt=listMatch("*.txt");

        $dataMatches = glob($pattern);

        return $dataMatches;
    }

    public static function listDir($dirPath = '')
    {
        if (is_dir($dirPath)) {
            $files = scandir($dirPath);

            $total = count($files);

            $dir = array();

            for ($i = 0; $i < $total; $i++) {
                if (preg_match('/^[a-zA-Z0-9_\-\_\s]+$/i', $files[$i])) {
                    $dir[] = $files[$i];
                }

            }

            return $dir;
        }

        return false;
    }

    public static function listFiles($dirPath = '')
    {
        if (is_dir($dirPath)) {
            $files = scandir($dirPath);

            $total = count($files);

            $dir = array();

            for ($i = 0; $i < $total; $i++) {
                if (preg_match('/^.*?\.\w+$/i', $files[$i])) {
                    $dir[] = $files[$i];
                }

            }

            return $dir;
        }

        return false;
    }

}
