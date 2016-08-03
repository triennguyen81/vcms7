<?php
/**
 * Class VSbannerModel
 */

class VSBannerModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'banners';
    protected $_primaryKey  = 'banners_id';
    protected $_fieldPrefix = 'banners_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll()
    {
        $list = $this->get();
        $data = array();

        foreach ($list as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $data[$item->getId()]         = $item;
            $this->_items[$item->getId()] = $item;
        }

        return $data;
    }

    public function add($data = array())
    {
        $data[$this->_fieldPrefix . 'lang'] = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        $data[$this->_fieldPrefix . 'key']  = VSString::filterDataKey($data[$this->_fieldPrefix . 'title']);

        return parent::add($data);
    }

    public function publicGet($key = '')
    {
        if (empty($key)) {
            VSDebug::logError('Get banner fail because key is empty');
            return array();
        }

        $key = VSString::filterDataKey($key);

        if ($banner = $this->get(array(), array(
            $this->_fieldPrefix . 'key'    => $key,
            $this->_fieldPrefix . 'status' => 1,
        ))) {
            return $this->getItem($banner[0][$this->_primaryKey]);
        }

        try {
            $newBannerId = $this->add(array(
                $this->_fieldPrefix . 'lang'  => VSLanguagePublic::getInstance()->getLanguage()->getCode(),
                $this->_fieldPrefix . 'title' => VSString::convertDataKey2Humanize($key),
            ));
        } catch (VSException $e) {
            VSDebug::logError('Add banner in public error: ' . $e->message());
            return array();
        }

        return $this->getItem($newBannerId);
    }
}
