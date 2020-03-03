<?php
/*
 * Class VSMarketplaceBackendController
 * @category Marketplace
 * @package Module
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2019 VCMS Team
 * @version 1.0
 * @since VCMS 7.5.3
 */

class VSMarketplaceBackendController extends VSControllerBackend {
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

        $this->model         = VSModel::load($this);

        // Module breadcrumb
        $this->view->addNav($this->lang->t('marketplace_nav', 'Sàn thương mại'), VSRequest::vs(0));
    }

    /**
     * Display list of sellers
     *
     * @return void
     */
    public function sellers() {
        $sellers = $this->model->getAll();
        
        $userIds = [];
        foreach($sellers as $seller) {
            $userIds[] = $seller->getUserId();
        }

        $modalUser = VSModel::load('User');
        $users = $modalUser->getByIds($userIds);

        $this->view->make([
            'sellers' => $sellers,
            'users' => $users
        ]);
    }
}