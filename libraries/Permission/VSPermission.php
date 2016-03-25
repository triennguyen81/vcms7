<?php
/**
 * Class VSPermission
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 */

 class VSPermission extends VSModelBackend
{
    private static $__instance = null;

    protected $_tableName   = TABLE_PREFIX . 'permissions';
    protected $_primaryKey  = 'permissions_id';
    protected $_fieldPrefix = 'permissions_';

    /**
     * GetInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public static function display() {
        $params = func_get_args();
        $body = array_shift($params);
        $hasPermTag = strpos($body,"<hasperm>");

        $admin = VSAdmin::getInstance()->getAuthenticatedAdmin();
        $adminMode = VSSession::get('admin_mode');
        $result = null;
        $content = "";
        foreach($params as $path) {
            if($path == 'nolock') break;
            if($adminMode == 'permission') {
                $content .= '<a title="'.VSLanguageBackend::getInstance()->t('global_add_permission',"Thiết lập tính năng này vào phân quyền").
                '" href="'.BASE_URL.BASE_ADMIN.'?vs=permission/add&path='.$path.'&url='.VSRequest::vs().'"><i class="text-red fa fa-unlock-alt"></i></a>';
                continue;
            }

            if($result!==false && $admin->hasPermission($path)===true)
                $result = true;
        }
        // If admin mode is permission, priority to process the followings
        if($adminMode == 'permission') {
            if(in_array('nolock',$params)) return;
            // Make sure admin has add permission
            if($admin->hasPermission('permission/add')) {
                if($hasPermTag !== false) {
                    echo preg_replace("/<hasperm>(.*)<\/hasperm>/s",$content,$body), PHP_EOL;
                }
                else echo $content;
            }

            return; // Ignore the other process
        }

        // If user has permission output body
        if($result===true) {
            $str = str_replace(array('<hasperm>','</hasperm>'),"",$body);
            echo "{$str}", PHP_EOL;
            return;
        }
    }

    public function getAll($active=false)
    {
        $where = array();
        if($active) $where[$this->_fieldPrefix.'status'] = 1;

        $permissionsData = $this->get(array(), array(), "ORDER BY permissions_path");
        foreach ($permissionsData as $k => $v) {
            $permissionItem = clone $this->_entity->init($v);
            $this->_items[$permissionItem->getId()] = $permissionItem;
        }

        return $this->_items;
    }
}
