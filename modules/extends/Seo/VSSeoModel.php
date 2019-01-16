<?php
/**
 * Class VSSeoModel
 * @category Module
 * @package SEO
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSSeoModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'seo';
    protected $_primaryKey     = 'seo_id';
    protected $_fieldPrefix    = 'seo_';

    /**
     * Get hreflang items by specified object.
     * @param  VSEntity $object
     * @return array - List of hreflang items or FALSE if no items.
     */
    public function getHrefLang(VSEntity $object)
    {
        $modelHreflang = VSModel::load($this, 'Hreflang');
        $objectType    = VSModule::parseName($object);

        // Getting first item by object
        $hreflangItems = $modelHreflang->getByObject($object);

        return $hreflangItems;
    }

    /**
     * Add hreflang alternative of an object.
     * @param  string  $objectType
     * @param  integer $objectId
     * @param  array   $data       - Must have hreflangs key.
     */
    public function addHrefLang($objectType = '', $objectId = 0, $data = [])
    {
        $objectId = intval($objectId);
        if (empty($objectType) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Wheter object type or object id is empty');
        }

        if(!isset($data['hreflangs'])) {
            // This one just make sure developer implement right
            throw new VSException(__METHOD__ .' - No hreflang data to add');
        }

        $data['hreflangs'] = VSArray::removeEmpty($data['hreflangs']);
        // Nothing to do if user didn't input hreflang data
        if (empty($data['hreflangs'])) {
            return;
        }

        $modelHreflang = VSModel::load($this, 'Hreflang');
        $currentLanguageCode = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        // Check if the alternative already in group
        $hreflangs = $modelHreflang->getByAlternativeIds($data['hreflangs']);
        if(!empty($hreflangs)) {
            // Get first one from list of hreflangs
            $hreflang = VSArray::first($hreflangs);
            // Get all items in group
            $hreflangs = $modelHreflang->getByItem($hreflang);
            if(empty($hreflangs[$currentLanguageCode])) {
                // No language code defined in group, add this object to group
                $dataHreflang = [
                    'language_code'  => $currentLanguageCode,
                    'object_type'    => $hreflang->getObjectType(),
                    'object_id'      => $hreflang->getObjectId(),
                    'alternative_id' => $objectId,
                ];

                $modelHreflang->add($dataHreflang);
                return;
            }

            $hreflang = $hreflangs[$currentLanguageCode];
            if($hreflang->isGroupItem()) {
                $modelHreflang->changeObjectId($hreflang, $objectId);
                return;
            }

            $modelHreflang->updateField($hreflang->getId(), 'alternative_id', $objectId);
            return;
        }

        // If there is no hreflangs, then this should be new group
        // Adding first hreflang item
        $dataHreflang = [
            'language_code'  => $currentLanguageCode,
            'object_type'    => $objectType,
            'object_id'      => $objectId,
            'alternative_id' => $objectId,
        ];

        $modelHreflang->add($dataHreflang);

        foreach ($data['hreflangs'] as $languageCode => $objectId) {
            $dataHreflang['language_code']  = $languageCode;
            $dataHreflang['alternative_id'] = intval($objectId);
            $modelHreflang->add($dataHreflang);
        }
    }

    /**
     * Get instance of object for Singleton.
     * @return $__instance - Instance of object.
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll($loadUsers = false)
    {
        $elements = array();
        $data     = $this->getPagingData($elements);

        $coinAccounts = array();
        $userIds      = array();
        foreach ($data as $row) {
            $coinAccount                         = $this->parseEntity($row);
            $coinAccounts[$coinAccount->getId()] = $coinAccount;
            $userIds[$coinAccount->getId()]      = $coinAccount->getUserId();
        }

        // Load users for coin acounts
        if ($loadUsers) {
            $modelUser = VSModel::load("User");
            $users     = $modelUser->getByIds($userIds);

            foreach ($userIds as $coinAccountId => $userId) {
                $coinAccounts[$coinAccountId]->addParent($users[$userId]);
            }
        }

        return $coinAccounts;
    }
}
