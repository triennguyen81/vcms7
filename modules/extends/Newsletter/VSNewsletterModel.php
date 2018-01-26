<?php
/**
 * Class VSNewsletterModel
 */

class VSNewsletterModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'newsletters';
    protected $_primaryKey  = 'newsletters_id';
    protected $_fieldPrefix = 'newsletters_';

    protected $_langTable    = TABLE_PREFIX . 'newsletter_langs';
    protected $_langPrefix   = 'newsletter_langs_';
    protected $_newsletterId = 'newsletter_id';

    protected $_tableCategory  = TABLE_PREFIX . 'categories_objects';
    protected $_prefixCategory = 'categories_objects_';

    protected $_useCategory = true;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * Overwrite function get an item with its primary key.
     * @param  integer $itemId
     * @param boolean $reload reload item (updated from db) or get it from cache
     * @return object return Entity object
     */
    public function getItem($itemId = 0, $reload = false)
    {
        $itemId = intval($itemId);
        $item   = parent::getItem($itemId, $reload);

        foreach (VSLanguageBackend::getInstance()->getAll(true) as $lang) {
            $langCode = $lang->getCode();

            $where = array(
                $this->_langPrefix . $this->_newsletterId => $item->getId(),
                $this->_langPrefix . 'lang'               => $langCode,
            );

            $newsletter = $this->get(array(), $where, '', $this->_langTable);

            if (!empty($newsletter)) {
                $item->setTitleLang($newsletter[0][$this->_langPrefix . 'title'], $langCode);
            }
        }

        return $item;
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

        $data = $this->getPaging(array('where' => $arrWhere));

        return $this->parseEntities($data);
    }

    public function getRecentByStatus($status = 1, $langCode = null)
    {
        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'lang'   => $langCode,
            $this->_fieldPrefix . 'status' => intval($status),
        ), 'ORDER BY ' . $this->_primaryKey . ' DESC LIMIT 0,1');

        if (empty($data)) {
            return array();
        }

        if (!empty($data[0][$this->_primaryKey])) {
            return $this->getItem($data[0][$this->_primaryKey]);
        }

        return array();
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
        $data['lang'] = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();

        $newsletterId = parent::add($data);
        $langData     = array(
            $this->_langPrefix . $this->_newsletterId => $newsletterId,
        );

        foreach (VSLanguageBackend::getInstance()->getAll(true) as $lang) {
            $langCode = $lang->getCode();

            if ($langCode == $data['lang']) {
                continue;
            }

            $langData[$this->_langPrefix . 'lang'] = $langCode;

            if (!empty($data['title_' . $langCode])) {
                $langData[$this->_langPrefix . 'title'] = $data['title_' . $langCode];
                $this->insert($langData, $this->_langTable);
            }
        }
    }

    /**
     * Overwite edit method of parent.
     * @param  integer $itemId - Item id to edit.
     * @param  array   $data   - Data to update.
     * @return boolean
     */
    public function edit($itemId = 0, $data = array())
    {
        $newsletter = parent::edit($itemId, $data);

        foreach (VSLanguageBackend::getInstance()->getAll(true) as $lang) {
            $langData = array();
            $langCode = $lang->getCode();

            if ($langCode == VSLanguageBackend::getInstance()->getContentLanguage()->getCode()) {
                continue;
            }

            $where = array(
                $this->_langPrefix . $this->_newsletterId => $newsletter->getId(),
                $this->_langPrefix . 'lang'               => $langCode,
            );

            $newsletterLang = $this->get(array(), $where, '', $this->_langTable);

            if (!empty($data['title_' . $langCode])) {
                $langData[$this->_langPrefix . 'title'] = $data['title_' . $langCode];

                if (empty($newsletterLang)) {
                    $this->insert($langData, $this->_langTable);
                } else {
                    $this->update($langData, $where, '', $this->_langTable);
                }
            }
        }
    }
}
