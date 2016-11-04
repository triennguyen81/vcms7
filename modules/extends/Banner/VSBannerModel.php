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

    /**
     * get all banners in table
     * @param  boolean $getDisabled just get any banners with status=1 if false, otherwise get all
     * @return array array object banner entity
     */
    public function getAll($getDisabled = true)
    {
        $elements['where'] = array($this->_fieldPrefix . 'lang' => VSLanguageBackend::getInstance()->getContentLanguage()->getCode());

        if (!$getDisabled) {
            $elements['where'][$this->_fieldPrefix . 'status'] = 1;
        }

        $elements['order'] = $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';
        $list              = $this->getPaging($elements);
        $data              = array();

        foreach ($list as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $data[$item->getId()]         = $item;
            $this->_items[$item->getId()] = $item;
        }

        return $data;
    }

    /**
     * add data to banners tables
     * @param array $data array of data
     * @return int retunr id of new banner, throw a error if fail
     */
    public function add($data = array())
    {
        $data[$this->_fieldPrefix . 'lang'] = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        $data[$this->_fieldPrefix . 'key']  = VSString::filterDataKey($data[$this->_fieldPrefix . 'title']);

        return parent::add($data);
    }

    /**
     * get 1 banner with key
     * @param  string $key key of banner, key allow a-z, A-Z, 0-9 and underscore (_)
     * @return array|object return object banner entity if key exist, otherwise an empty array
     */
    public function publicGet($key = '')
    {
        if (empty($key)) {
            VSDebug::logError('Get banner fail because key is empty');
            return array();
        }

        $key = VSString::filterDataKey($key);

        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'key'    => $key
        ));

        if(empty($data)) {
            try {
                $newBannerId = $this->add(array(
                    $this->_fieldPrefix . 'key'   => $key,
                    $this->_fieldPrefix . 'lang'  => VSLanguagePublic::getInstance()->getLanguage()->getCode(),
                    $this->_fieldPrefix . 'title' => VSString::convertDataKey2Humanize($key),
                    $this->_fieldPrefix . 'status' => 1,
                ));

                $banner = $this->getItem($newBannerId);
            } catch (VSException $e) {
                VSDebug::logError('Add banner in public error: ' . $e->message());
                return array();
            }
        }
        else $banner = $this->parseEntity(current($data));

        if(!$banner->getStatus()) return array();
        
        return $banner;
    }
}
