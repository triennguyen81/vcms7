<?php
/**
 * Class VSFileHandler
 * This class handle all requested file on system.
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 */

class VSFileHandler
{
    private static $__instance = null;

    /**
     * Contain all featured file of each objects.
     * @var array
     */
    private $__featuredFiles = array();
    /**
     * Contain objects and their list of files.
     * @var array
     */

    private $__files = array();
    /**
     * Contain requested featured file of each object.
     * @var array
     */

    private $__requestedFeaturedFiles = array();
    /**
     * Contain requested file of each objects.
     * @var array
     */
    private $__requestedFiles = array();

    /**
     * Load all requested file.
     * @return VSFileHandler
     */
    public static function load() {
        $fileHandler = self::getInstance();

        $modelFile = VSModel::getInstance()->load('File');
        $modelFile->loadByHander($fileHandler);

        return $fileHandler;
    }

    /**
     * Get file.
     * @param  VSEntity $item
     * @return VSFileData
     */
    public function get(VSEntity $item = null, $fileId = null) {
        if (null === $item
            || !isset($this->__files[$item->getModuleName()])
            || !isset($this->__files[$item->getModuleName()][$item->getId()])) {
            // Create no available file
            $file     = VSFileEntity::getInstance();
            $fileData = VSFileData::getInstance($file, array(
                'file_data_object_type' => $item->getModuleName(),
            ));
            $this->add($item->getId(), $fileData);
        }

        if(null === $fileId) return $this->__files[$item->getModuleName()][$item->getId()];

        return $this->__files[$item->getModuleName()][$item->getId()][$fileId];
    }

    /**
     * Add file to handler.
     * @param  integer $objectId
     * @param  VSFileData  $fileData
     */
    public function add($objectId = 0, VSFileData $fileData = null) {
        if(empty($objectId) && empty($fileData)) $this;

        $this->__files[$fileData->objectType()][$objectId][] = $fileData;

        return $this;
    }
    /**
     * Add featured files.
     * @param  string $object
     * @param  array  $featuredFiles
     */
    public function adds($object = '', $files = array()) {
        if(!isset($this->__files[$object])) {
            $this->__files[$object] = array();
        }

        $this->__files[$object] += $files;
    }

    /**
     * Get all requested featured file.
     * @return array
     */
    public static function getRequested() {
        $fileHandler = self::getInstance();

        return $fileHandler->__requestedFiles;
    }

    /**
     * Add request files for each object to handler.
     * @param  string $object
     * @param  array  $objectIds
     * @return VSFileHandler
     */
    public static function request($object = '', $objectIds = array())
    {
        if (empty($object)) {
            throw new VSException(__METHOD__ . ' - File object is empty');
        }

        $fileHandler = self::getInstance();
        if (empty($objectIds)) {
            return $fileHandler;
        }

        if (!isset($fileHandler->__requestedFiles[$object])) {
            $fileHandler->__requestedFiles[$object] = array();
        }

        if (is_array($objectIds)) {
            $fileHandler->__requestedFiles[$object] += $objectIds;
        } else {
            $fileHandler->__requestedFiles[$object][] = $objectIds;
        }

        return $fileHandler;
    }

    /**
     * Add featured files.
     * @param  string $object
     * @param  array  $featuredFiles
     */
    public function addFeatureds($object = '', $featuredFiles = array()) {
        if(!isset($this->__featuredFiles[$object])) {
            $this->__featuredFiles[$object] = array();
        }

        $this->__featuredFiles[$object] += $featuredFiles;
    }

    /**
     * Add a featured file.
     * @param  VSFileData $fileData
     */
    public function addFeatured($objectId = 0, VSFileData $fileData = null)
    {
        if(empty($objectId) && empty($fileData)) $this;

        $this->__featuredFiles[$fileData->objectType()][$objectId] = $fileData;

        return $this;
    }

    /**
     * Get featured file.
     * @param  VSEntity $item - Item to get featured file.
     * @return VSFileData
     */
    public function getFeatured(VSEntity $item = null)
    {
        if (null === $item
            || !isset($this->__featuredFiles[$item->getModuleName()])
            || !isset($this->__featuredFiles[$item->getModuleName()][$item->getId()])) {
            // Create no available file
            $file     = VSFileEntity::getInstance();
            $fileData = VSFileData::getInstance($file, array(
                'file_data_object_type' => $item->getModuleName(),
            ));
            $this->addFeatured($item->getId(), $fileData);
        }

        return $this->__featuredFiles[$item->getModuleName()][$item->getId()];
    }

    /**
     * Get all requested featured file.
     * @return array
     */
    public static function getRequestedFeature() {
        $fileHandler = self::getInstance();

        return $fileHandler->__requestedFeaturedFiles;
    }

    /**
     * Add request featured to handler.
     * @param  string $object
     * @param  array  $objectIds
     * @return VSFileHandler
     */
    public static function requestFeatured($object = '', $objectIds = array())
    {
        $fileHandler = self::getInstance();

        if (!isset($fileHandler->__requestedFeaturedFiles[$object])) {
            $fileHandler->__requestedFeaturedFiles[$object] = array();
        }

        if (is_array($objectIds)) {
            $fileHandler->__requestedFeaturedFiles[$object] += $objectIds;
        } else {
            $fileHandler->__requestedFeaturedFiles[$object][] = $objectIds;
        }

        return $fileHandler;
    }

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

    private function __construct()
    {}
}
