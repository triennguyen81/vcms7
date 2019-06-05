<?php
/**
 * Class VSAdminPublicModel
 * @category Module
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.2.1
 * @since VCMS 7.5, Admin 1.2.1
 */

require_once 'Trait/VSModel.php';

class VSAdminPublicModel extends VSAdmin {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'admin';
     protected $_primaryKey     = 'admin_id';
     protected $_fieldPrefix    = 'admin_';

     use VSAdminModelTrait;
     /**
      * Get admin account by id.
      * @param  integer $adminId
      * @return VSAdminEntity
      */
     public function getItem($adminId = 0, $reload = false) {
         $admin = parent::getItem($adminId, $reload);
         $admin->setPassword('');

         // Loading profile
         if(VSSetting::s('admin_enable_profile', 0)
         && VSModule::checkInstall('Profile'))
         {
             $modelProfile = VSModel::load('Profile');
             $modelProfile->loadByAdmin($admin);
         }
         
         return $admin;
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
