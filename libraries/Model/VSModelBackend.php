<?php
/**
 * Class VSModelBackend
 * Extended VSModel for backend functions.
 * @category Library
 * @package Model
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.0, Model 1.0
 */

class VSModelBackend extends VSModel
{
    private static $__instance = null;
    private $__db;

    public $admin = null;

    /**
     * Get field prefix property
     * @return string - Field prefix.
     * @author BabyWolf (Tony Nguyen)
     */
    public function getFieldPrefix()
    {
        return $this->_fieldPrefix;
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

    public function __construct()
    {
        if (!$this->__db) {
            $config     = VSConfig::getInstance();
            $host       = $config->getDatabase('host', 'backend');
            $database   = $config->getDatabase('database', 'backend');
            $username   = $config->getDatabase('username', 'backend');
            $password   = $config->getDatabase('password', 'backend');
            $this->__db = VSDatabase::getInstance($this, $host, $database, $username, $password);
        }

        parent::__construct($this->__db);
    }

    public function getAdmin() {
        if (null === $this->admin) {
            $this->admin = VSAdmin::getAuthenticated();
        }

        return $this->admin;
    }

    /**
     * Get currently logged in user id as creator id or author id.
     * @return integer - Return 1 if it's VCMS REST Account. Otherwise, return id from internal database.
     */
    protected function _getCreatorId()
    {
        if (null === $this->admin) {
            $this->admin = VSAdmin::getAuthenticated();
        }

        return $this->admin->getId() > 0 ? $this->admin->getId() : 1;
    }

    /**
     * Add data to table.
     * @param array $data
     * @return integer - Id of data added to table.
     * @throws VSException
     */
    public function add($data = [], $options = [])
    {
        // Make file auto add by default
        if(!isset($options['add_file'])) $options['add_file'] = true;

        if ($this->_entity->hasField('virtual') && empty($data['virtual'])) {
            $data['virtual'] = VSRequest::vs(0);
        }

        // Check if slug existed
        if ($this->_entity->hasField('slug')) {
<<<<<<< HEAD
            $result = $this->count($this->_fieldPrefix . "slug=" . $this->doQuote($data['slug']));
            if ($result > 0) {
                throw new VSException("SEO link mà bạn nhập đã tồn tại, vui lòng nhập vào giá trị khác", 'global_slug_duplicated');
=======
            if (VSSetting::s(VSRequest::vs(0) . '_random_slug', 0)) {
                $data['slug'] .= '-' . VSString::random(32);
            } elseif(!empty($options['check_slug']) && $options['check_slug'] !== false) {
                $checkCondition = $this->_fieldPrefix . 'slug = ' . $this->doQuote($data['slug']);
                if ($this->_entity->hasField('lang')) {
                    $langCode = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
                    $checkCondition .= ' AND ' . $this->_fieldPrefix . 'lang = ' . $this->doQuote($langCode);
                }

                $result = $this->count($checkCondition);
                if ($result > 0) {
                    throw new VSException(
                        'SEO link <b>%s</b> đã tồn tại, vui lòng nhập vào giá trị khác',
                        'global_slug_duplicated', $data['slug']
                    );
                }
>>>>>>> fdb60e6bfd766da092b9dc1788b2bb1040f1cb57
            }

        }

        $this->_entity->init($data, $this->_fieldPrefix);

<<<<<<< HEAD
        if ($itemId === false) {
            $this->back();
=======
        $itemId = $this->insert($this->_entity->getMappingData());
        if (false === $itemId) {
>>>>>>> fdb60e6bfd766da092b9dc1788b2bb1040f1cb57
            throw new VSException(
                'Có lỗi xảy ra trong quá trình thêm dữ liệu cho đối tượng: %s',
                'global_insert_item_error', get_class($this)
            );
        }

        $this->_entity->setId($itemId);

        // Processing categories
<<<<<<< HEAD
        if ($this->_entityHasParents && isset($data[$this->_fieldPrefix . 'categories']) && !empty($data[$this->_fieldPrefix . 'categories'])) {
            try {
                $modelCategory       = VSModel::getInstance()->load('Category');
                $modelCategoryObject = VSModel::getInstance()->load($modelCategory, "Object");

                $categoryIds = $data[$this->_fieldPrefix . 'categories'];
                $this->_entity->addParentIds($categoryIds);
                $modelCategoryObject->addToItem($this, $itemId, $categoryIds);
            } catch (VSException $e) {
                $this->back();
                throw $e;
            }
        }
=======
        if (isset($data[$this->_fieldPrefix . 'categories']) && !empty($data[$this->_fieldPrefix . 'categories'])) {
            $modelCategory       = VSModel::load('Category');
            $modelCategoryObject = VSModel::load($modelCategory, 'Object');
>>>>>>> fdb60e6bfd766da092b9dc1788b2bb1040f1cb57

            $categoryIds = $data[$this->_fieldPrefix . 'categories'];
            $this->_entity->addParentIds($categoryIds);
            $modelCategoryObject->addToItem($categoryIds, $this->_entity);
        }

        if ($options['add_file'] && !empty($data['files'])) {
            $modelFile = VSModel::load('File');
            $modelFile->addData($this->_entity, $data['files']);
        }

        $this->__saveAttribute($itemId, $data);

        return $itemId;
    }

    private function __saveAttribute($itemId = 0, $data = [])
    {
        if (empty($data['attribute_group_select'])
            || !VSModule::checkInstall('Attribute')
            || !VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 1)) {
            return;
        }

        $item = $this->getItem($itemId);

        $attributeGroupId    = $data['attribute_group_select'];
        $modelAttribute      = VSModel::load('Attribute', '', true);
        $attributeGroupModel = VSModel::load($modelAttribute, 'AttributeGroup', true);
        $attributeItemModel  = VSModel::load($modelAttribute, 'AttributeItem');

        // Link product to group
        $attributeGroupModel->addObject($attributeGroupId, $item);
        // Get attributes of selected group
<<<<<<< HEAD
        $attributes = $attributeModel->getByGroupId($attributeGroupId);
=======
        $attributes = $modelAttribute->getByGroupId($attributeGroupId);
>>>>>>> fdb60e6bfd766da092b9dc1788b2bb1040f1cb57

        $attributeValues = [];
        foreach ($attributes as $attribute) {
            if ($attribute->getType() != VSAttributeType::DATE_TIME) {
                if (!isset($data['attribute_' . $attribute->getId()])) {
                    continue;
                }

                // if attribute type is having item type
                if (VSArray::has($attribute->getType(), VSAttributeType::HAS_ITEM)) {
                    try {
                        foreach ($data['attribute_' . $attribute->getId()] as $itemId) {
                            $attrItem = $attributeItemModel->getItem($itemId);

                            $attributeValues[$attribute->getId()][] = $attrItem->getId();
                        }
                    } catch (VSException $e) {
                        $data['attribute_' . $attribute->getId()] = $attributeItemModel->addOne(array(
                            'attribute_id' => $attribute->getId(),
                            'title'        => $data['attribute_' . $attribute->getId()],
                        ));
                    }
                }

                if (!isset($attributeValues[$attribute->getId()])) {
                    $attributeValues[$attribute->getId()] = $data['attribute_' . $attribute->getId()];
                }

                continue;
            }

            if (!isset($data['attribute_' . $attribute->getId() . '_date'])
                || !isset($data['attribute_' . $attribute->getId() . '_time'])) {
                continue;
            }
<<<<<<< HEAD
            $dtString = $data['attribute_' . $attribute->getId() . '_date'] . " " . $data['attribute_' . $attribute->getId() . '_time'];
=======
            $dtString = $data['attribute_' . $attribute->getId() . '_date'] . ' ' . $data['attribute_' . $attribute->getId() . '_time'];
>>>>>>> fdb60e6bfd766da092b9dc1788b2bb1040f1cb57
            if ($data['attribute_' . $attribute->getId() . '_date']) {
                $dt                                   = VSDateTime::createFromFormat('d/m/Y H:i', $dtString);
                $attributeValues[$attribute->getId()] = $dt->format('Y-m-d H:i:s');
            }
        }

        $modelAttribute->addObjectValues($item, null, $attributeValues);
    }

    /**
     * Edit
     * @param  integer $itemId
     * @param  array   $data
     * @return boolean
     */
    public function edit($itemId = 0, $data = [], $options = [])
    {
        if (count($data) < 0) {
            throw new VSException('Không nhận được dữ liệu để cập nhật', 'global_item_update_no_data');
        }

<<<<<<< HEAD
        // Getting item with old data
        $oldItem                  = $this->getItem($itemId);
        $data[$this->_primaryKey] = $itemId; // Make sure id is exactly when get entity below
        // Create entity with new data
        unset($this->_items[$itemId]);
        $item = $this->parseEntity($data, $this->_fieldPrefix);

        // $this->start();
=======
        // Make file auto add by default
        if(!isset($options['add_file'])) $options['add_file'] = true;

        $data[$this->_primaryKey] = $itemId; // Make sure id is exactly when get entity below
        // Create entity with new data
        unset($this->_items[$itemId]);
        $item   = $this->parseEntity($data, $this->_fieldPrefix);
>>>>>>> fdb60e6bfd766da092b9dc1788b2bb1040f1cb57
        $result = $this->update($item->getMappingData(), array($this->_primaryKey => intval($itemId)));
        if ($result === false) {
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật đối tượng', 'global_update_item_error');
        }

        $item->setId($itemId);
        // Save attribute
        $this->__saveAttribute($itemId, $data);
<<<<<<< HEAD

        if (method_exists($this, '_editHookProcess')) {
            $this->_editHookProcess($itemId, $data);
        }
=======

        if (method_exists($this, '_editHookProcess')) {
            $this->_editHookProcess($itemId, $data);
        }

        // Processing categories
        if (isset($data[$this->_fieldPrefix . 'categories']) && !empty($data[$this->_fieldPrefix . 'categories'])) {
            $modelCategory       = VSModel::load('Category');
            $modelCategoryObject = VSModel::load($modelCategory, 'Object');
>>>>>>> fdb60e6bfd766da092b9dc1788b2bb1040f1cb57

            $categoryIds = $data[$this->_fieldPrefix . 'categories'];
            $this->_entity->addParentIds($categoryIds);
            $modelCategoryObject->addToItem($categoryIds, $this->_entity);
        }

        if ($options['add_file'] && !empty($data['files'])) {
            $modelFile = VSModel::load('File');
            $modelFile->addData($item, $data['files']);
        }

        $item = $this->getItem($itemId, true);

        return $item;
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
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật trạng thái của đối tượng', 'global_update_item_status_error');
        }
        return true;
    }

    /**
<<<<<<< HEAD
     * UpdateField
     * @param  integer $itemId
     * @param  string  $field
     * @param  string  $value
     */
    public function updateField($itemId = 0, $field = '', $value = '')
    {
        $result = $this->update(array($this->_fieldPrefix . $field => $value), array($this->_primaryKey => $itemId));
        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật đối tượng", 'global_update_item_error');
        }

        return $value;
    }

    /**
=======
>>>>>>> fdb60e6bfd766da092b9dc1788b2bb1040f1cb57
     * Remove an item.
     * @param  integer $itemId
     * @return VSEntity - Return removed item if successful.
     */
    public function remove($itemId = 0)
    {
        // Just make sure item exist, calling self because no need to use this child getItem function.
        $item = self::getItem($itemId);

        // Begin transaction
        if ($this->delete($itemId) === false) {
            // $this->back();
            throw new VSException('Có lỗi xảy ra trong quá trình xoá đối tượng', 'global_item_delete_error');
        }

        // Delete attributes
<<<<<<< HEAD
        if (VSModule::checkInstall("Attribute")) {
            $modelAttribute = VSModel::getInstance()->load('Attribute', '', true);
=======
        if (VSModule::checkInstall('Attribute')) {
            $modelAttribute = VSModel::load('Attribute', '', true);
>>>>>>> fdb60e6bfd766da092b9dc1788b2bb1040f1cb57
            $modelAttribute->removeObject($this, $itemId);
            $modelAttributeGroup = VSModel::load($modelAttribute, 'Group');
            $modelAttributeGroup->removeObject($this, $itemId);
        }

        $this->_removePath();
<<<<<<< HEAD
        $this->_removeFileData($itemId);

        if ($this->_noCommit === false) {
            $this->end();
        }
=======
        $this->_removeFileData($item);
>>>>>>> fdb60e6bfd766da092b9dc1788b2bb1040f1cb57

        return $item;
    }

    protected function _removeFileData($item)
    {
        $modelFile = VSModel::load('File');
        $modelFile->removeData($item);
    }

    protected function _removePath()
    {
        $item = $this->_entity;
        if (!$item->hasField('slug') && VSSetting::s('path_auto_add', 1) == 0) {
            return;
        }

        $itemPath = $item->getRealPath();

        try {
            $pathModel = VSModel::load('Path');
            $result    = $pathModel->removeByReal($itemPath);
        } catch (VSException $e) {
            $this->back();
            throw $e;
        }
    }

    /**
     * Adding column to table
     * @param $properties (array) - Column properties: name, type, unsigned, zerofill, notnull, after, index, unique
     * @return boolean - false if error
     */
    protected function addColumn($properties)
    {
        $properties['name']  = $this->_fieldPrefix . $properties['name'];
        $properties['after'] = $this->_fieldPrefix . $properties['after'];
        return $this->__db->addColumn($this->_tableName, $properties);
    }

    /**
     * Insert method
     * @param  array $data
     * @param  string $tableName
     * @return integer
     */
    protected function insert($data = [], $tableName = '')
    {
        if (empty($data)) {
<<<<<<< HEAD
            throw new VSException(__METHOD__ . " - Data is empty to insert");
=======
            throw new VSException(__METHOD__ . ' - Data is empty to insert');
>>>>>>> fdb60e6bfd766da092b9dc1788b2bb1040f1cb57
        }

        if (empty($tableName)) {
            $tableName = $this->_tableName;
        }

        return $this->__db->insert($tableName, $data);
    }

    /**
     * Update method
     * @param  array $data
     * @param  array  $where
     * @param  string $sql
     * @param  string $tableName
     * @return integer
     */
    protected function update($data = [], $where = [], $sql = '', $tableName = '')
    {
        if (empty($tableName)) {
            return $this->__db->update($this->_tableName, $data, $where, $sql);
        }

        return $this->__db->update($tableName, $data, $where, $sql);
    }

    /**
     * UpdateField
     * @param  integer $itemId
     * @param  string  $field
     * @param  string  $value
     */
    public function updateField($itemId = 0, $field = '', $value = '')
    {
        $result = $this->update(array($this->_fieldPrefix . $field => $value), array($this->_primaryKey => $itemId));
        if ($result === false) {
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật đối tượng', 'global_update_item_error');
        }

        return $value;
    }

    /**
     * Update order
     * @param  int  $id
     * @param  int  $value
     * @param  string $tableName
     * @return int
     */
    public function updateOrder($id, $value, $tableName = '')
    {
        if (empty($tableName)) {
            $tableName = $this->_tableName;
        }

        return $this->__db->update($tableName,
            array(
                $this->_fieldPrefix . 'order' => intval($value),
            ),
            array(
                $this->_primaryKey => $id,
            )
        );
    }

    /**
     * Update status
     * @param  int $id
     * @param  int $value
     * @param  string $tableName
     * @return int
     */
    public function updateStatus($id, $value, $tableName = '')
    {
        if (empty($tableName)) {
            $tableName = $this->_tableName;
        }

        return $this->__db->update($tableName,
            array(
                $this->_fieldPrefix . 'status' => intval($value),
            ),
            array(
                $this->_primaryKey => $id,
            )
        );
    }

    /**
     * Delete method
     * @param  integer $id
     * @return integer
     */
    public function delete($id = 0)
    {
        return $this->__db->delete($this->_tableName, $this->_primaryKey, $id);
    }

    /**
     * Mass delete by condition method
     * @param  string $where
     * @param  string $tableName
     * @return integer
     */
    protected function massDelete($where = [], $tableName = '')
    {
        if (empty($tableName)) {
            return $this->__db->massDelete($this->_tableName, $where);
        }

        return $this->__db->massDelete($tableName, $where);
    }

}
