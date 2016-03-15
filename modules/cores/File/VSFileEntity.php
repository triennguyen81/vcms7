<?php
/**
 * Class VSFileEntity
 */

class VSFileEntity extends VSEntity
{
    private $__lang;
    private static $__instance = null;
    private $__imageExts       = array();

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();

        $this->__lang      = VSLanguageBackend::getInstance();
        $this->__imageExts = explode(',', VSSetting::s('file_image_extension_allow', 'jpg,gif,png'));
    }

    public function getSizeFormatBytes($precision = 2)
    {
        return VSFile::formatSize($this->getSize(), $precision);
    }

    public function getImageUrl()
    {
        $ext = $this->getExtension();

        if (in_array($ext, $this->__imageExts)) {
            return VS_UPLOAD_FILES_URL . str_replace('-', SLASH, $this->getRealFolder()) . SLASH . $this->__getFileName();
        }

        return '';
    }

    private function __getFileName()
    {
        return $this->getName() . '.' . $this->getExtension();
    }

    public function getDateTimeCreated()
    {
        return date(VSSetting::s('global_date_time_format_' . $this->__lang->getContentLanguage()->getCode(), 'd/m/Y H:i:s'), strtotime($this->getCreatedAt()));
    }
}
