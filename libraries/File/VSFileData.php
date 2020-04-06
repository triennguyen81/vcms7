<?php
/**
 * Class VSFileData
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMs 7.5, File 1.0
 */

class VSFileData
{
    private static $__instance = null;
    private $__id              = 0;
    private $__file            = null;
    private $__data            = array();

    public function __toString() {
        return $this->getURL();
    }

    /**
     * Check if file is featured one.
     * @return boolean
     */
    public function isFeatured()
    {
        return $this->featured() == 1;
    }
    /**
     * Shortcut to get file URL.
     * @return string
     */
    public function getURL()
    {
        if (!$this->isApproved()) {
            if(!empty(VSRequest::vs(0)) && VSModule::checkInstall(VSVirtual::translateModule(VSRequest::vs(0)))
            && VSSetting::s(VSRequest::vs(0) . '_file_' . $this->group() . '_show_approve', 0)) {
                return VSSetting::s('file_default_thumbnail_url', VS_NO_IMG_AVAILABLE);
            }
        }

        return $this->__file->getURL();
    }

    /**
     * Shortcut to get file thumb URL.
     * @return string
     */
    public function getThumbURL($width = 0, $height = 0, $cropMethod = 0, $backgroundColor = -1)
    {
        if (!$this->isApproved() && VSSetting::s(VSRequest::vs(0) . '_file_' . $this->group() . '_show_approve', 0)) {
            return VSFileTypeImage::getNoImageThumbURL($width, $height, $cropMethod, $backgroundColor);
        }

        return $this->__file->getThumbURL($width, $height, $cropMethod, $backgroundColor);
    }

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance(VSFileEntity $file, $data = array())
    {
        if (null === self::$__instance) {
            self::$__instance = new self($file, $data);
        }

        return self::$__instance;
    }

    public function __construct(VSFileEntity $file, $data = array())
    {
        if (!empty($data['file_data_id'])) {
            $this->__id = $data['file_data_id'];
        }

        $this->setFile($file);
        $this->setData($data);
    }

    /**
     * Just php magic method.
     * @param  string $method - Name of called method.
     * @param  array $args   - List of arguments.
     * @return mixed
     */
    public function __call($method, $args)
    {
        return $this->__processCall($method, $args);
    }

    private function __processCall($method, $args)
    {
        // Identify the declared property in child class
        $methodType = substr($method, 0, 3);

        if ($methodType == 'set') {
            // Set code
            return $this;
        }

        if (isset($this->$method)) {
            return $this->$method;
        }

        $names = VSString::splitTitleCase($method);
        $key   = VSString::toLower(VSString::implode('_', $names));

        if (!isset($this->__data['file_data_' . $key])) {
            return null;
        }

        if (!isset($this->$method)) {
            $this->$method = $this->__data['file_data_' . $key];
        }

        return $this->$method;
    }

    public function setData($data = array())
    {
        $this->__data = $data;
    }

    public function file()
    {
        return $this->__file;
    }

    public function setFile(VSFileEntity $file)
    {
        $this->__file = $file;
    }

    public function id()
    {
        return $this->__id;
    }

    public function setId($id = 0)
    {
        $this->__id = intval($id);
        return $this;
    }
}
