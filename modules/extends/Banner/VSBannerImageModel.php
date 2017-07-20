<?php
/**
 * Class VSBannerImageModel
 * @category Module
 * @package Banner
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSBannerImageModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'banner_images';
     protected $_primaryKey     = 'banner_images_id';
     protected $_fieldPrefix    = 'banner_images_';
     //protected $_multipleCategory = true;

     public function getByBanner(VSBannerEntity $banner, $noExpired = false) {
         $sql = "SELECT * FROM ".$this->_tableName;

         $condition = array();
         $condition[] = $this->_fieldPrefix."banner_id=".$banner->getId();

         if($noExpired == true) {
             $condition[] = $this->_fieldPrefix."from <= NOW() AND (".
                $this->_fieldPrefix."to >= NOW() OR ".$this->_fieldPrefix."to = '0000-00-00 00:00:00')";
         }

         $sql .= " WHERE ".VSString::implode(" AND ", $condition);
         $data = $this->query($sql);
         
         $images = array();
         foreach($data as $row) {
             $image = $this->parseEntity($row);
             $images[$image->getFileId()] = $image;
         }

         return $images;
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
}
