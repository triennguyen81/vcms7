<?php
/**
 * Class VSFavoritePublicController
 * @category Module
 * @package Favorite
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSFavoritePublicController extends VSControllerPublic {
    private static $__instance = null;
    public $model;

    /**
     * GetInstance
     * @return $__instance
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

        $this->model         = VSModel::getInstance()->load($this);
        $this->modelItem = VSModel::getInstance()->load($this->model,"Item");

        // Module breadcrumb
        if(!empty($this->request->vs(0)) && VSSetting::s($this->request->vs(0).'_show_module_breadcrumb',1)) {
            $link = (!$this->request->vs(1) || $this->request->vs(1) == 'index') ? '' : $this->request->vs(0);
            $this->view->addNav($this->lang->t($this->request->vs(0) . "_nav", ucfirst($this->request->vs(0))), $link);
        }
    }

    /**
     * Check login.
     */
    public function checkLogin()
    {
        $modelUser = VSModel::getInstance()->load("User");
        if (!($user = $modelUser->getLoggedIn())) {
            VSAlert::setError($this->lang->t('favorite_require_login', "Bạn cần phải đăng nhập để thực hiện chức năng yêu cầu"));
            VSSession::set('login_return', VSRequest::referrer());
            VSRedirect::to('user/login');
        }

        return $user;
    }

    public function index() {
        $user = $this->checkLogin();

        try {
            $limit = VSSetting::s('favorite_index_pagesize',9);

            $favoriteItems = $this->modelItem->getByUser($user, $limit, true);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->render('Favorite/home', array(
            'favoriteItems' => $favoriteItems
        ));
    }

    /**
     * Remove favorite item process
     */
    public function remove() {
        $user = $this->checkLogin();
        $itemId = $this->request->vs(2);

        try {
            // Getting item
            $item = $this->modelItem->getItem($itemId);
            $favorite = $this->model->getItemByUser($user,$item->getFavoriteId());

            $this->modelItem->remove($item->getId());

            $msg = $this->lang->t('favorite_remove_item_success',"Xoá đối tượng khỏi danh mục ưa thích thành công");
            VSAlert::setSuccess($msg);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to("favorite");
    }

    /**
     * Ajax remove.
     */
    public function postRemove() {
        $user = $this->checkLogin();
        $itemId = $this->request->post('id');

        $result = array(
            'status' => true,
            'message' => $this->lang->t('favorite_remove_item_success',"Xoá đối tượng khỏi danh mục ưa thích thành công")
        );

        try {
            // Getting item
            $item = $this->modelItem->getItem($itemId);
            $favorite = $this->model->getItemByUser($user,$item->getFavoriteId());

            $this->modelItem->remove($item->getId());
            $result['objectId'] = $item->getObjectId();
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    /**
     * Add to favorite process.
     */
    public function postAdd() {
        $user = $this->checkLogin();

        $favoriteId = $this->request->post('fid');
        $data = array(
            'object_type' => $this->request->post('type'),
            'object_id' => $this->request->post('id')
        );

        $result = array(
            'status' => true,
            'message' => $this->lang->t('favorite_add_item_success',"Thêm vào danh mục ưa thích thành công")
        );

        try {
            // Get favorite list
            if(empty($favoriteId)) $favorite = $this->model->getDefault();
            else $favorite = $this->model->getItemByUser($user, $favoriteId);

            $result['itemId'] = $this->modelItem->addToFavorite($favorite,$data);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }
}
