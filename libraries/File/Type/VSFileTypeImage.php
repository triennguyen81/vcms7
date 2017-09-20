<?php
/**
 * Class VSFileTypeImage
 * @category Library
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMs 7.5, File 1.1
 */

class VSFileTypeImage implements VSFileTypeInterface
{
    /**
     * Gernerate thumbnail path from file and specified options.
     * @param  VSFileEntity $file
     * @param  integer      $width
     * @param  integer      $height
     * @param  integer      $cropMethod
     * @param  string       $backgroundColor
     * @return string - Path to thumbnail.
     */
    public function generateThumbPathName(VSFileEntity $file, $width = 0, $height = 0, $cropMethod = 0, $backgroundColor = '')
    {
        $thumbPathName = IMAGE_THUMBS . DS . $width . '-' . $height . '-' . $cropMethod . '-' . $backgroundColor;
        return trim($thumbPathName, '-');
    }

    public function getThumbURL(VSFileEntity $file, $width = 0, $height = 0, $cropMethod = 0, $backgroundColor = '')
    {
        $fileName = $file->getName() . '.' . $file->getExtension();

        $thumbPathName = $this->generateThumbPathName($file, $width, $height, $cropMethod, $backgroundColor);
        $thumbPath     = $file->getFolderPath() . DS . $thumbPathName;
        $thumbURL      = $file->getFolderURL() . '/' . $thumbPathName;

        $imgThumbPath = $thumbPath . DS . $fileName;

        $imgThumbURL = $thumbURL . '/' . $fileName;
        if (VSFile::isValid($imgThumbPath)) {
            return $imgThumbURL;
        }

        $imgPath = $file->getFolderPath() . DS . $fileName;

        VSDir::make($thumbPath);
        $result = VSImage::getInstance()->createThumb($imgPath, $imgThumbPath, $width, $height, $cropMethod, $backgroundColor);
        
        if (true === $result) {
            return $imgThumbURL;
        }

        return '';
    }
}
