<?php
/**
 * Class VSNewsletterModel
 */

class VSNewsletterModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'newsletters';
    protected $_primaryKey  = 'newsletters_id';
    protected $_fieldPrefix = 'newsletters_';

    protected $_tableCategory  = TABLE_PREFIX . 'categories_objects';
    protected $_prefixCategory = 'categories_objects_';

    protected $_useCategory = true;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * get all newsletters
     * @param  boolean $getDisabled just get any newsletters with status=1 if false, otherwise get all
     * @return array object newsletter entity
     */
    public function getAll($getDisabled = true)
    {
        $arrWhere = array(
            $this->_fieldPrefix . 'lang' => VSLanguageBackend::getInstance()->getContentLanguage()->getCode(),
        );

        if (!$getDisabled) {
            $arrWhere[$this->_fieldPrefix . 'status'] = 1;
        }

        $data = $this->get(array(), $arrWhere);
        $list = $this->parseEntities($data);

        $categories = [];
        // Get categories
        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');
        $categories          = $modelCategory->getByModule('Newsletter');

        $modelCategoryObject->mapItems($list, $categories);

        return $list;
    }

    /**
     * Load newsletters for each of categories.
     * @param  array  $categories - List of VSCategoryEntity.
     * @param  array  $filters    - List of filters
     * @return array              - List of loaded VSNewsletterEntity.
     */
    public function loadByCategories($categories = [], $filters = [])
    {
        if (empty($categories)) {
            return [];
        }

        $conditions = [];

        if (isset($filters['status'])) {
            $conditions[] = 'n.' . $this->_fieldPrefix . 'status=' . intval($filters['status']);
        }

        $sql = [];
        foreach ($categories as $categoryId => $category) {
            $conditions['category'] = 'co.' . $this->_prefixCategory . 'category_id = ' . $categoryId;
            $stringCondition        = VSSTring::implode(' AND ', $conditions);

            $sql[] = 'SELECT n.*,(' . $categoryId . ') as category_id FROM ' . $this->_tableName . ' n
                LEFT JOIN ' . $this->_tableCategory . ' co
                    ON co.' . $this->_prefixCategory . 'object_id = n.' . $this->_primaryKey . '
                WHERE ' . $stringCondition . '
                ORDER BY n.' . $this->_fieldPrefix . 'order DESC,n.' . $this->_primaryKey . ' DESC' . (empty($filters['limit']) ? '' : ' LIMIT 0,' . $limit);
        }

        $unionSql = 'SELECT l.* FROM (' . VSString::implode(' UNION ALL ', $sql, '(%s)') . ') AS l';

        $data = $this->query($unionSql);

        $list = [];
        foreach ($data as $row) {
            $item = $this->parseEntity($row);
            $categories[$row['category_id']]->addChild($item);
            $list[$item->getId()] = $item;
        }

        return $list;
    }

    /**
     * Overwrite add method of parent.
     * @param  array $data - Data to add.
     */
    public function add($data = array())
    {
        // Proccess time
        $data['time'] = empty($data['time']) ? '0000-00-00' : VSDateTime::parseInputDate($data['time']);
        $data['lang'] = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();

        return parent::add($data);
    }

    /**
     * Overwite edit method of parent.
     * @param  integer $itemId - Item id to edit.
     * @param  array   $data   - Data to update.
     * @return boolean
     */
    public function edit($itemId = 0, $data = array())
    {
        $itemId       = intval($itemId);
        $data['time'] = empty($data['time']) ? '0000-00-00' : VSDateTime::parseInputDate($data['time']);

        return parent::edit($itemId, $data);
    }
}
