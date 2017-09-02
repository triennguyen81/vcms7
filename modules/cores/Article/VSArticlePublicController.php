<?php
/**
 * Class VSArticlePublicController
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen (nam.nv@vietsol.net)
 * @copyright 2004-2016 VCMS Group
 * @version 1.5
 * @since VCMS 7.0, Article 1.0
 */
class VSArticlePublicController extends VSControllerPublic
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
        $this->model        = VSModel::getInstance()->load($this);
        $this->modelBackend = VSModelBackend::getInstance()->load('VSArticleModel');

        $this->modelFile     = VSFile::getInstance();
        $this->modelCategory = VSModel::getInstance()->load('VSCategoryModel');

        // Module breadcrumb
        if (!empty($this->request->vs(0)) && VSSetting::s($this->request->vs(0) . '_show_module_breadcrumb', 1)) {
            $this->view->addNav($this->lang->t($this->request->vs(0) . '_nav', ucfirst($this->request->vs(0))), $this->request->vs(0));
        }
    }

    /**
     * Index action.
     */
    public function index()
    {
        $categories = array();
        $articles   = array();
        $limit      = VSSetting::s($this->request->vs(0) . '_public_index_limit', 10);

        if (VSSetting::s($this->request->vs(0) . '_public_view_load_categories', 0)) {
            $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));
            // Remove root category
            VSArray::shift($categories);
        }

        if (VSSetting::s($this->request->vs(0) . '_public_view_index_by', 'category') == 'category') {
            $articles = $this->model->loadForCategories($categories, $limit);
        }

        if (VSSetting::s($this->request->vs(0) . '_public_view_index_by', 'category') == 'recent') {
            // Getting recent articles
            $loadCategory = VSSetting::s($this->request->vs(0) . '_public_view_index_recent_load_category', 0);
            $articles     = $this->model->virtualFilters(array($this->request->vs(0)))
                ->getRecent($limit, $loadCategory, array(), true);
        }

        $articleImgs = VSFile::getInstance()->getRepresentative('article', array_keys($articles));

        $this->view->setTitle($this->lang->t($this->request->vs(0) . '_public_title', 'Bài viết'));
        $this->view->setTitleTag($this->lang->t($this->request->vs(0) . '_public_title_tag', 'Bài viết'));
        $this->view->setMetaDescription($this->lang->t($this->request->vs(0) . '_public_meta_description', 'Bài viết'));
        $this->view->setMetaKeyword($this->lang->t($this->request->vs(0) . '_public_meta_keyword', 'bài viết, bai viet'));

        // Not show breadcrumbs for index page
        $this->view->clearNav();

        $this->view->render('Article/home', array(
            "articles"    => $articles,
            "articleImgs" => $articleImgs,
            'categories'  => $categories,
        ));

    }

    public function category()
    {
        $id               = intval($this->request->vs(2));
        $category         = $this->modelCategory->getItem($id);
        $moduleName       = $this->request->vs(0);
        $vars             = array();
        $vars['category'] = $category;
        // Load module categories
        if (VSSetting::s($moduleName . '_category_load_module_category', 0)) {
            $vars['categories'] = $this->modelCategory->getModuleCategories($moduleName);
            VSArray::shift($vars['categories']);
        }

        if (VSSetting::s($this->request->vs(0) . '_category_file_image', 0)) {
            $categoryImgs = $this->modelFile->getDataByListIds('Category', $category->getId());
            foreach ($categoryImgs as $imgId => $img) {
                if ($img->getData('representative') == 2) {
                    $category->setFeatureImage($img);
                    unset($categoryImgs[$imgId]);
                    break;
                }
            }

            $vars['categoryImgs'] = $categoryImgs;
        }

        $filters = array(
            'limit'  => VSSetting::s($this->request->vs(0) . '_public_category_limit', 8),
            'paging' => true,
        );

        $articles            = $this->model->getByCategories(array($id), $filters);
        $articleImgs         = VSFile::getInstance()->getRepresentative('article', VSArray::keys($articles));
        $vars['articles']    = $articles;
        $vars['articleImgs'] = $articleImgs;

        if (VSSetting::s(VSRequest::vs(0) . '_category_load_first_article_data', 0) && !empty($articles)) {
            $article              = current($articles);
            $vars['articleFiles'] = $this->modelFile->getDataByListIds('Article', $article->getId());
        }
        // Load Article documents on category
        $articleDocs         = VSFile::getInstance()->getRepresentative('article_docs', VSArray::keys($articles));
        $vars['articleDocs'] = $articleDocs;

        // Set category nav
        if (VSSetting::s($this->request->vs(0) . '_category_show_category_breadcrumb', 1)) {
            if ($category->getLevel() > 1) {
                $cateParents = $this->modelCategory->getPath($category->getId());
                VSArray::pop($cateParents, false);

                foreach ($cateParents as $c) {
                    if (!$c->isRoot()) {
                        $this->view->addNav($c->getTitle(), $c->getItemSlug());
                    }
                }
            } else {
                $this->view->clearNav();
            }
        }

        // set page title
        $this->view->setTitle($category->getTitle());
        $this->view->setTitleTag($category->getTitleTag());
        $this->view->make($vars);
    }

    /**
     * View article detail.
     */
    public function detail()
    {
        $id         = intval($this->request->vs(2));
        $moduleName = $this->request->vs(0);

        try {
            // Getting item to view detail
            $article    = $this->model->getItem($id);
            $articleIds = array($article->getId());

            if (!empty(VSRequest::vs(0)) && VSSetting::s(VSRequest::vs(0) . '_has_related_product', 0)
                && VSModule::checkInstall("Product")) {
                $modelProduct = VSModel::getInstance()->load("Product");
                $modelProduct->loadRelatedProducts(array($article->getId() => $article));
            }

            if (VSModule::checkInstall('Attribute') && VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 0)) {
                $modelAttribute = VSModel::getInstance()->load("Attribute");
                $modelAttribute->loadForObjects(array($article->getId() => $article));
            }

            $limit = VSSetting::s($this->request->vs(0) . '_detail_other_limit', 5);
            // Getting same category article
            $sameCategoryArticles = array();
            if (VSSetting::s($this->request->vs(0) . '_detail_show_same_category', 0)) {
                $sameCategoryArticles = $this->model->getSameCategory($id, false, $limit);
            }

            // Get recent articles
            $recentArticles = array();
            if (VSSetting::s($this->request->vs(0) . '_detail_show_recent_article', 0)) {
                $recentArticles = $this->model->virtualFilters(array($this->request->vs(0)))->getRecent($limit);
            }
            // Get related articles
            $relatedArticles = array();
            if (VSSetting::s($this->request->vs(0) . '_detail_related_article', 1)) {
                $relatedArticles = $this->model->getRelatedArticles('Article', $id);
            }

            // Get older articles
            $olderArticles = array();
            if (VSSetting::s($this->request->vs(0) . '_detail_show_older_article', 0)) {
                $filters = array(
                    'limit'        => $limit,
                    'category_ids' => $article->parentIds(),
                    'modules'      => array($this->request->vs(0)),
                    'other'        => array(
                        'id' => "<" . $article->getId(),
                    ),
                );

                $olderArticles     = $this->model->getAll($filters);
                $noOfOlderArticles = count($olderArticles);
                if ($noOfOlderArticles < $limit) {
                    $olderArticles += $this->model->virtualFilters(array($this->request->vs(0)))->getRecent(
                        $limit - $noOfOlderArticles,
                        false, array($article->getId())
                    );
                }
            }

            $vars = array(
                'article'              => $article,
                'sameCategoryArticles' => $sameCategoryArticles,
                'recentArticles'       => $recentArticles,
                'olderArticles'        => $olderArticles,
                'relatedArticles'      => $relatedArticles,
            );

            $vars['articleImgs']  = $this->modelFile->getRepresentative('Article', VSArray::keys($this->model->getItems()));
            $vars['articleFiles'] = $this->modelFile->getDataByListIds('Article', $article->getId());
            $vars['articleDocs']  = $this->modelFile->getDataByListIds('Article_docs', $article->getId());

            // Setting title & title tag
            $this->view->setTitle($article->getTitle());
            $this->view->setTitleTag($article->getTitleTag() ? $article->getTitleTag() : $article->getTitle());
            $this->view->setMetaDescription($article->getDescription());
            $this->view->setMetaKeyword($article->getKeyword());
            // Set canonical URL
            $this->view->setCanonical(VSURL::base() . $article->getItemSlug());

            // Load module categories
            if (VSSetting::s($moduleName . '_detail_load_module_category', 0)) {
                $vars['categories'] = $this->modelCategory->getModuleCategories($moduleName);
                VSArray::shift($vars['categories']);
            }

            // Set category nav
            if (VSSetting::s($this->request->vs(0) . '_detail_show_category_breadcrumb', 1)) {
                $categories = $article->getParents();
                // Get first not root parents
                $firstParent = null;
                foreach ($categories as $category) {
                    if (!$category->isRoot()) {
                        $firstParent = $category;
                        break;
                    }
                }

                if ($firstParent instanceof VSCategoryEntity) {
                    $this->view->addNav($firstParent->getTitle(), $firstParent->getItemSlug());
                }
            }

            if (VSSetting::s($this->request->vs(0) . '_detail_show_item_breadcrumb', 1)) {
                $this->view->addNav($article->getTitle());
            }

            // Tracking article views
            if (VSSetting::s($this->request->vs(0) . '_view_tracking', 0)) {
                $modelTracking = VSModel::getInstance()->load($this->model, 'Tracking');
                $modelTracking->increase($article);
            }

            $this->view->make($vars);
        } catch (VSException $e) {
            // VSDebug::logError($e->message());
            // VSRedirect::to('/');
            $this->error404($e->message());
        }
    }

    /**
     * Post search processing.
     */
    public function postSearch()
    {
        $keyword = $this->request->post('keyword');
        VSRedirect::to($this->request->vs(0) . '/search/' . $keyword);
    }

    public function search()
    {
        $keyword = $this->request->vs(2);

        try {
            $articles = $this->model->searchTitle($keyword);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $articleQuantity = count($articles);
        if ($articleQuantity > 0) {
            $this->setMessage(sprintf($this->lang->t('article_search_success', 'Tìm được <strong>%d</strong> bài viết với từ khoá <strong>%s</strong>.'), $articleQuantity, $keyword));
        } else {
            $this->setMessage(sprintf($this->lang->t('article_find_not_found', 'Không có bài viết nào phù hợp với từ khoá <strong>%s</strong>.'), $keyword));
        }

        $articleImgs = $this->modelFile->getRepresentative('article', VSArray::keys($articles));

        $this->view->renderWithFile('Article/search', array(
            'articles'    => $articles,
            'keyword'     => $keyword,
            'articleImgs' => $articleImgs,
        ));
    }
}
