<?php
/**
 * Class VSBannerPublicController
 * @category Module
 * @package Banner
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.0
 */

class VSBannerPublicController extends VSControllerPublic
{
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
        $this->model = VSModel::load("Banner");
    }

    public function view() {
        $bannerId = $this->request->vs(2);

        try {
            $banner = $this->model->getItem($bannerId);
            VSFileHandler::request('Banner', $banner->getId());

            $this->view->render('Banner/view', [
                'banner' => $banner
            ]);
        }
        catch(VSException $e) {
            $this->error404();
        }
    }
}
