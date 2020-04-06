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
    public function canCreateThumb() {
        return true;
    }

    public static function getNoImageThumbURL($width = 0, $height = 0, $cropMethod = 0, $backgroundColor = -1)
    {
        $baseURL = BASE_URL;
        if (VSGoogleAmp::isValid()) {
            $baseURL = VSString::replace($baseURL, VSSetting::s('google_amp_domain'), VSSetting::s('google_amp_canonical_domain'));
        }

        $noImagePath = VSString::replace(VSSetting::s('file_default_thumbnail_url', VS_NO_IMG_AVAILABLE), $baseURL);

        $noImagePath = VS_ROOT_PATH . VSString::replace($noImagePath, '/', DS);

        $noImageFile      = VSString::getLast($noImagePath, DS);
        $thumbFolder      = self::generateThumbPathName($width, $height, $cropMethod, $backgroundColor);
        $thumbFolderPath  = VS_UPLOAD_FILE_PATH . IMAGE_THUMBS . '-' . $thumbFolder;
        $noImageThumbPath = $thumbFolderPath . DS . $noImageFile;

        VSDir::make($thumbFolderPath);
        $result = VSImage::getInstance()->createThumb($noImagePath, $noImageThumbPath, $width, $height, $cropMethod, $backgroundColor);

        if (true === $result) {
            $noImageThumbURL = VS_UPLOAD_FILE_URL . IMAGE_THUMBS . '-' . $thumbFolder . '/' . $noImageFile;
            return $noImageThumbURL;
        }

        return '';
    }

    /**
     * Get thumbnail URL by specified file path.
     * If file does not exist, it will be auto generated from specified file.
     * @param  string  $filePath        - Path to file to get its thumbnail.
     * @param  integer $width           - File width.
     * @param  integer $height          - File height.
     * @param  integer $cropMethod      - @see: VSImage constants.
     * @param  string  $backgroundColor - Background color.
     * @return string - Thumb URL of file want to get.
     */
    public static function getThumbURLFromFilePath($filePath = '', $width = 0, $height = 0, $cropMethod = 0, $backgroundColor = -1) {
        $filePath = trim($filePath, './');
        $folderPath = VSString::removeLast($filePath, '/');
        $fileName = VSString::getLast($filePath, '/');

        $thumbPathName = self::generateThumbPathName($width, $height, $cropMethod, $backgroundColor);
        $thumbPath = $folderPath.DS.IMAGE_THUMBS.'-'.$thumbPathName;
        $thumbURL      = $folderPath . '/' . IMAGE_THUMBS . '-' . $thumbPathName;

        $imgThumbPath = $thumbPath . DS . $fileName;
        $imgThumbURL = $thumbURL . '/' . $fileName;
        if (VSFile::isValid($imgThumbPath)) {
            return $imgThumbURL;
        }

        VSDir::make($thumbPath);
        $result = VSImage::getInstance()->createThumb($filePath, $imgThumbPath, $width, $height, $cropMethod, $backgroundColor);

        if (true === $result) {
            return $imgThumbURL;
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
        if($file->type()->getMimeType() == 'image/webp') return $file->getURL();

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
        $result = VSImage::createThumb($imgPath, $imgThumbPath, $width, $height, $cropMethod, $backgroundColor);

        if (true === $result) {
            return $imgThumbURL;
        }

        return '';
    }
}
