<?php
/**
 * Class VSCourseModel
 * @category Module
 * @package Course
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

// require_once 'Trait/VSModel.php';
// require_once __DIR__ . DS . 'Type' . DS . 'VSLoader' . PHP_EXT;

class VSCourseModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'course';
    protected $_primaryKey     = 'course_id';
    protected $_fieldPrefix    = 'course_';
    protected $_useCategory    = true;

    protected $_tableCategoryObject  = TABLE_PREFIX . 'categories_objects';
    protected $_categoryObjectPrefix = 'categories_objects_';

    private $__tableObject  = TABLE_PREFIX . 'course_objects';
    private $__objectPrefix = 'course_objects_';

    public function countByKeyword($keyword = '')
    {
        return $this->count(
            '(' . $this->_fieldPrefix . 'title LIKE ' . $this->doQuote('%' . $keyword . '%') . '
            OR ' . $this->_fieldPrefix . 'sku LIKE ' . $this->doQuote('%' . $keyword . '%') . ')
            AND ' . $this->_fieldPrefix . 'status = 1'
        );
    }

    /**
     * For course suggestion.
     * @param  string  $keyword
     * @param  string  $ignoreIds
     * @param  integer $limit
     * @return array - List of VSCourseEntity
     */
    public function suggest($keyword = '', $ignoreIds = '', $limit = 30)
    {
        $conditions   = [];
        $conditions[] = '(' . $this->_fieldPrefix . 'title LIKE ' . $this->doQuote('%' . $keyword . '%') . '
            OR ' . $this->_fieldPrefix . 'sku LIKE ' . $this->doQuote('%' . $keyword . '%') . ')';
        $conditions[] = $this->_fieldPrefix . 'status = 1';

        if (!empty($ignoreIds)) {
            $conditions[] = $this->_primaryKey . ' NOT IN(' . $ignoreIds . ')';
        }

        $sql  = 'SELECT * FROM ' . $this->_tableName . ' WHERE ' . VSString::implode(' AND ', $conditions) . ' LIMIT 0,' . $limit;
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    public function updateQuantity($courseId = 0, $quantity = 0)
    {
        if (empty($courseId) || empty($quantity)) {
            return;
        }

        // Prevent course deleting
        try {
            $course     = $this->getItem($courseId);
            $newQuantity = $course->getQuantity() - $quantity;
            $this->update(array(
                $this->_fieldPrefix . 'quantity' => $newQuantity,
            ), array(
                $this->_primaryKey => $courseId,
            ));

            // Get tracking model
            $modelcourseTracking = VSModel::load($this, 'Tracking');
            $modelcourseTracking->increaseBought($course, $quantity);
        } catch (VSException $e) {return;}
    }

    public function importRow($id = 0, $data = array(), $attributes = array(), $attr = array())
    {
        if (empty($data)) {
            return;
        }

        $this->update($data, array(
            $this->_primaryKey => $id,
        ));

        if (empty($attr)) {
            return;
        }

        foreach ($attr as $key => $attrValue) {
            if (!isset($attributes[$key])) {
                continue;
            }

            $attribute = $attributes[$key];
            if (in_array($attribute->getType(), VSAttributeType::HAS_ITEM)) {
                $attributeItem = $this->get(array('attribute_items_id'), array(
                    'attribute_items_title' => $attrValue,
                ), '', TABLE_PREFIX . 'attribute_items');

                if (empty($attributeItem)) {
                    continue;
                }

                $attrValue = current(current($attributeItem));
            }

            $this->update(array(
                'attributes_objects_value' => $attrValue,
            ),
                array(
                    'attributes_objects_object_type'  => 'course',
                    'attributes_objects_object_id'    => $id,
                    'attributes_objects_attribute_id' => $attribute->getId(),
                ),
                '', TABLE_PREFIX . 'attributes_objects'
            );
        }
    }

    public function export()
    {
        // Core fields
        $fields = array('id', 'title', 'sku', 'price', 'special_price', 'special_from', 'special_to', 'slug', 'title_tag', 'meta_keyword', 'meta_description');
        // Attribute fields
        $aFields = array('orgin', 'brand', 'in_stock');

        $sqlcourse = 'SELECT ' . VSDatabase::getColumnString($this->_fieldPrefix, $fields) . ' FROM ' . $this->_tableName;

        $courseData = $this->query($sqlcourse);

        $sqlAttributeValue = 'SELECT ao.' . VSDatabase::getColumnString('attributes_objects_', array('object_id', 'value')) . ',
                a.attributes_key, ai.attribute_items_title FROM ' . TABLE_PREFIX . 'attributes_objects ao
            LEFT JOIN ' . TABLE_PREFIX . 'attribute_items ai
            ON ai.attribute_items_id = ao.attributes_objects_value
            LEFT JOIN ' . TABLE_PREFIX . 'attributes a
            ON a.attributes_id = ao.attributes_objects_attribute_id
            WHERE ao.attributes_objects_object_type=' . $this->doQuote('course') . '
            AND a.attributes_key IN (' . VSString::implode(',', $aFields, '\'%s\'') . ')';
        $attributeValueData = $this->query($sqlAttributeValue);

        $course = array();
        foreach ($courseData as $row) {
            $course[$row['course_id']] = $row;
        }

        foreach ($attributeValueData as $row) {
            $value = $row['attribute_items_title'];
            if (empty($value)) {
                $value = $row['attributes_objects_value'];
            }

            $course[$row['attributes_objects_object_id']][$row['attributes_key']] = $value;
        }

        return $course;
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

    public function __removeConfigurationcourse(VScourseEntity $course)
    {
        if (false === $course->isConfigurable()) {
            return;
        }

        $course = $this->loadConfigurableData($course);
        $sql      = 'DELETE FROM ' . $this->_tableName .
        ' WHERE ' . $this->_primaryKey . ' IN (' . VSString::implode(', ', VSArray::keys($course)) . ')' .
        ' AND ' . $this->_fieldPrefix . 'is_configuration = ?';

        $result = $this->query($sql, array(1));
        if (false === $result) {
            $this->back();
            throw new VSException('Có lỗi xảy ra trong quá trình xoá dữ liệu cấu hình', 'course_delete_configuration_error');
        }
    }

    /**
     * Remove a course. Override method of parent.
     * @param  integer $id - course id.
     */
    public function remove($id = 0)
    {
        if (empty($id)) {
            throw new VSException(__METHOD__ . ' - Id is empty to remove course');
        }

        // Delete configuration on delete main course
        if (VSSetting::s('course_remove_configuration_on_delete', 0)) {
            $course = $this->getItem($id);
            $this->__removeConfigurationcourse($course);
        }

        parent::remove($id);
        // Delete related course
        $this->removeObject('course', $id);
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    private function __addOptions($itemId = 0, $data = array())
    {
        if (empty($data['course_option_new']) || empty($itemId)) {
            return;
        }

        // Loading bundle models
        $optionModel = VSModel::load($this, 'Option/');
        $optionModel->setNoCommit();
        $optionItemModel = $optionModel->getItemModel();
        $optionItemModel->setNoCommit();

        $optionPrefix     = 'course_options_';
        $optionItemPrefix = 'course_option_items_';

        foreach ($data['course_option_new'] as $optionNewId) {
            $optionData['course_id'] = $itemId;

            // Ignore adding option if title is empty
            if (empty($data['course_option_new_title_' . $optionNewId])) {
                continue;
            }

            // Ignore adding option if bundle items is empty
            if (empty($data['course_option_new_item_' . $optionNewId])) {
                continue;
            }

            $optionData['title'] = $data['course_option_new_title_' . $optionNewId];
            $optionData['type']  = $data['course_option_new_input_type_' . $optionNewId];

            if (isset($data['course_option_new_require_' . $optionNewId])
                && $data['course_option_new_require_' . $optionNewId] == 'on') {
                $optionData['required'] = 1;
            } else {
                $optionData['required'] = 0;
            }

            $optionId = $optionModel->add($optionData);

            // Add bundle items to option
            $courseIds = array();
            $itemOrder  = 0;
            foreach ($data['course_option_new_item_' . $optionNewId] as $optionItemId) {
                // Ignore duplicate course in option items
                $itemData['option_id']  = $optionId;
                $itemData['price']      = $data['course_option_new_item_price_' . $optionNewId . '_' . $optionItemId];
                $itemData['price_type'] = $data['course_option_new_item_price_type_' . $optionNewId . '_' . $optionItemId];
                $itemData['sku']        = $data['course_option_new_item_sku_' . $optionNewId . '_' . $optionItemId];
                $itemData['order']      = $itemOrder;

                $itemData['group'] = VScourseOptionInputType::GROUP[$optionData['type']];
                switch ($itemData['group']) {
                    case 'text':
                        $itemData['max_characters'] = $data['course_option_new_item_max_characters_' . $optionNewId . '_' . $optionItemId];
                        break;
                    case 'file':
                        $itemData['allowed_extensions'] = $data['course_option_new_item_extensions_' . $optionNewId . '_' . $optionItemId];
                        $itemData['max_width']          = $data['course_option_new_item_width_' . $optionNewId . '_' . $optionItemId];
                        $itemData['max_height']         = $data['course_option_new_item_height_' . $optionNewId . '_' . $optionItemId];
                        break;
                    case 'select':
                        $itemData['title'] = $data['course_option_new_item_title_' . $optionNewId . '_' . $optionItemId];
                        break;
                }

                $optionItemModel->add($itemData);
                $itemOrder++;
            }
        }
    }

    /**
     * Add new bundle options.
     * @param  integer $itemId - Bundle course id.
     * @param  array  $data   - Data with bundle course options.
     */
    private function __addNewBundleOptions($itemId, $data = array())
    {
        // Just process this when there is new bundle option
        if (empty($data['option_new'])
            || $data['type'] != VSProductType::BUNDLE) {
            return;
        }

        // Loading bundle models
        $bundleOptionModel = VSModel::load($this, 'Bundle/BundleOption');
        $bundleOptionModel->setNoCommit();
        $bundleOptionItemModel = $bundleOptionModel->getItemModel();
        $bundleOptionItemModel->setNoCommit();

        $bundleOptionPrefix     = 'course_bundle_options_';
        $bundleOptionItemPrefix = 'course_bundle_items_';

        foreach ($data['option_new'] as $optionNewId) {
            $optionData['course_id'] = $itemId;

            // Ignore adding option if title is empty
            if (empty($data['option_new_title_' . $optionNewId])) {
                continue;
            }

            // Ignore adding option if bundle items is empty
            if (empty($data['option_item_' . $optionNewId])) {
                continue;
            }

            $optionData['title']      = $data['option_new_title_' . $optionNewId];
            $optionData['input_type'] = $data['option_new_input_type_' . $optionNewId];

            if (isset($data['option_new_require_' . $optionNewId])
                && $data['option_new_require_' . $optionNewId] == 'on') {
                $optionData['required'] = 1;
            } else {
                $optionData['required'] = 0;
            }

            if (isset($data['option_new_' . $optionNewId . '_default_item_id'])) {
                $optionData['default_id'] = $data['option_new_' . $optionNewId . '_default_item_id'];
            }

            $optionId = $bundleOptionModel->add($optionData);

            // Add bundle items to option
            $courseIds = array();
            $itemOrder  = 0;
            foreach ($data['option_item_' . $optionNewId] as $optionItemId) {
                // Ignore duplicate course in option items
                if (in_array($optionItemId, $courseIds)) {
                    continue;
                }

                $itemData['option_id']        = $optionId;
                $itemData['course_id']       = $optionItemId;
                $itemData['default_quantity'] = $data['option_item_' . $optionId . '_' . $optionItemId . '_default_quantity'];

                if (isset($data['option_item_' . $optionId . '_' . $optionItemId . '_user_define'])
                    && $data['option_item_' . $optionId . '_' . $optionItemId . '_user_define'] == 'on') {
                    $itemData['user_define'] = 1;
                } else {
                    $itemData['user_define'] = 0;
                }

                $itemData['order'] = $itemOrder;

                $bundleOptionItemModel->add($itemData);
                $courseIds[] = $optionItemId;
                $itemOrder++;
            }
        }
    }

    /**
     * Check if sku existed.
     * @param  string  $sku
     * @param  integer $ignoreId - course id ignore checking, use for edit.
     * @return boolean
     */
    public function hasSKU($sku = '', $ignoreId = 0)
    {
        // Consider empty sku always existed
        if (empty($sku)) {
            return true;
        }

        $condition = $this->_fieldPrefix . 'sku=' . $this->doQuote($sku) .
        ' AND ' . $this->_fieldPrefix . 'lang=' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode());

        if (!empty($ignoreId)) {
            $ignoreId = intval($ignoreId);
            $condition .= ' AND ' . $this->_primaryKey . '<>' . $ignoreId;
        }

        return $this->count($condition) > 0;
    }

    private function __validateSku($sku = '', $ignoreId = 0)
    {
        if (empty($sku)) {
            throw new VSException('Mã sản phẩm rỗng', 'course_sku_empty');
        }

        if ($this->hasSKU($sku, $ignoreId)) {
            $sku .= VSString::randomText();
        }

        return $sku;
    }

    /**
     * Synchronize configurable price of child course.
     * @param  VScourseEntity $course - Parent course entity.
     */
    public function syncConfigurablePrice(VScourseEntity $course)
    {
        // Get list of children id
        $itemPrefix = 'course_configurable_course_';

        $sql = 'SELECT ' . $itemPrefix . 'item_id AS id FROM ' . TABLE_PREFIX . 'course_configurable_course ' .
        'WHERE ' . $itemPrefix . 'course_id=' . $course->getId();
        $data = $this->query($sql);

        $ids = array();
        foreach ($data as $row) {
            $ids[] = $row['id'];
        }

        $sqlUpdate = 'UPDATE ' . $this->_tableName . ' SET ' .
        $this->_fieldPrefix . 'price = ?,' .
        $this->_fieldPrefix . 'special_price = ?,' .
        $this->_fieldPrefix . 'special_from = ?,' .
        $this->_fieldPrefix . 'special_to = ? ' .
        'WHERE ' . $this->_primaryKey . ' IN (' . VSString::implode(',', $ids) . ')';

        $result = $this->query($sqlUpdate, array(
            $course->getPrice(),
            $course->getSpecialPrice(),
            $course->getSpecialFrom(),
            $course->getSpecialTo(),
        ));

        if (false === $result) {
            throw new VSException(__METHOD__ . ' - There was an error while synchronizing configurable price');
        }

        $userGroupPrice = $course->userGroupPrice();
        if (empty($userGroupPrice)) {
            return;
        }

        $modelUserGroupPrice = VSModel::load($this, 'UserGroupPrice');
        $course            = $this->getByIds($ids);

        foreach ($course as $configurationcourse) {
            $ugPrices = $modelUserGroupPrice->getBycourse($configurationcourse);
            foreach ($ugPrices as $ugPrice) {
                $userGroupPriceData = array(
                    'course_id'    => $course->getId(),
                    'user_group_id' => 0,
                    'price'         => $userGroupPrice->getPrice(),
                );

                if (false === $ugPrice) {
                    $modelUserGroupPrice->add($userGroupPriceData);
                    continue;
                }

                $modelUserGroupPrice->edit($ugPrice->getId(), $userGroupPriceData);
            }
        }
    }

    /**
     * Add simple course to configurable course.
     * @param  integer $courseId - Configurable course id.
     * @param  array  $data      - List of course as configurable attributes.
     */
    private function __addConfigurablecourse($courseId, $data = array())
    {
        if ((isset($data['type']) && $data['type'] != VSProductType::CONFIGURABLE)
            || empty($data['configurable_attributes'])
            || empty($data['configurable_course_ids'])) {
            return;
        }

        // Start building mass insert query for configurable course & attributes
        $attributePrefix = 'course_configurable_attributes_';
        $attributeData   = array($attributePrefix . 'course_id' => $courseId);

        $arrValues = $arrBind = array();
        foreach ($data['configurable_attributes'] as $attributeId) {
            $attributeData[$attributePrefix . 'attribute_id'] = intval($attributeId);

            $arrValues = VSArray::merge(array_values($attributeData), $arrValues);
            $arrBind[] = '(?,?)';
        }

        $insertSql = 'INSERT INTO ' . TABLE_PREFIX . 'course_configurable_attributes ' .
        '(' . VSDatabase::getColumnString('', VSArray::keys($attributeData)) . ')' .
        ' VALUES ' . VSString::implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);

        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Add attribute linked to configurable course error. SQL: ' . $insertSql);
        }

        // Start building mass insert query for configurable course & its items
        $itemPrefix  = 'course_configurable_course_';
        $courseData = array($itemPrefix . 'course_id' => $courseId);

        $arrValues = $arrBind = array();
        foreach ($data['configurable_course_ids'] as $itemId) {
            $courseData[$itemPrefix . 'item_id'] = intval($itemId);

            $arrValues = VSArray::merge(array_values($courseData), $arrValues);
            $arrBind[] = '(?,?)';
        }

        $insertSql = 'INSERT INTO ' . TABLE_PREFIX . 'course_configurable_course ' .
        '(' . VSDatabase::getColumnString('', VSArray::keys($courseData)) . ')' .
        ' VALUES ' . VSString::implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);

        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Add course linked to configurable course error. SQL: ' . $insertSql);
        }
    }

    /**
     * Get unit id wheter unit value is unit id or just title.
     * Also auto create unit if not existed in database.
     * @param  string $unitValue
     * @return integer - Unit id
     */
    public function getUnitId($unitValue = '')
    {
        $modelUnit = VSModel::load($this, 'Unit');
        $unitValue = VSString::ucFirst($unitValue);

        if (intval($unitValue) > 0) {
            $unit   = $modelUnit->getItem($unitValue);
            $unitId = $unit->getId();
        } else {
            // $unit value is a string
            $unit = $modelUnit->getByTitle($unitValue);
            if (false === $unit) {
                $unitId = $modelUnit->add(array('title' => $unitValue));
            } else {
                $unitId = $unit->getId();
            }

        }

        return $unitId;
    }

    /**
     * Add tags to course.
     * @param  integer $itemId - course id to add.
     * @param  string  $tags   - Tag string separated by comma.
     * @author BabyWolf (Tony Nguyen)
     */
    private function __addTags($itemId = 0, $tags = array())
    {
        if (empty($itemId) && empty($tags)) {
            return;
        }

        // Adding tags
        $tagModel = VSModel::load('Tag');
        $tagModel->addTags($this, $itemId, $tags);
    }

    /**
     * Add a course.
     * @param  array $data - course data.
     */
    public function add($data = array())
    {
        if (!isset($data['lang']) || empty($data['lang'])) {
            // Auto set language with admin's current content language selection
            $data['lang'] = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        }
        // course type switching
        if (isset($data['has_weight'])) {
            // Simple course has no weight must be converted to virtual course
            if ($data['type'] == VSProductType::SIMPLE
                && $data['has_weight'] == 0) {
                $data['type'] = VSProductType::VIRTUAL;
            }

            // Virtual course has weight must be converted to simple course
            if ($data['type'] == VSProductType::VIRTUAL
                && $data['has_weight'] == 1) {
                $data['type'] = VSProductType::SIMPLE;
            }
        }

        $data['sku'] = $this->__validateSku($data['sku']);
        if (!empty($data['unit'])) {
            $data['unit_id'] = $this->getUnitId($data['unit']);
        }

        $courseId = parent::add($data);

        if (!empty($data['course_tags'])) {
            $this->__addTags($courseId, $data['course_tags']);
        }

        // Tier pricing
        if (VSSetting::s(VSRequest::vs(0) . '_use_tier_price', 0)) {
            $modelTierPrice = VSModel::load($this, 'TierPrice/');
            $modelTierPrice->addTocourse($courseId, $data);
        }

        // course option processing
        $this->__addOptions($courseId, $data);
        // Configurable course processing
        $this->__addConfigurablecourse($courseId, $data);
        // Bundle course processing
        // Add new bundle options & their items
        $this->__addNewBundleOptions($courseId, $data);
        // Adding related course processing
        if (!empty($data['related_course_ids'])) {
            $this->addToObject($this, $courseId, $data['related_course_ids']);
        }

        // User price processing
        if (VSSetting::s('course_use_user_group_price', 0) == 1
            && !empty($data['user_group_price'])) {
            $userGroupPriceData = array(
                'course_id'    => $courseId,
                'user_group_id' => 0,
                'price'         => $data['user_group_price']['price'],
            );
            $modelUserGroupPrice = VSModel::load($this, 'UserGroupPrice');
            $modelUserGroupPrice->add($userGroupPriceData);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_article', 0)
            && !empty($data['article_ids'])) {
            $modelArticle = VSModel::load('Article');
            $modelArticle->addToObject('course', $courseId, $data['article_ids']);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_use_business', 0)
            && !empty($data['business_ids'])) {
            $modelBusiness = VSModel::load('Business');
            $modelBusiness->addToObject('course', $courseId, $data['business_ids']);
        }

        // Location
        if (VSModule::checkInstall('Location') && VSSetting::s(VSRequest::vs(0) . '_use_location', 0)) {
            $modelLocation = VSModel::load('Location');
            $course       = $this->getItem($courseId);
            $modelLocation->addObject($course, $data['location']);
        }

        return $courseId;
    }

    public function edit($courseId = 0, $data = array())
    {
        $data['sku'] = $this->__validateSku($data['sku'], $courseId);

        if (!empty($data['unit'])) {
            $data['unit_id'] = $this->getUnitId($data['unit']);
        }

        $course = $this->getItem($courseId);
        VSEvent::trigger('admin/course/beforeEdit', $course, $data);
        $course = parent::edit($course->getId(), $data);

        if (!empty($data['course_tags'])) {
            $this->__addTags($courseId, $data['course_tags']);
        }

        // Tier pricing
        if (VSSetting::s(VSRequest::vs(0) . '_use_tier_price', 0)) {
            $modelTierPrice = VSModel::load($this, 'TierPrice/');
            $modelTierPrice->addTocourse($courseId, $data);
        }

        // course option processing
        $this->__addOptions($courseId, $data);
        // Configurable course processing
        $this->__addConfigurablecourse($courseId, $data);
        // Bundle course processing
        // Add new bundle options & their items
        $this->__addNewBundleOptions($courseId, $data);

        if (VSSetting::s('course_use_user_group_price', 0) == 1 && !empty($data['user_group_price'])) {
            $modelUserGroupPrice = VSModel::load($this, 'UserGroupPrice');

            $priceData = $data['user_group_price'];
            if (empty($priceData['id'])) {
                $userGroupPriceData = array(
                    'course_id'    => $courseId,
                    'user_group_id' => 0,
                    'price'         => $data['user_group_price']['price'],
                );

                $modelUserGroupPrice->add($userGroupPriceData);
            } else {
                $modelUserGroupPrice->edit($priceData['id'], $priceData);
            }
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_article', 0)
            && !empty($data['article_ids'])) {
            $modelArticle = VSModel::load('Article');
            $modelArticle->addToObject('course', $courseId, $data['article_ids']);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_use_business', 0)
            && !empty($data['business_ids'])) {
            $modelBusiness = VSModel::load('Business');
            $modelBusiness->addToObject('course', $courseId, $data['business_ids']);
        }

        // Location
        if (VSSetting::s(VSRequest::vs(0) . '_use_location', 0)) {
            $modelLocation = VSModel::load('Location');
            $modelLocation->addObject($course, $data['location']);
        }

        return $course;
    }

    /**
     * Delete related course with specified list of id of an object.
     * @param  mixed  $object     - String of object name or instance of object.
     * @param  integer $objectId   - Id of object that has related course.
     * @param  array   $courseIds - List of related course's id to delete.
     * @return boolean             - Result of deleting.
     */
    public function deleteRelated($object = null, $objectId = 0, $courseIds = array())
    {
        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object or object id is empty');
        }

        $moduleName = VSModule::parseName($object);
        $objectId   = intval($objectId);

        $sql = 'DELETE FROM ' . $this->__tableObject . ' ' .
        'WHERE ' . $this->__objectPrefix . 'object_type=? ' .
        'AND ' . $this->__objectPrefix . 'object_id=? ';

        if (!empty($courseIds)) {
            $sql .= 'AND ' . $this->__objectPrefix . 'course_id IN (' . VSString::implode(',', $courseIds) . ')';
        }

        $result = $this->query($sql, array($moduleName, $objectId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Deleting related course error. Query: ' . $sql);
        }

        return true;
    }

    /**
     * Delete an object that have related course.
     * @param  mixed $object         - String of object name or object instance.
     * @param  integer $objectId       - Id of object.
     * @param  array  $courseIds - Id of course.
     * @return boolean                - Deleting result.
     */
    public function removeObject($object = null, $objectId = 0)
    {
        $this->deleteRelated($object, $objectId);
    }

    /**
     * Add list of course to an object.
     * @param  mixed  $object     - String of object name or instance of object.
     * @param  integer $itemId     - Object id.
     * @param  array   $courseIds - List id of course.
     */
    public function addToObject($object = null, $objectId = 0, $courseIds = array())
    {
        // No need to do anything if there is no id.
        if (empty($courseIds)) {
            return;
        }

        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object or item id is empty.');
        }

        $moduleName = VSModule::parseName($object);
        $objectId   = intval($objectId);

        // Beginning transaction
        $this->start();

        // Start building mass insert query
        $data = array(
            $this->__objectPrefix . 'object_id'   => $objectId,
            $this->__objectPrefix . 'object_type' => $moduleName,
        );

        $arrValues = $arrBind = array();
        foreach ($courseIds as $courseId) {
            $data[$this->__objectPrefix . 'course_id'] = intval($courseId);

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->__tableObject . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Add object to course error. SQL: ' . $insertSql);
        }

        if ($this->_noCommit === false) {
            $this->end();
        }

        return true;
    }

    /**
     * Get related course of an object.
     * @param  integer $courseId - Id of object.
     * @return array             - List of VScourseEntity.
     */
    public function getRelatedcourse($object = null, $objectId = 0)
    {
        if (empty($object) || empty($objectId)) {
            throw new VSExeption(__METHOD__ . ' - Object or object id is empty');
        }

        $moduleName = VSModule::parseName($object);
        $objectId   = intval($objectId);

        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p ' .
        'LEFT JOIN ' . $this->__tableObject . ' o ' .
        'ON p.' . $this->_primaryKey . '=o.' . $this->__objectPrefix . 'course_id ' .
        'WHERE ' . $this->__objectPrefix . 'object_type=? ' .
        'AND ' . $this->__objectPrefix . 'object_id=? ' .
        'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';

        $data = $this->query($sql, array($moduleName, $objectId));

        $course = $this->parseEntities($data);

        return $course;
    }

    public function countByCategory($categoryId = 0)
    {
        if (empty($categoryId)) {
            VSDebug::logError('Count course by cateogry error: category id is empty.');
            return array();
        }

        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');

        $sql = 'SELECT count(p.' . $this->_primaryKey . ') FROM ' . $this->_tableName . ' p ' .
        'LEFT JOIN ' . $this->_tableCategoryObject . ' co ' .
        'ON co.' . $this->_categoryObjectPrefix . 'object_id = p.' . $this->_primaryKey . ' ' .
        'AND co.' . $this->_categoryObjectPrefix . 'object_type=' . $this->doQuote('course') . ' ' .
        'WHERE co.' . $this->_categoryObjectPrefix . 'category_id=' . intval($categoryId);

        $result = $this->query($sql);

        return $result[0][$this->_primaryKey];
    }

    public function getByCategory($categoryId = 0, $pageSize = '')
    {
        if (empty($categoryId)) {
            VSDebug::logError('Get course by cateogry error: category id is empty.');
            return array();
        }

        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');

        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p ' .
        'LEFT JOIN ' . $this->_tableCategoryObject . ' co ' .
        'ON co.' . $this->_categoryObjectPrefix . 'object_id = p.' . $this->_primaryKey . ' ' .
        'AND co.' . $this->_categoryObjectPrefix . 'object_type=' . $this->doQuote('course') . ' ' .
        'WHERE co.' . $this->_categoryObjectPrefix . 'category_id=' . intval($categoryId);

        if ($pageSize === '') {
            $pageSize = VSSetting::s(VSRequest::vs(0) . '_admin_default_pagesize', 15);
        }

        $list = $this->getPagingByCustomSQL($sql, $pageSize);
        $data = array();

        foreach ($list as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $item;
            $data[$item->getId()]         = $item;
        }

        $modelCategoryObject->mapItems($data, $modelCategory->getByModule(VSRequest::vs(0)));

        return $data;
    }

    public function getItem($id = 0, $reload = false)
    {
        $item = parent::getItem($id, $reload);

        // Add bundle options
        if ($item->getType() == VSProductType::BUNDLE) {
            // Loading bundle models
            $bundleOptionModel = VSModel::load($this, 'Bundle/BundleOption');
            $item->addBundleOptions($bundleOptionModel->getBycourseId($item->getId()));
        }
        // Add course options
        if ($item->getType() != VSProductType::GROUPED) {
            $optionModel = VSModel::load($this, 'Option/');
            $item->addOptions($optionModel->getBycourseId($item->getId()));
        }

        $item->addRelatedcourse($this->getRelatedcourse($this, $item->getId()));
        $this->loadConfigurableData($item);
        // Get tier price
        if (VSSetting::s(VSRequest::vs(0) . '_use_tier_price', 0)) {
            $modelTierPrice = VSModel::load($this, 'TierPrice/');
            $modelTierPrice->loadForcourse($item);
        }

        // Get user price
        if (VSSetting::s('course_use_user_group_price', 0)) {
            $modelUserGroupPrice = VSModel::load($this, 'UserGroupPrice');
            $prices              = $modelUserGroupPrice->getBycourse($item);
            if ($prices !== false) {
                $item->addUserGroupPrices($prices);
            }
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_article', 0)) {
            $modelArticle = VSModel::load('Article');
            $articles     = $modelArticle->getRelatedArticles('course', $item->getId());
            $item->addArticles($articles);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_use_business', 0)) {
            $modelBusiness = VSModel::load('Business');
            $businesses    = $modelBusiness->loadByObject($item);
            VSFileHandler::requestFeatured('Business', VSArray::keys($businesses));
        }

        // Location
        if (VSModule::checkInstall('Location') && VSSetting::s(VSRequest::vs(0) . '_use_location', 0)) {
            $modelLocation = VSModel::load('Location');
            $modelLocation->loadByObject($item);
        }

        // Unit
        if (!empty($item->getUnitId()) && VSSetting::s(VSRequest::vs(0) . '_unit', 0)) {
            $modelUnit = VSModel::load($this, 'Unit');
            $unit      = $modelUnit->getItem($item->getUnitId());
            $item->setUnit($unit);
        }

        return $item;
    }

    /**
     * Get all course or with filters.
     * @param  array  $filters.
     * @return array - List of VScourseEntity.
     */
    public function getAll($filters = array())
    {
        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p ';

        /**
         * Build condition
         */
        $condition   = array();
        $condition[] = 'p.' . $this->_fieldPrefix . 'lang=' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode());

        $isSearch = false;
        if (isset($filters['search']) && !empty($filters['search'])) {
            $condition[] = 'MATCH(p.' . $this->_fieldPrefix . 'title,p.' . $this->_fieldPrefix . 'sku) ' .
            'AGAINST(' . $this->doQuote($filters['search']) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;
        }

        // Virtual filter
        $requestModule = VSRequest::vs(0);
        if ($this->_entity->hasField('virtual') && !empty($requestModule)) {
            $condition[] = 'p.' . $this->_fieldPrefix . 'virtual = ' . $this->doQuote($requestModule);
        }
        // course type
        if (isset($filters['type']) && !empty($filters['type'])) {
            $condition[] = 'p.' . $this->_fieldPrefix . 'type IN (' . VSString::implode(',', $filters['type']) . ')';
        }
        // Ignore ids
        if (isset($filters['ignore_ids']) && !empty($filters['ignore_ids'])) {
            $condition[] = 'p.' . $this->_primaryKey . ' NOT IN(' . VSString::implode(',', $filters['ignore_ids']) . ')';
        }
        // Min price
        if (isset($filters['min_price']) && !empty($filters['min_price'])) {
            $condition[] = 'p.' . $this->_fieldPrefix . 'price >= ' . $this->doQuote($filters['min_price']);
        }
        // Min quantity
        if (isset($filters['min_quantity']) && !empty($filters['min_quantity'])) {
            $condition[] = 'p.' . $this->_fieldPrefix . 'quantity >= ' . $this->doQuote($filters['min_quantity']);
        }

        // Simple filters
        if (isset($filters['simple'])) {
            foreach ($filters['simple'] as $field => $value) {
                if (is_int($value)) {
                    $value = intval($value);
                } else {
                    $value = $this->doQuote($value);
                }

                $condition[] = 'p.' . $this->_fieldPrefix . $field . ' = ' . $value;
            }
        }

        // Category filter
        $joinSql = '';
        if (isset($filters['categories']) && !empty($filters['categories'])) {
            $categoryIds = VSArray::removeEmpty($filters['categories']);
            if (!empty($categoryIds)) {
                $joinSql .= 'LEFT JOIN ' . $this->_tableCategoryObject . ' co ' .
                'ON co.' . $this->_categoryObjectPrefix . 'object_id=p.' . $this->_primaryKey;
                $condition[] = 'co.' . $this->_categoryObjectPrefix . 'category_id IN (' . VSString::implode(',', $categoryIds) . ')';
            }
        }

        // Sorting
        // Default sort
        $order = '';
        if ($isSearch === false) {
            // Default sorting
            $order = ' ORDER BY p.' . $this->_fieldPrefix . 'order DESC, p.' . $this->_primaryKey . ' DESC';
            if (!empty($filters['sort'])) {
                $orderString = '';
                foreach ($filters['sort'] as $field => $type) {
                    if ($this->_entity->hasField($field)) {
                        $orderString .= 'p.' . $this->_fieldPrefix . $field . ' ' . $type . ',';
                    }
                }

                if (!empty($orderString)) {
                    $order = ' ORDER BY ' . trim($orderString, ',');
                }
            }
        }

        $sql .= $joinSql . ' WHERE ' . VSString::implode(' AND ', $condition) . $order;
        if (empty($filters['limit'])) {
            $pageSize = VSSetting::s(VSRequest::vs(0) . '_admin_default_pagesize', 15);
        } else {
            $pageSize = $filters['limit'];
        }

        $data     = $this->getPagingByCustomSQL($sql, $pageSize, true);
        $course = $this->parseEntities($data);

        // Get categories
        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');
        $modelCategoryObject->mapItems($course, $modelCategory->getByModule('course'));

        return $course;
    }

    public function searchAdvanced($title, $cate, $property, $noLimit = false)
    {
        if (strlen($title) < 3 && empty($cate) && empty($property)) {
            throw new VSException(
                'Từ khoá tìm kiếm phải có ít nhất 3 ký tự',
                'course_search_keyword_length_error'
            );
        }

        // Get categories
        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');
        $langCode            = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        $totalRow            = 0;
        $requestModule       = VSRequest::vs(0);
        $arrayBind           = array();

        if (empty($cate) && empty($property)) {
            $arrayBind[] = $langCode;
            $arrayBind[] = '%{$title}%';
            $arrayBind[] = '%{$title}%';
            $arrayBind[] = '%{$title}%';
            $arrayBind[] = '%{$title}%';
            $selectSql   = 'SELECT * FROM ';
            $countSql    = 'SELECT COUNT(' . $this->_primaryKey . ') as total FROM ';
            $searchSql   = '`' . $this->_tableName . '` ' .
            'WHERE ' . $this->_fieldPrefix . 'lang = ? ' .
            'AND (MATCH (' . $this->_fieldPrefix . 'title,' . $this->_fieldPrefix . 'sku) ' .
            'AGAINST(? IN NATURAL LANGUAGE MODE) ' .
            'OR ' . $this->_fieldPrefix . 'title LIKE ? ' .
            'OR ' . $this->_fieldPrefix . 'intro LIKE ? ' .
            'OR ' . $this->_fieldPrefix . 'sku LIKE ?) ';
        } elseif (empty($property)) {
            $arrayBind[] = 'course';
            $arrayBind[] = $langCode;
            $selectSql   = 'SELECT p.* FROM ';
            $countSql    = 'SELECT COUNT(p.' . $this->_primaryKey . ') as total FROM ';
            $searchSql   = $this->_tableName . ' p ' .
            'LEFT JOIN ' . $this->_tableCategoryObject . ' co ' .
            'ON co.' . $this->_categoryObjectPrefix . 'object_id = p.' . $this->_primaryKey . ' ' .
            'AND co.' . $this->_categoryObjectPrefix . 'object_type = ? ' .
            'WHERE p.' . $this->_fieldPrefix . 'lang = ? ';

            if (empty($title)) {
                $arrayBind[] = intval($cate);
                $searchSql .= 'AND co.' . $this->_categoryObjectPrefix . 'category_id = ? ';
            } else {
                $arrayBind[] = '%{$title}%';
                $arrayBind[] = '%{$title}%';
                $arrayBind[] = '%{$title}%';
                $arrayBind[] = '%{$title}%';
                $arrayBind[] = intval($cate);
                $searchSql .= 'AND (MATCH (p.' . $this->_fieldPrefix . 'title,p.' . $this->_fieldPrefix . 'sku) ' .
                'AGAINST(? IN NATURAL LANGUAGE MODE) ' .
                'OR p.' . $this->_fieldPrefix . 'title LIKE ? ' .
                'OR p.' . $this->_fieldPrefix . 'sku LIKE ? ' .
                'OR p.' . $this->_fieldPrefix . 'intro LIKE ?) ' .
                'AND co.' . $this->_categoryObjectPrefix . 'category_id = ? ';
            }
        } else {
            $arrayBind[] = 'course';
            $selectSql   = 'SELECT p.* FROM ';
            $countSql    = 'SELECT COUNT(p.' . $this->_primaryKey . ') as total FROM ';
            $searchSql   = $this->_tableName . ' p ';

            if (!empty($cate)) {
                $arrayBind[] = 'course';
                $searchSql .= 'LEFT JOIN ' . $this->_tableCategoryObject . ' co ' .
                'ON co.' . $this->_categoryObjectPrefix . 'object_id = p.' . $this->_primaryKey . ' ' .
                'AND co.' . $this->_categoryObjectPrefix . 'object_type = ? ';
            }

            $arrayBind[] = $langCode;
            $searchSql .= 'WHERE p.' . $this->_fieldPrefix . 'lang = ? ';

            if (!empty($title)) {
                $arrayBind[] = '%{$title}%';
                $arrayBind[] = '%{$title}%';
                $arrayBind[] = '%{$title}%';
                $arrayBind[] = '%{$title}%';
                $searchSql .= 'AND (MATCH (p.' . $this->_fieldPrefix . 'title) ' .
                'AGAINST(? IN NATURAL LANGUAGE MODE) ' .
                'OR p.' . $this->_fieldPrefix . 'title LIKE ? ' .
                'OR p.' . $this->_fieldPrefix . 'sku LIKE ? ' .
                'OR p.' . $this->_fieldPrefix . 'intro LIKE ?) ';
            }

            $arrayBind[] = intval($property);

            if (!empty($cate)) {
                $arrayBind[] = intval($cate);
                $searchSql .= 'AND co.' . $this->_categoryObjectPrefix . 'category_id = ? ';
            }
        }

        if ($this->_entity->hasField('virtual')) {
            $arrayBind[] = VSRequest::vs(0);
            $searchSql .= 'AND ' . $this->_fieldPrefix . 'virtual = ? ';
        }

        $searchSql .= 'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';

        if (!$noLimit) {
            // Identify start row
            if ($pageSize = VSSetting::s(VSRequest::vs(0) . '_default_pagesize', 15)) {
                $currentPage = intval(VSRequest::get('page'));
                if ($currentPage < 1) {
                    $currentPage = 1;
                }

                $startRow = ($currentPage - 1) * $pageSize;
                // Counting results
                $countResult = $this->query($countSql . $searchSql, $arrayBind);
                $totalRow    = $countResult[0]['total'];
                // Reset naughty start row
                if ($startRow > $totalRow) {
                    $startRow = $totalRow - $pageSize;
                }

                if ($startRow < 0) {
                    $startRow = 0;
                }
                // Setting start row and limit record set
                $searchSql .= ' LIMIT {$startRow},{$pageSize}';
                // Build paging
                $paging                = VSPaging::getInstance();
                $this->_pagingElements = $paging->build($totalRow, $pageSize);
            }
        }

        $results = $this->query($selectSql . $searchSql, $arrayBind);
        $data    = array(
            'list'  => array(),
            'total' => $totalRow,
        );

        foreach ($results as $k => $v) {
            $data['list'][$v[$this->_primaryKey]] = clone $this->_entity->init($v);
        }

        $modelCategoryObject->mapItems($data['list'], $modelCategory->getByModule($requestModule));

        return $data;
    }

    // use VScourseModelTrait;
}
