<?php
/**
 * Class VSFileTypeImage
 * @category Library
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMs 7.5, File 1.1
 */

class VSFileTypeImage implements VSFileTypeInterface
{
    public static function getNoImageThumbURL($width = 0, $height = 0, $cropMethod = 0, $backgroundColor = '')
    {
        $baseURL = BASE_URL;
        if(VSGoogleAmp::isValid()) {
            $baseURL = VSString::replace(VSSetting::s('google_amp_domain'), VSSetting::s('google_amp_canonical_domain'), $baseURL);
        }

        $noImagePath = VSString::replace(VSSetting::s('file_default_thumbnail_url', VS_NO_IMG_AVAILABLE), $baseURL);
        $noImagePath = VS_ROOT_PATH . VSString::replace($noImagePath, '/', DS);
ddd($noImagePath);
        $noImageFile      = VSString::getLast($noImagePath, '/');
        $thumbFolder      = self::generateThumbPathName($width, $height, $cropMethod, $backgroundColor);
        $thumbFolderPath  = VS_UPLOAD_FILE_PATH . IMAGE_THUMBS . DS . $thumbFolder;
        $noImageThumbPath = $thumbFolderPath . DS . $noImageFile;

        VSDir::make($thumbFolderPath);
        $result = VSImage::getInstance()->createThumb($noImagePath, $noImageThumbPath, $width, $height, $cropMethod, $backgroundColor);

        if (true === $result) {
            $noImageThumbURL = VS_UPLOAD_FILE_URL . IMAGE_THUMBS . '/' . $thumbFolder . '/' . $noImageFile;
            return $noImageThumbURL;
        }

        return '';
    }

    /**
     * Gernerate thumbnail path from file and specified options.
     * @param  integer      $width
     * @param  integer      $height
     * @param  integer      $cropMethod
     * @param  string       $backgroundColor
     * @return string - Path to thumbnail.
     */
    public static function generateThumbPathName($width = 0, $height = 0, $cropMethod = 0, $backgroundColor = '')
    {
        $thumbPathName = $width . '-' . $height . '-' . $cropMethod . '-' . $backgroundColor;
        return trim($thumbPathName, '-');
    }

    public function getThumbURL(VSFileEntity $file, $width = 0, $height = 0, $cropMethod = 0, $backgroundColor = '')
    {
        $fileName = $file->getName() . '.' . $file->getExtension();

        $thumbPathName = $this->generateThumbPathName($width, $height, $cropMethod, $backgroundColor);
        $thumbPath     = $file->getFolderPath() . DS . IMAGE_THUMBS . '-' . $thumbPathName;
        $thumbURL      = $file->getFolderURL() . '/' . IMAGE_THUMBS . '-' . $thumbPathName;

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
