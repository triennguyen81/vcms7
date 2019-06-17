<?php
/**
 * Class VSArticlePublicController
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen (nam.nv@vietsol.net)
 * @copyright 2004-2018 VCMS Group
 * @version 1.5
 * @since VCMS 7.0, Article 1.0
 */
<<<<<<< HEAD
class VSArticlePublicController extends VSControllerPublic {
	private static $__instance = null;
	public $model;

	/**
	 * GetInstance
	 * @return $__instance
	 */
	public static function getInstance() {
		if (null === self::$__instance) {
			self::$__instance = new self();
		}

		return self::$__instance;
	}

	public function __construct() {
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
	public function index() {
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

	public function category() {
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
		// Load Attribute for category
		if (VSModule::checkInstall('Attribute') && VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 0)) {
			$modelAttribute = VSModel::getInstance()->load("Attribute");
			$modelAttribute->loadForObjects($vars['articles']);
		}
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
	public function detail() {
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
	public function postSearch() {
		$keyword = $this->request->post('keyword');
		VSRedirect::to($this->request->vs(0) . '/search/' . $keyword);
	}

	public function search() {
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
=======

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
        $this->model         = VSModel::load($this);
        $this->modelBackend  = VSModelBackend::getInstance()->load('Article');
        $this->modelFile     = VSFile::getInstance();
        $this->modelCategory = VSModel::load('Category');
        $this->modelTag      = VSModel::load('Tag');

        // Load attribute model
        if (VSModule::checkInstall('Attribute') && VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 0)) {
            $this->modelAttribute = VSModel::load('Attribute');
        }

        // Module breadcrumb
        if (!empty(VSRequest::vs(0)) && VSSetting::s(VSRequest::vs(0) . '_show_module_breadcrumb', 1)) {
            $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav', ucfirst(VSRequest::vs(0))), VSRequest::vs(0));
        }
    }

    public function rss()
    {
        $moduleName = strtolower($this->request->vs(0));

        $virtuals = [];
        $rssLimit = VSSetting::s('article_rss_limit', 20);
        if (!empty($moduleName)) {
            $rssLimit   = VSSetting::s($moduleName . '_rss_limit', 20);
            $virtuals[] = $moduleName;
        }

        if (VSRequest::vs(2) == 'category' && !empty(VSRequest::vs(3))) {
            $category = $this->modelCategory->getItem(intval(VSRequest::vs(3)));
            $articles = $this->model->getCategoryRss($category, $rssLimit);
        } else {
            $articles = $this->model->virtualFilters($virtuals)->getRecent($rssLimit, false, [], false);
        }

        VSFileHandler::requestFeatured('Article', VSArray::keys($articles));

        $this->view->setMetaDescription($this->lang->t('home_meta_description', 'Viet Solution CMS'));

        $this->view->pureRender('Article/rss', array(
            'articles' => $articles,
        ));
    }

    /**
     * Index action.
     */
    public function index()
    {
        $categories = [];
        $articles   = [];

        $moduleName = $this->request->vs(0);
        if (empty($moduleName)) {
            $moduleName = 'article';
        }

        $limit = VSSetting::s($moduleName . '_public_index_limit', 10);

        if (VSSetting::s($moduleName . '_public_index_load_categories', 0)) {
            $categories = $this->modelCategory->getByModule($moduleName);
            // Remove root category
            VSArray::shift($categories);
            VSFileHandler::requestFeatured('Category', VSArray::keys($categories));
        }

        /**
         * Load articles
         */
        if (VSSetting::s($moduleName . '_public_view_index_by', 'recent') == 'recent') {
            // Getting recent articles
            $loadCategory = VSSetting::s($moduleName . '_public_view_index_recent_load_category', 0);
            $articles     = $this->model->virtualFilters([$moduleName])
                ->getRecent($limit, $loadCategory, [], true);
        }

        if (VSSetting::s($moduleName . '_public_view_index_by', 'recent') == 'category') {
            $articles = $this->model->loadByCategories($categories, ['limit' => $limit]);
        }

        if (VSSetting::s($moduleName . '_public_view_index_by', 'recent') == 'order') {
            $loadCategory = VSSetting::s($moduleName . '_public_view_index_recent_load_category', 0);

            $articles = $this->model->getAll([
                'modules'       => [$moduleName],
                'limit'         => $limit,
                'load_category' => $loadCategory,
                'sort'          => ['order' => 'DESC'],
                'paging'        => true,
            ]);
        }

        // Load attribute for articles
        if (isset($this->modelAttribute) && VSSetting::s($moduleName . '_public_index_load_attributes', 0)) {
            $this->modelAttribute = VSModel::load('Attribute');
            $this->modelAttribute->loadByObjects($articles);
        }

        VSFileHandler::requestFeatured('Article', VSArray::keys($articles));

        if (VSSetting::s($moduleName . '_public_view_index_load_tags', 0)) {
            $this->modelTag->loadByObjects($articles);
        }

        $this->view->setTitle($this->lang->t($moduleName . '_public_title', 'Bài viết'));
        $this->view->setTitleTag($this->lang->t($moduleName . '_public_title_tag', 'Bài viết'));
        $this->view->setMetaDescription($this->lang->t($moduleName . '_public_meta_description', 'Bài viết'));
        $this->view->setMetaKeyword($this->lang->t($moduleName . '_public_meta_keyword', 'bài viết, bai viet'));
        // Set canonical URL
        $canonical = VSURL::base();
        if (!empty($this->request->vs(0))) {
            $canonical .= VSPath::getInstance()->getAlias($moduleName, VSPath::NON_REDIRECT);
        }

        $this->view->setCanonical($canonical);

        $this->view->render('Article/home', array(
            'articles'   => $articles,
            'categories' => $categories,
        ));

    }

    public function postIndex()
    {
        VSJson::process(function () {
            $categories = [];
            $articles   = [];

            $moduleName = $this->request->vs(0);
            if (empty($moduleName)) {
                $moduleName = 'article';
            }

            $limit = VSSetting::s($moduleName . '_public_index_limit', 10);

            /**
             * Load articles
             */
            if (VSSetting::s($moduleName . '_public_view_index_by', 'recent') == 'recent') {
                // Getting recent articles
                $loadCategory = VSSetting::s($moduleName . '_public_view_index_recent_load_category', 0);
                $articles     = $this->model->virtualFilters([$moduleName])
                    ->getRecent($limit, $loadCategory, [], true);
            }

            if (VSSetting::s($moduleName . '_public_view_index_by', 'recent') == 'category') {
                $articles = $this->model->loadByCategories($categories, ['limit' => $limit]);
            }

            if (VSSetting::s($moduleName . '_public_view_index_by', 'recent') == 'order') {
                $loadCategory = VSSetting::s($moduleName . '_public_view_index_recent_load_category', 0);

                $articles = $this->model->getAll([
                    'modules'       => [$moduleName],
                    'limit'         => $limit,
                    'load_category' => $loadCategory,
                    'sort'          => ['order' => 'DESC'],
                    'paging'        => true,
                ]);
            }

            // Load attribute for articles
            if (isset($this->modelAttribute) && VSSetting::s($moduleName . '_public_index_load_attributes', 0)) {
                $this->modelAttribute = VSModel::load('Attribute');
                $this->modelAttribute->loadByObjects($articles);
            }

            VSFileHandler::requestFeatured('Article', VSArray::keys($articles));

            if (VSSetting::s($moduleName . '_public_view_index_load_tags', 0)) {
                $this->modelTag->loadByObjects($articles);
            }

            $paging = VSPaging::getInstance();
            $result = [
                'totalRows'  => $paging->getRows(),
                'isLastPage' => $paging->isLastPage(),
            ];

            $result['html'] = $this->view->render('Article/items.more', [
                'articles' => $articles,
            ], false);

            return $result;
        });
    }

    /**
     * Render category page.
     */
    public function postCategory()
    {
        VSJson::process(function () {
            $categoryId = intval($this->request->vs(2));
            $category   = $this->modelCategory->getItem($categoryId);
            $moduleName = $this->request->vs(0);

            if ($category->getStatus() == 0) {
                $this->error404();
            }

            VSFileHandler::requestFeatured('Category', $category->getId());

            $vars             = [];
            $vars['category'] = $category;
            $limit            = VSSetting::s($moduleName . '_public_category_limit', 8);

            // Load attribute for this category
            if (isset($this->modelAttribute) && VSSetting::s($moduleName . '_category_allow_select_attribute', 0)) {
                $this->modelAttribute->loadByObjects([$category->getId() => $category]);

                // if category has attribute pagesize then reset limit show list articles
                if ($category->attribute('pagesize') instanceof VSAttribute) {
                    if (!empty($category->attribute('pagesize')->value())) {
                        $limit = intval($category->attribute('pagesize')->value());
                    }
                }
            }

            $filters = [];
            $cateIds = [$categoryId];

            // Load descendants categories
            if (VSSetting::s($moduleName . '_public_category_load_descendants', 0)) {
                $descendants = $this->modelCategory->getDescendants($categoryId);
                if (!empty($descendants)) {
                    $cateIds = VSArray::merge($cateIds, VSArray::keys($descendants));
                }
            }

            if (VSSetting::s($moduleName . '_public_category_load_children', 0)) {
                $childrens = $this->modelCategory->getChildren($categoryId);
                if (!empty($childrens)) {
                    $cateIds = VSArray::merge($cateIds, VSArray::keys($childrens));
                }

                $category->setChildren($childrens);
            }

            $filters['paging'] = true;
            $filters['limit']  = $limit;
            $articles          = $this->model->getByCategories($cateIds, $filters);
            $vars['articles']  = $articles;

            VSFileHandler::requestFeatured('Article', VSArray::keys($articles));

            // Load attribute for articles of this category
            if (isset($this->modelAttribute) && VSSetting::s($moduleName . '_public_category_load_attributes', 0)) {
                $this->modelAttribute = VSModel::load('Attribute');
                $this->modelAttribute->loadByObjects($articles);
            }

            $paging = VSPaging::getInstance();
            $result = [
                'totalRows'  => $paging->getRows(),
                'isLastPage' => $paging->isLastPage(),
            ];

            $result['html'] = $this->view->render('Article/items.more', [
                'articles' => $articles,
            ], false);

            return $result;
        });
    }

    /**
     * Render category page.
     */
    public function category()
    {

        try {
            $categoryId = intval($this->request->vs(2));
            $category   = $this->modelCategory->getItem($categoryId);
            $moduleName = $this->request->vs(0);

            if ($category->getStatus() == 0) {
                throw new VSException(
                    'Trang mà bạn đang xem đã bị khóa bởi quản trị viên hoặc xóa khỏi hệ thống',
                    'article_category_disabled'
                );
            }
        } catch (VSException $e) {
            $this->error404();
        }

        VSFileHandler::requestFeatured('Category', $category->getId());

        $vars             = [];
        $vars['category'] = $category;
        $limit            = VSSetting::s($moduleName . '_public_category_limit', 8);

        // Load module categories
        if (VSSetting::s($moduleName . '_public_category_load_categories', 0)) {
            $vars['categories'] = $this->modelCategory->getByModule($moduleName);
            VSArray::shift($vars['categories']);
        }

        if (VSSetting::s($moduleName . '_public_category_file_image', 0)) {
            VSFileHandler::request('Category', $category->getId());
        }

        // Load attribute for this category
        if (VSSetting::s($moduleName . '_category_allow_select_attribute', 0)) {
            $modelAttribute = VSModel::load('Attribute');
            $modelAttribute->loadByObjects([$category->getId() => $category]);

            // if category has attribute pagesize then reset limit show list articles
            if ($category->attribute('pagesize') instanceof VSAttribute) {
                if (!empty($category->attribute('pagesize')->value())) {
                    $limit = intval($category->attribute('pagesize')->value());
                }
            }
        }

        $filters = [];
        $cateIds = [$categoryId];

        // Load descendants categories
        if (VSSetting::s($moduleName . '_public_category_load_descendants', 0)) {
            $descendants = $this->modelCategory->getDescendants($categoryId);
            if (!empty($descendants)) {
                $cateIds = VSArray::merge($cateIds, VSArray::keys($descendants));
            }
        }

        if (VSSetting::s($moduleName . '_public_category_load_children', 0)) {
            $childrens = $this->modelCategory->getChildren($categoryId);
            if (!empty($childrens)) {
                $cateIds = VSArray::merge($cateIds, VSArray::keys($childrens));
            }

            $category->setChildren($childrens);
        }

        if (VSSetting::s($moduleName . '_status_highlight', 0) && VSSetting::s($moduleName . '_public_category_show_highlight', 0)) {
            $filters['limit']  = VSSetting::s($moduleName . '_public_category_highlight_limit', 1);
            $filters['status'] = VSArticleStatus::HIGHLIGHT;

            $highlightArticles = $this->model->getByCategories($cateIds, $filters);

            VSFileHandler::requestFeatured('Article', VSArray::keys($highlightArticles));

            $vars['highlightArticles'] = $highlightArticles;
            $filters['ignore_ids']     = VSArray::keys($highlightArticles);

            unset($filters['status']);
        }

        $filters['paging'] = true;
        $filters['limit']  = $limit;
        $filters['sort']   = [
            'published_at' => 'DESC',
            'order'        => 'DESC',
        ];

        if (VSSetting::s($moduleName . '_public_category_order_by', 'published_at') == 'order') {
            unset($filters['sort']);
        }

        $articles         = $this->model->getByCategories($cateIds, $filters);
        $vars['articles'] = $articles;

        VSFileHandler::requestFeatured('Article', VSArray::keys($articles));

        // Load attribute for articles of this category
        if (isset($this->modelAttribute) && VSSetting::s($moduleName . '_public_category_load_attributes', 0)) {
            $this->modelAttribute = VSModel::load('Attribute');
            $this->modelAttribute->loadByObjects($articles);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_category_load_first_article_data', 0) && !empty($articles)) {
            $article = VSArray::first($articles);
            VSFileHandler::request('Article', $article->getId());
        }

        if (VSSetting::s($moduleName . '_public_view_category_load_tags', 0)) {
            $this->modelTag->loadByObjects($articles);
        }

        // Set category nav
        if (VSSetting::s($moduleName . '_public_category_show_category_breadcrumb', 1)) {
            $categoryPath = $this->modelCategory->getPath($category->getId());
            foreach ($categoryPath as $c) {
                $this->view->addNav($c->getTitle(), $c->getItemSlug());
            }
        }

        // set page title
        $this->view->setTitle($category->getTitle());
        $this->view->setTitleTag($category->getTitleTag());
        // Generate meta description
        $metaDescription = $category->getDescription();
        // If user not input meta description, get article introduction
        if (empty($metaDescription)) {
            $metaDescription = $category->getIntro();
        }

        $this->view->setMetaDescription($metaDescription);
        $this->view->setMetaKeyword($category->getKeyword());
        // Set canonical URL
        $this->view->setCanonical(BASE_URL . $category->getItemSlug());
        $this->view->make($vars);
    }

    /**
     * View article detail.
     */
    public function detail()
    {
        // Make sure no paging parameter on this page
        $articleId  = intval($this->request->vs(2));
        $moduleName = $this->request->vs(0);

        try {
            // Getting item to view detail
            $article = $this->model->getItem($articleId);

            if (!empty($this->request->get('page'))) {
                VSRedirect::r301($article->getItemSlug());
            }

            if (VSSetting::s($moduleName . '_public_view_detail_load_tags', 0)) {
                $this->modelTag->loadByObjects([$article->getId() => $article]);
            }

            // This script moved to here from VSArticlePublicModel::getItem()
            // to prevent auto generated setting key of VSRequest::vs(0)
            if (VSSetting::s($moduleName . '_has_related_article', 0)) {
                $relatedArticles = $this->model->getRelatedArticles('Article', array(
                    'object_id' => $article->getId(),
                ));

                if (VSSetting::s($moduleName . '_public_view_detail_load_tags', 0)) {
                    $this->modelTag->loadByObjects($relatedArticles);
                }

                $article->addArticles($relatedArticles);
            }

            if (!empty($article->getAuthorId()) && VSSetting::s($moduleName . '_public_detail_load_author', 0)) {
                // Prevent error here
                try {
                    $modelAdmin = VSModel::load('Admin');
                    $author     = $modelAdmin->getItem($article->getAuthorId());
                    $article->setAuthor($author);
                    if (null !== $author->profile()) {
                        VSFileHandler::requestFeatured('Profile', [$author->profile()->getId()]);
                    }

                } catch (VSException $e) {}
            }

            if (VSSetting::s($moduleName . '_has_related_product', 0)
                && VSModule::checkInstall('Product')) {
                $modelProduct = VSModel::load('Product');
                $products     = $modelProduct->loadRelatedProducts([$article->getId() => $article]);
                VSFileHandler::requestFeatured('Product', VSArray::keys($products));
            }

            if (isset($this->modelAttribute) && VSSetting::s($moduleName . '_public_detail_load_attributes', 0)) {
                $this->modelAttribute = VSModel::load('Attribute');
                $this->modelAttribute->loadByObjects([$article->getId() => $article]);
            }

            $limit    = VSSetting::s($moduleName . '_public_detail_other_limit', 5);
            $ignoreId = false;
            if (VSSetting::s($moduleName . '_public_detail_other_ignore_current', 1)) {
                $ignoreId = $article->getId();
            }

            // Getting same category article
            $sameCategoryArticles = [];
            if (VSSetting::s($moduleName . '_public_detail_show_same_category', 0)) {
                $sameCategoryArticles = $this->model->getSameCategory($article, [
                    'load_category' => false,
                    'limit'         => $limit,
                    'ignore_id'     => $ignoreId,
                ]);

                if (VSSetting::s($moduleName . '_public_view_detail_load_tags', 0)) {
                    $this->modelTag->loadByObjects($sameCategoryArticles);
                }
            }

            // Get recent articles
            $recentArticles = [];
            if (VSSetting::s($moduleName . '_public_detail_show_recent_article', 0)) {
                $recentArticles = $this->model->virtualFilters([$this->request->vs(0)])
                    ->getRecent(VSSetting::s($moduleName . '_public_detail_recent_limit', 5));

                if (VSSetting::s($moduleName . '_public_view_detail_load_tags', 0)) {
                    $this->modelTag->loadByObjects($recentArticles);
                }
            }

            // Get newer articles
            $newerArticles = [];
            if (VSSetting::s($moduleName . '_public_detail_show_newer_article', 0)) {
                $filters = array(
                    'limit'        => $limit,
                    'category_ids' => $article->parentIds(),
                    'modules'      => [$this->request->vs(0)],
                    'sort'         => ['id' => 'ASC'],
                    'other'        => array(
                        'id' => '>' . $article->getId(),
                    ),
                );

                $newerArticles = $this->model->getAll($filters);

                if (VSSetting::s($moduleName . '_public_view_detail_load_tags', 0)) {
                    $this->modelTag->loadByObjects($olderArticles);
                }
            }

            // Get older articles
            $olderArticles = [];
            if (VSSetting::s($moduleName . '_public_detail_show_older_article', 0)) {
                $filters = array(
                    'limit'        => $limit,
                    'category_ids' => $article->parentIds(),
                    'modules'      => [$this->request->vs(0)],
                    'other'        => array(
                        'id' => '<' . $article->getId(),
                    ),
                );

                $olderArticles     = $this->model->getAll($filters);
                $noOfOlderArticles = count($olderArticles);
                if ($noOfOlderArticles < $limit) {
                    $olderArticles += $this->model->virtualFilters([$this->request->vs(0)])->getRecent(
                        $limit - $noOfOlderArticles,
                        false, [$article->getId()]
                    );
                }

                if (VSSetting::s($moduleName . '_public_view_detail_load_tags', 0)) {
                    $this->modelTag->loadByObjects($olderArticles);
                }
            }

            if (VSSetting::s(VSRequest::vs(0) . '_has_reviews', 0)) {
                $modelReview = VSModel::load('Review');
                $modelReview->loadByObject($article);
            }

            $vars = array(
                'article'              => $article,
                'sameCategoryArticles' => $sameCategoryArticles,
                'recentArticles'       => $recentArticles,
                'newerArticles'        => $newerArticles,
                'olderArticles'        => $olderArticles,
            );

            VSFileHandler::requestFeatured('Article', VSArray::keys($this->model->getItems()))->request('Article', $article->getId());

            // Setting title & title tag
            $this->view->setTitle($article->getTitle());

            $titleTag = $article->getTitleTag() ? $article->getTitleTag() : $article->getTitle();
            $this->view->setTitleTag($titleTag);
            // Generate meta description
            $metaDescription = $article->getDescription();
            // If user not input meta description, get article introduction
            if (empty($metaDescription)) {
                $metaDescription = $article->getIntro();
            }

            // If user also not input introduction, cut it from the beginning of content
            if (empty($metaDescription)) {
                $metaDescription = VSString::safeTruncate(
                    VSString::stripTags($article->getContent()), 320, ''
                );
            }

            $this->view->setMetaDescription($metaDescription);
            $this->view->setMetaKeyword($article->getKeyword());
            // Set canonical URL
            $canonical = BASE_URL . $article->getItemSlug();
            $this->view->setCanonical($canonical, false);

            // Load module categories
            if (VSSetting::s($moduleName . '_public_detail_load_categories', 0)) {
                $vars['categories'] = $this->modelCategory->getByModule($moduleName);
                // remove root category of this module
                VSArray::shift($vars['categories']);
            }

            // Set category nav
            if (VSSetting::s($moduleName . '_public_detail_show_category_breadcrumb', 1)) {
                $parentCategory = $article->lastParent();
                if (!empty($parentCategory)) {
                    $categories = $this->modelCategory->getPath($parentCategory->getId());
                    foreach ($categories as $category) {
                        if ($category->isRoot()) {
                            continue;
                        }

                        $this->view->addNav($category->getTitle(), $category->getItemSlug());
                    }
                }
            }

            if (VSSetting::s($moduleName . '_public_detail_show_item_breadcrumb', 1)) {
                $this->view->addNav($article->getTitle(), $article->getItemSlug());
            }

            // Tracking article views
            if (VSSetting::s($moduleName . '_public_view_tracking', 0)) {
                $modelTracking = VSModel::load($this->model, 'Tracking');
                $modelTracking->increase($article);
            }

            // Facebook open graph markup
            if (VSSetting::s('facebook_enable_open_graph', 0)) {
                $og = VSFacebookOpenGraph::getInstance()->setType('article')
                    ->setURL($canonical)->setTitle($titleTag)
                    ->setDescription($article->getDescription());
                $featuredImage = VSFileHandler::getFeaturedImageByObject('Article', $article->getId());
                if (false !== $featuredImage) {
                    $og->setImage($featuredImage->getThumbURL(1200, 630, 2));
                }

            }

            $this->view->make($vars);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->error404();
        }
    }

    /**
     * Post search processing.
     */
    public function postSearch()
    {
        $data = $this->request->post();

        $date = '';
        if (isset($data['year'])) {
            $date = $data['year'];
            unset($data['year']);
        }
        if (isset($data['month'])) {
            $date .= '-' . $data['month'];
            unset($data['month']);
        }
        if (isset($data['day'])) {
            $date .= '-' . $data['day'];
            unset($data['day']);
        }

        if (!empty($date)) {
            $data['date'] = trim($date, '-');
        }

        VSRedirect::to($this->request->vs(0) . '/search?' . VSURL::serialize($data));
    }

    public function search()
    {
        $filters = VSArray::removeKeys($this->request->get(), ['vs', 'page']);

        if (isset($filters['type'])) {
            $filters['modules'] = [$filters['type']];
            unset($filters['type']);
        } else {
            if (!empty(VSSetting::s('article_search_modules', ''))) {
                $filters['modules'] = VSString::explode(VSSetting::s('article_search_modules'), ',');
            }
        }

        try {
            $filters['limit']  = VSSetting::s(VSRequest::vs(0) . '_public_search_page_size', 10);
            $filters['paging'] = VSSetting::s(VSRequest::vs(0) . '_public_search_paging', 1);

            if (!empty($filters['keyword'])) {
                $filters['search'] = $filters['keyword'];
            } else {
                throw new VSException('Vui lòng nhập từ khóa tìm kiếm', 'article_search_empty_keyword');
            }

            $articles = $this->model->getAll($filters);

            $articleQuantity = count($articles);
            if ($articleQuantity > 0) {
                VSAlert::setSuccess(sprintf($this->lang->t('article_search_success', 'Tìm được <strong>%d</strong> bài viết với từ khoá <strong>%s</strong>.'), $articleQuantity, $filters['keyword']));
            } else {
                VSAlert::setSuccess(sprintf($this->lang->t('article_find_not_found', 'Không có bài viết nào phù hợp với từ khoá <strong>%s</strong>.'), $filters['keyword']));
            }
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSFileHandler::requestFeatured('Article', VSArray::keys($articles));

        // Load attribute for articles
        if (isset($this->modelAttribute) && VSSetting::s($moduleName . '_public_search_load_attributes', 0)) {
            $this->modelAttribute = VSModel::load('Attribute');
            $this->modelAttribute->loadByObjects($articles);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_public_view_search_load_tags', 0)) {
            $this->modelTag->loadByObjects($articles);
        }

        $this->view->render('Article/search', array(
            'articles' => $articles,
            'filters'  => $filters,
        ));
    }
>>>>>>> fdb60e6bfd766da092b9dc1788b2bb1040f1cb57
}
