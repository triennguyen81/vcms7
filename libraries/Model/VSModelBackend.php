<?php
/**
 * Class VSModelBackend
 */

class VSModelBackend extends VSModel
{
    private static $__instance = null;
    private $__db;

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
        if (!$this->__db) {
            $host       = VSConfig::getDatabase('host', 'backend');
            $database   = VSConfig::getDatabase('database', 'backend');
            $username   = VSConfig::getDatabase('username', 'backend');
            $password   = VSConfig::getDatabase('password', 'backend');
            $this->__db = VSDatabase::getInstance($host, $database, $username, $password);
        }

        parent::__construct($this->__db);
    }

    /**
     * Add
     * @param array $data
     */
    public function add($data = array())
    {
        $this->_entity->init($data);
        $this->start();
        $itemId = $this->insert($this->_entity->getMappingData());

        if (!$itemId) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu cho đối tượng", 'global_insert_item_error');
        }

        $this->_entity->setId($itemId);

        // Check if this entity has slug field, insert to path
        if ($this->_entity->hasField('slug')) {
            try {
<<<<<<< HEAD
                $languageId = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
                $realPath   = strtolower($this->_entity->getModuleName()) . "/detail/" . $itemId;
                $aliasPath  = $this->_entity->getItemSlug();
                $itemSlug   = VSPath::getInstance()->getOriginalSlug($this->_entity->getSlug());

                $pathData = array(
                    'paths_languages_id' => $languageId,
                    'paths_real'         => $realPath,
                    'paths_alias'        => $aliasPath,
                    'paths_item_slug'    => $itemSlug,
                    'paths_status'       => 1,
=======
                $languageId      = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
                $realPath        = strtolower($this->_entity->getModuleName()) . "/detail/" . $itemId;
                $aliasPath       = $this->_entity->getItemSlug();
                $itemSlug        = VSPath::getInstance()->getOriginalSlug($this->_entity->getSlug());
                $duplicatedCount = VSPath::getInstance()->getDuplicatedCount($itemSlug);

                $pathData = array(
                    'paths_languages_id'     => $languageId,
                    'paths_real'             => $realPath,
                    'paths_alias'            => $aliasPath,
                    'paths_item_slug'        => $itemSlug,
                    'paths_duplicated_count' => ($duplicatedCount + 1),
>>>>>>> ee39d44cc4f4a7a8c2978aaf10a7420bcbe8ca18
                );
                VSPath::getInstance()->add($pathData);
            } catch (VSException $e) {
                $this->back();
                throw $e;
            }
        }

        $this->end();
        return $itemId;
    }

    /**
     * Edit
     * @param  integer $itemId
     * @param  array   $data
     * @return boolean
     */
    public function edit($itemId = 0, $data = array())
    {
        $item = $this->getItem($itemId);
        if (count($data) < 0) {
            throw new VSException("Không nhận được dữ liệu để cập nhật", 'global_item_update_no_data');
        }

        // Get old slug, old item slug to compare and update later
        if ($this->_entity->hasField('slug')) {
<<<<<<< HEAD
            $oldSlug     = $item->getSlug();
            $oldItemSlug = $item->getItemSlug();
=======
            $updatePath  = true;
            $oldSlug     = $item->getSlug();
            $oldItemSlug = $item->getItemSlug();
            try {
                // Get path object with old item slug
                $path = VSPath::getInstance()->getPathByAlias($oldItemSlug);
            } catch (VSException $e) {
                // Path has been deleted or not existed
                $updatePath = false;
            }
>>>>>>> ee39d44cc4f4a7a8c2978aaf10a7420bcbe8ca18
        }

        $item->init($data);

        $this->start();
        $result = $this->update($item->getMappingData(), array($this->_primaryKey => $item->getId()));
        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật đối tượng", 'global_update_item_error');
        }

        // Check if this entity has slug field, processing update to path
        if ($this->_entity->hasField('slug')) {
            // Get new item slug
            $currentSlug = $item->getSlug();
<<<<<<< HEAD
            if ($oldSlug != $currentSlug) {
                // Get new item slug
                $newItemSlug = $item->getItemSlug();
                // Do new slug to make sure new one won't duplicate
                $newSlug = VSPath::getInstance()->doSlug($currentSlug);
                $newSlug = VSPath::getInstance()->getOriginalSlug($newSlug);

                $pathData = array(
                    'paths_alias'     => $newItemSlug,
                    'paths_item_slug' => $newSlug,
                );

                try {
                    // Get path object with old item slug
                    $path   = VSPath::getInstance()->getPathByAlias($oldItemSlug);
                    $result = VSPath::getInstance()->edit($path->getId(), $pathData);
                } catch (VSException $e) {
                    // Path has been deleted some where?
                    $pathData['paths_languages_id'] = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
                    $pathData['paths_real']         = strtolower($this->_entity->getModuleName()) . "/detail/" . $itemId;
                    $pathData['paths_status']       = 1;
                    $result                         = VSPath::getInstance()->add($pathData);
                }
                if ($result === false) {
=======
            // Get new item slug
            $newItemSlug = $item->getItemSlug();
            // Do new slug to make sure new one won't duplicate
            $newSlug         = VSPath::getInstance()->doSlug($currentSlug);
            $newSlug         = VSPath::getInstance()->getOriginalSlug($newSlug);
            $duplicatedCount = VSPath::getInstance()->getDuplicatedCount($newSlug);

            $pathData = array(
                'paths_alias'            => $newItemSlug,
                'paths_item_slug'        => $newSlug,
                'paths_duplicated_count' => ($duplicatedCount + 1),
            );

            if ($updatePath === false) {
                try {
                    // Path has been deleted some where?
                    $pathData['paths_languages_id'] = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
                    $pathData['paths_real']         = strtolower($this->_entity->getModuleName()) . "/detail/" . $itemId;

                    VSPath::getInstance()->add($pathData);
                } catch (VSException $e) {
                    $this->back();
                    throw new VSException(
                        "Có lỗi xảy ra trong quá trình thêm slug cho đối tượng",
                        'global_add_slug_error'
                    );
                }
            }

            if ($oldSlug != $currentSlug && $updatePath) {
                try {
                    VSPath::getInstance()->edit($path->getId(), $pathData);
                } catch (VSException $e) {
>>>>>>> ee39d44cc4f4a7a8c2978aaf10a7420bcbe8ca18
                    $this->back();
                    throw new VSException(
                        "Có lỗi xảy ra trong quá trình cập nhật slug cho đối tượng",
                        'global_update_slug_error'
                    );
                }
            }
        }
        $this->end();
        return true;
    }

    /**
     * SetStatus
     * @param integer $itemId
     * @param integer $status
     */
    public function setStatus($itemId = 0, $status = 0)
    {
        $item = $this->getItem($itemId);
        $data = array($this->_fieldPrefix . 'status' => $status);
        $item->init($data);

        $result = $this->update($item->getMappingData(), array($this->_primaryKey => $item->getId()));
        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật đối tượng", 'global_update_item_error');
        }
        return true;
    }

    /**
     * UpdateField
     * @param  integer $itemId
     * @param  string  $field
     * @param  string  $value
     */
    public function updateField($itemId = 0, $field = '', $value = '')
    {
        $item = $this->getItem($itemId);
        $data = array($field => $value);
        $item->init($data);

        $result = $this->update($item->getMappingData(), array($this->_primaryKey => $item->getId()));
        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật đối tượng", 'global_update_item_error');
        }
        return true;
    }

    /**
     * Remove
     * @param  integer $itemId
     * @return boolean
     */
    public function remove($itemId = 0)
    {
        // Just make sure item exist
        $item = $this->getItem($itemId);

        if (!$this->delete($itemId)) {
            throw new VSException("Có lỗi xảy ra trong quá trình xoá đối tượng", 'global_item_delete_error');
        }

        return true;
    }

    /**
     * Query method
     * @param  string $sql
     * @param  array  $arrayBindWhere
     * @return array
     */
    protected function query($sql, $arrayBindWhere = array())
    {
        // Does not allow to query to get schema info
        $sql = str_replace('information_schema.', '', $sql);

        return $this->__db->query($sql, $arrayBindWhere);
    }

    /**
     * Insert method
     * @param  array $data
     * @return integer
     */
    protected function insert($data = array())
    {
        return $this->__db->insert($this->_tableName, $data);
    }

    /**
     * Update method
     * @param  array $data
     * @param  array  $where
     * @param  string $sql
     * @return integer
     */
    protected function update($data = array(), $where = array(), $sql = '')
    {
        return $this->__db->update($this->_tableName, $data, $where, $sql);
    }

    /**
     * Update order
     * @param  interger $id
     * @param  interger  $value
     * @return integer
     */
    protected function updateOrder($id, $value)
    {
        return $this->__db->update($this->_tableName,
            array(
                $this->_fieldPrefix . 'order' => $value,
            ),
            array(
                $this->_primaryKey => $id,
            )
        );
    }

    /**
     * Create method
     * @param  array  $data
     * @return integer
     */
    protected function create()
    {
        return $this->__db->create($this->_tableName, $this->_variables, $this->_primaryKey);
    }

    /**
     * Save method
     * @param  array   $data
     * @param  integer $id
     * @param  array   $where
     * @return integer
     */
    protected function save($id = 0)
    {
        return $this->__db->save($this->_tableName, $this->_variables, $this->_primaryKey, $id);
    }

    /**
     * Delete method
     * @param  integer $id
     * @return integer
     */
    protected function delete($id = 0)
    {
        return $this->__db->delete($this->_tableName, $this->_primaryKey, $id);
    }

    /**
     * Mass delete by condition method
     * @param  string $where
     * @return integer
     */
    protected function massDelete($where = array())
    {
        return $this->__db->massDelete($this->_tableName, $where);
    }

}
