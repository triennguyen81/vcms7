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
     * Get featured file by specified object.
     * @param  string  $object   - Name of object.
     * @param  integer $objectId - Id of object.
     * @return VSFileData
     */
    public static function getFeaturedImageByObject($object = '', $objectId = 0)
    {
        $fileHandler = self::getInstance();

        $modelFile = VSModel::load('File');
        $types     = $modelFile->modelType->getAll(array('paging' => false));

        $dataFiles = $modelFile->getFeatured($types, $object, array($objectId));

        if (empty($dataFiles['image']) || !isset($dataFiles['image'][$objectId])) {
            return false;
        }

        return $dataFiles['image'][$objectId];
    }

    /**
     * Load all requested file.
     * @return VSFileHandler
     */
    public static function load()
    {
        $fileHandler = self::getInstance();

        $modelFile = VSModel::load('File');

        $modelFile->loadByHandler($fileHandler);

        return $fileHandler;
    }

    /**
     * Check if file list of an object is empty.
     * @param  VSEntity  $item
     * @param  integer $itemId
     * @return boolean
     */
    public function isEmpty($item = null, $group = 'image', $itemId = 0)
    {
        if (null == $item) {
            return true;
        }

        if ($item instanceof VSEntity) {
            $objectType = strtolower($item->getModuleName());
            $itemId     = $item->getId();
        } else {
            if (empty($itemId)) {
                return true;
            }

            $objectType = strtolower($item);
        }

        return empty($this->__files[$objectType][$group][$itemId]);
    }

    /**
     * Get file.
     * @param  VSEntity $item   - String object type or VSEntity.
     * @param  integer  $itemId - Optional. If item is not VSEntity, this one must specified.
     * @param  integer  $fileId - Get file by its id.
     * @return mixed - Array of VSFileData or FileData if $fileId is specified.
     */
    public function get($item = null, $group = 'image', $itemId = 0, $fileId = null)
    {
        if ($item instanceof VSEntity) {
            $objectType = strtolower($item->getModuleName());
            $itemId     = $item->getId();
        } else {
            $objectType = strtolower($item);
        }

        if (null === $item
            || !isset($this->__files[$objectType])
            || !isset($this->__files[$objectType][$group])
            || !isset($this->__files[$objectType][$group][$itemId])) {

            // Create no available file
            $file     = VSFileEntity::getInstance();
            $fileData = VSFileData::getInstance($file, array(
                'file_data_object_type' => $objectType,
            ));
            $this->add($itemId, $fileData);
        }

        if (null === $fileId && isset($this->__files[$objectType][$group][$itemId])) {
            return $this->__files[$objectType][$group][$itemId];
        }

        if (isset($this->__files[$objectType][$group][$itemId][$fileId])) {
            return $this->__files[$objectType][$group][$itemId][$fileId];
        }

        return null;
    }

    /**
     * Add file to handler.
     * @param  integer $objectId
     * @param  VSFileData  $fileData
     */
    public function add($objectId = 0, VSFileData $fileData = null)
    {
        if (empty($objectId) && empty($fileData)) {
            $this;
        }

        $this->__files[strtolower($fileData->objectType())][$fileData->group()][$objectId][] = $fileData;

        return $this;
    }
    /**
     * Add featured files.
     * @param  string $object
     * @param  array  $featuredFiles
     */
    public function adds($object = '', $files = array())
    {
        $object = strtolower($object);
        if (!isset($this->__files[$object])) {
            $this->__files[$object] = array();
        }

        $this->__files[$object] += $files;
    }

    /**
     * Get all requested featured file.
     * @return array
     */
    public static function getRequested()
    {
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
            $fileHandler->__requestedFiles[$object] = VSArray::merge($fileHandler->__requestedFiles[$object], $objectIds);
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
    public function addFeatureds($object = '', $featuredFiles = array())
    {
        $object = strtolower($object);
        if (!isset($this->__featuredFiles[$object])) {
            $this->__featuredFiles[$object] = array();
        }

        foreach ($featuredFiles as $group => $files) {
            if (isset($this->__featuredFiles[$object][$group])) {
                $this->__featuredFiles[$object][$group] += $files;
            } else {
                $this->__featuredFiles[$object][$group] = $files;
            }
        }

        // $this->__featuredFiles[$object] += $featuredFiles;
    }

    /**
     * Add a featured file.
     * @param  VSFileData $fileData
     */
    public function addFeatured($objectId = 0, VSFileData $fileData = null)
    {
        if (empty($objectId) && empty($fileData)) {
            $this;
        }

        $this->__featuredFiles[strtolower($fileData->objectType())][$fileData->group()][$objectId] = $fileData;

        return $this;
    }

    /**
     * Check if an object has featured file.
     * @param  mixed  $item   - String or instance of Object.
     * @param  integer $itemId
     * @return boolean
     */
    public function hasFeatured($item = null, $group = 'image', $itemId = 0)
    {
        if ($item instanceof VSEntity) {
            $objectType = strtolower($item->getModuleName());
            $itemId     = $item->getId();
        } else {
            $objectType = strtolower($item);
        }

        if (!isset($this->__featuredFiles[$objectType])) {
            return false;
        }

        if (!isset($this->__featuredFiles[$objectType][$group])) {
            return false;
        }

        return isset($this->__featuredFiles[$objectType][$group][$itemId]);
    }

    /**
     * Get featured file.
     * @param  mixed $item - String of object type or VSEntity.
     * @return VSFileData
     */
    public function getFeatured($item = null, $group = 'image', $itemId = 0)
    {
        if ($item instanceof VSEntity) {
            $objectType = strtolower($item->getModuleName());
            $itemId     = $item->getId();
        } else {
            $objectType = strtolower($item);
        }

        if ((null === $item
            || !isset($this->__featuredFiles[$objectType])
            || !isset($this->__featuredFiles[$objectType][$group][$itemId]))
            && $group == 'image') {
            // Create no available file
            $file     = VSFileEntity::getInstance();
            $fileData = VSFileData::getInstance($file, array(
                'file_data_object_type' => $objectType,
                'file_data_group'       => $group,
            ));
            $this->addFeatured($itemId, $fileData);
            // For singleton of No image
            $objectType = $fileData->objectType();
        }

        if (isset($this->__featuredFiles[$objectType][$group][$itemId])) {
            return $this->__featuredFiles[$objectType][$group][$itemId];
        }

        return null;
    }

    /**
     * Get all requested featured file.
     * @return array
     */
    public static function getRequestedFeature()
    {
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
            $fileHandler->__requestedFeaturedFiles[$object] = VSArray::merge($fileHandler->__requestedFeaturedFiles[$object], $objectIds);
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
