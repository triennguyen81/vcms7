<?php
/**
 * Class VSBannerModel
 * @category Module
 * @package Banner
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.4.1
 * @since VCMS 7.0, Banner 1.0
 */

class VSBannerModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'banners';
    protected $_primaryKey  = 'banners_id';
    protected $_fieldPrefix = 'banners_';
    private $__modelImage   = null;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);

        $this->__modelImage = VSModel::load($this, 'Image');
    }

    public function loadByKey($key = '', $varName = '', $title = '')
    {
        if (empty($key) || empty($varName)) {
            return false;
        }

        $banner = $this->publicGet($key, $title);
        if (false === $banner) {
            return false;
        }

        VSFileHandler::request('Banner', $banner->getId());
        $view = VSView::getInstance();
        $view->addGlobal($varName, $banner);

        return $banner;
    }

    public function getItem($itemId = 0, $reload = false)
    {
        $item = parent::getItem($itemId);

        $images = $this->__modelImage->getByBanner($item);
        $item->addImages($images);

        return $item;
    }

    /**
     * get all banners in table
     * @param  boolean $getDisabled just get any banners with status=1 if false, otherwise get all
     * @return array array object banner entity
     */
    public function getAll($getDisabled = true)
    {
        $elements['where'] = [
            $this->_fieldPrefix . 'lang' => VSLanguageBackend::getInstance()->getContentLanguage()->getCode()
        ];

        if (!$getDisabled) {
            $elements['where'][$this->_fieldPrefix . 'status'] = 1;
        }

        $elements['paging'] = true;
        $elements['order']  = $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';
        $list               = $this->getPagingData($elements);

        return $this->parseEntities($list);
    }

    private function __addImages($bannerId = 0, $imageData = [])
    {
        if (empty($bannerId) || empty($imageData)) {
            return;
        }

        foreach ($imageData as $fileId => $imgData) {
            $data = array(
                'banner_id' => $bannerId,
                'file_id'   => $fileId,
                'from'      => VSDateTime::parseInputDate($imgData['from']),
                'to'        => VSDateTime::parseInputDate($imgData['to']),
            );

            $this->__modelImage->add($data);
        }
    }

    public function edit($bannerId = 0, $data = [], $option = [])
    {
        parent::edit($bannerId, $data);
        $this->__addImages($bannerId, $data['banner_images']);

        return $bannerId;
    }
    /**
     * add data to banners tables
     * @param array $data array of data
     * @return int retunr id of new banner, throw a error if fail
     */
    public function add($data = [], $options = [])
    {
        $data['lang'] = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        if (empty($data['key'])) {
            $data['key'] = VSString::filterDataKey($data['title']);
        }

        $bannerId = parent::add($data);
        $this->__addImages($bannerId, $data['banner_images']);

        return $bannerId;
    }

    /**
     * get 1 banner with key
     * @param  string $key     key of banner, key allow a-z, A-Z, 0-9 and underscore (_)
     * @param  string $title   title of banner
     * @return array|object    return object banner entity if key exist, otherwise an empty array
     */
    public function publicGet($key = '', $title = '')
    {
        if (empty($key)) {
            VSDebug::logError('Get banner fail because key is empty');
            return false;
        }

        $key      = VSString::filterDataKey($key);
        $langCode = VSLanguagePublic::getInstance()->getLanguage()->getCode();
        $data     = $this->get([], array(
            $this->_fieldPrefix . 'lang' => $langCode,
            $this->_fieldPrefix . 'key'  => $key,
        ));

        if (empty($data)) {
            try {
                if (empty($title)) {
                    $title = VSString::convertDataKey2Humanize($key);
                }
                // Use parent method to avoid auto language code from backend
                $newBannerId = parent::add(array(
                    'key'    => $key,
                    'lang'   => $langCode,
                    'title'  => $title,
                    'status' => 1,
                ));

                $banner = $this->getItem($newBannerId);
            } catch (VSException $e) {
                VSDebug::logError('Add banner in public error: ' . $e->message());
                return false;
            }
        } else {
            $banner = $this->parseEntity(current($data));
        }

        if (!$banner->getStatus()) {
            return false;
        }

        $timeTracking = empty(VSSetting::s('banner_time_tracking', 0)) ? false : true;
        $images       = $this->__modelImage->getByBanner($banner, $timeTracking);
        $banner->addImages($images);

        return $banner;
    }
}
