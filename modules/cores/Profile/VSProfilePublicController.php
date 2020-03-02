<?php
/**
 * Class VSProfilePublicController
 * @category Module
 * @package Profile
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4
 */

class VSProfilePublicController extends VSControllerPublic
{
    private static $__instance = null;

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
        $this->model = VSModel::load($this);
    }

    public function detail() {
        $profileId = $this->request->vs(2);

        try {
            $profile = $this->model->getItem($profileId);
            VSFileHandler::requestFeatured('Profile', [ $profile->getId() ]);

            $modelArticle = VSModel::load('Article');
            $articles = $modelArticle->getByAuthor($profile);
            VSFileHandler::requestFeatured('Article', VSArray::keys($articles));
            
            $this->view->make([
                'profile' => $profile,
                'articles' => $articles
            ]);
        }
        catch(VSException $e) {
            $this->error404();
        }
    }
}
