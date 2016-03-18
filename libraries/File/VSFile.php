<?php
/**
 * Class VSFile
 */
require_once VS_VENDOR_PATH . 'JBZoo-Utils' . DS . 'src' . DS . 'FS' . PHP_EXT;

class VSFile
{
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

    public static function exists($filePath = '')
    {
        if (isset($filePath[1]) && file_exists($filePath)) {
            return true;
        }

        return false;
    }
}
