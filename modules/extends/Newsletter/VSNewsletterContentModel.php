<?php
/**
 * Class VSNewsletterContentModel
 */

class VSNewsletterContentModel extends VSModelBackend
{
    protected $_tableName    = TABLE_PREFIX . 'newsletter_contents';
    protected $_primaryKey   = 'newsletter_contents_id';
    protected $_fieldPrefix  = 'newsletter_contents_';
    protected $_newsletterId = 'newsletter_id';

    protected $_langTable  = TABLE_PREFIX . 'newsletter_content_langs';
    protected $_langPrefix = 'newsletter_content_langs_';
    protected $_contentId  = 'newsletter_content_id';

    protected $_tableCategory  = TABLE_PREFIX . 'categories_objects';
    protected $_prefixCategory = 'categories_objects_';

    protected $_useCategory = true;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * get all newsletter contents
     * @param int $newsletterId newsletter id
     * @param boolean $getDisabled just get any newsletters with status=1 if false, otherwise get all
     * @return array object newsletter entity
     */
    public function getAll($newsletterId = 0, $getDisabled = true)
    {
        if (empty($newsletterId)) {
            return array();
        }

        $arrWhere = array(
            $this->_fieldPrefix . $this->_newsletterId => intval($newsletterId),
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
                $this->_langPrefix . $this->_contentId => $itemId,
                $this->_langPrefix . 'lang'            => $langCode,
            );

            $content = $this->get(array(), $where, '', $this->_langTable);

            if (!empty($content)) {
                $item->setTitleLang($content[0][$this->_langPrefix . 'title'], $langCode);
                $item->setLinkLang($content[0][$this->_langPrefix . 'link'], $langCode);
                $item->setTimeLang($content[0][$this->_langPrefix . 'time'], $langCode);
            }
        }

        return $item;
    }

    /**
     * Load newsletter contents for each of categories.
     * @param  array  $categories   - List of VSCategoryEntity.
     * @param  int    $newsletterId - Id of newsletter has contents
     * @param  array  $filters      - List of filters
     * @return array                - List of loaded VSNewsletterEntity.
     */
    public function loadByCategories($categories = [], $newsletterId = 0, $filters = [])
    {
        if (empty($categories) || empty($newsletterId)) {
            return [];
        }

        $conditions = ['n.' . $this->_fieldPrefix . $this->_newsletterId => intval($newsletterId)];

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
            $item = $this->getItem($row[$this->_primaryKey]);
            $categories[$row['category_id']]->addChild($item);
            $list[$item->getId()] = $item;
        }

        return $list;
    }

    /**
     * Overwrite add method of parent.
     * @param array $data - Data to add.
     */
    public function add($data = array())
    {
        $data['lang'] = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();

        $contentId   = parent::add($data);
        $contentData = array(
            $this->_langPrefix . $this->_contentId => $contentId,
        );

        foreach (VSLanguageBackend::getInstance()->getAll(true) as $lang) {
            $langCode = $lang->getCode();

            if ($langCode == $data['lang']) {
                continue;
            }

            $contentData[$this->_langPrefix . 'lang'] = $langCode;

            if (!empty($data['title_' . $langCode])) {
                $contentData[$this->_langPrefix . 'title'] = $data['title_' . $langCode];
            }

            if (!empty($data['link_' . $langCode])) {
                $contentData[$this->_langPrefix . 'link'] = $data['link_' . $langCode];
            }

            if (!empty($data['time_' . $langCode])) {
                $contentData[$this->_langPrefix . 'time'] = $data['time_' . $langCode];
            }

            if (!empty($data['title_' . $langCode]) || !empty($data['link_' . $langCode]) || !empty($data['time_' . $langCode])) {
                $this->insert($contentData, $this->_langTable);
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
        $itemId = intval($itemId);

        parent::edit($itemId, $data);

        foreach (VSLanguageBackend::getInstance()->getAll(true) as $lang) {
            $contentData = array();
            $langCode    = $lang->getCode();

            if ($langCode == VSLanguageBackend::getInstance()->getContentLanguage()->getCode()) {
                continue;
            }

            if (!empty($data['title_' . $langCode])) {
                $contentData[$this->_langPrefix . 'title'] = $data['title_' . $langCode];
            }

            if (!empty($data['link_' . $langCode])) {
                $contentData[$this->_langPrefix . 'link'] = $data['link_' . $langCode];
            }

            if (!empty($data['time_' . $langCode])) {
                $contentData[$this->_langPrefix . 'time'] = $data['time_' . $langCode];
            }

            $where = array(
                $this->_langPrefix . $this->_contentId => $itemId,
                $this->_langPrefix . 'lang'            => $langCode,
            );

            $content = $this->get(array(), $where, '', $this->_langTable);

            if (!empty($contentData)) {
                if (empty($content)) {
                    $contentData[$this->_langPrefix . $this->_contentId] = $itemId;
                    $contentData[$this->_langPrefix . 'lang']            = $langCode;

                    $this->insert($contentData, $this->_langTable);
                } else {
                    $this->update($contentData, $where, '', $this->_langTable);
                }
            }
        }
    }
}
