<?php
/**
 * Class VSArticlePublicJson
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 */

class VSArticlePublicJson extends VSControllerPublic
{
    private static $__instance = null;

    /**
     * getInstance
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
        $this->model         = VSModel::load('Article');
    }

    /**
     * Return the logged in user data.
     * @return array
     */
    public function detail() {
        $articleId = $this->request->post('articleId');
        $thumbnailWidth = $this->request->post('thumbWidth');
        $thumbnailHeight = $this->request->post('thumbHeight');

        $article = $this->model->getItem($articleId);

        VSFileHandler::request('Article', [ $article->getId() ]);

        $result = $article->toArray();
        foreach(VSFileHandler::load()->get($article) as $image) {
            $dataImage['url'] = $image->getURL();
            if(!empty($thumbnailWidth) && !empty($thumbnailHeight)) {
                $dataImage['thumb'] = $image->getThumbURL($thumbnailWidth, $thumbnailHeight);
            }

            $result['images'][] = $dataImage;
        }

        return $result;
    }
}
