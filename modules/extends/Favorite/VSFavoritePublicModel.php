<?php
/**
 * Class VSFavoritePublicModel
 * @category Module
 * @package Favorite
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSFavoritePublicModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'favorites';
     protected $_primaryKey     = 'favorites_id';
     protected $_fieldPrefix    = 'favorites_';
     protected $_user = null;

     /**
      * Get default favorite list of an user.
      * @return VSFavoriteEntity
      */
     public function getDefault() {
         if(!$this->_user instanceof VSUserEntity) {
             throw new VSException(__METHOD__." - Unauthorized user");
         }

         $data = $this->first();

         if(!empty($data)) {
             $favorite = $this->parseEntity($data);
             return $favorite;
         }

         // Generate default favorite list
         $lang = VSLanguagePublic::getInstance();
         $data = array(
             'user_id' => $this->_user->getId(),
             'title' => $lang->t('favorite_default_name',"Danh mục yêu thích"),
             'shared' => 0
         );

         $favoriteId = parent::add($data);
         $favorite = $this->getItem($favoriteId);

         return $favorite;
     }

     /**
      * Get favorite of an user by id.
      * This function is same as get item but item must be belong to a specified user.
      * @param  VSUserEntity $user
      * @param  integer      $id   [description]
      * @return VSFavoriteEntity
      */
     public function getItemOfUser(VSUserEntity $user, $id = 0) {
         $data = $this->get(array(),array(
             $this->_fieldPrefix.'user_id' => $user->getId(),
             $this->_primaryKey => $id
         ));
         
         if(empty($data)) {
              $data =  array('user_id'=> $user->getId(),
                            'shared'=> 0,
                            ); 
              $favorite = $this->add($data);
              return $this->getItem($favorite);
             //throw new VSException(__METHOD__." - Could not find user favorite");
         }
         
         $favorite = $this->parseEntity(current($data));

         return $favorite;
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
         $this->_user = VSModel::getInstance()->load("User")->getLoggedIn();
     }
}
