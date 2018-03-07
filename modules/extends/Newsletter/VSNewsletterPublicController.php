<?php
/**
 * Class VSNewsletterPublicController
 * @category Module
 * @package Email
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSNewsletterPublicController extends VSControllerPublic
{

    public function __construct()
    {
        parent::__construct();

        $this->model         = VSModel::load($this);
        $this->modelContent  = VSModel::load($this->model, 'Content');
        $this->modelCategory = VSModel::load('Category');

        $moduleName = VSRequest::vs(0);
        if (empty($moduleName)) {
            $moduleName = VSString::toLower(VSSetting::s('global_public_default_module', 'email'));
        }

        $this->view->addNav($this->lang->t($moduleName . '_nav', ucfirst($moduleName)), $moduleName);
    }

    public function unsubscribe()
    {
        $this->view->make();
    }

    public function index()
    {
        $categories = $this->modelCategory->getByModule('Newsletter');
        VSArray::shift($categories);

        $newsletter = $this->model->getRecentByStatus(1, $this->lang->getLanguage()->getCode());

        if (!empty($newsletter)) {
            VSFileHandler::request('Newsletter', $newsletter->getId());
            $this->modelContent->loadByCategories($categories, $newsletter->getId(), array('status' => 1));

            $this->model->loadObjects('Article', array($newsletter->getId() => $newsletter));
            if (!empty($newsletter->getObjects('Article'))) {
                VSFileHandler::requestFeatured('Article', VSArray::keys($newsletter->getObjects('Article')));
            }
        }

        $this->view->make(array(
            'categories' => $categories,
            'newsletter' => $newsletter,
            'remains'    => $this->model->getRemains(VSSetting::s('newsletter_public_index_remains_limit', 10)),
        ));
    }

    public function detail()
    {
        $newsletterId = intval($this->request->vs(2));

        try {
            $newsletter = $this->model->getItem($newsletterId);
            $categories = $this->modelCategory->getByModule('Newsletter');
            VSArray::shift($categories);

            VSFileHandler::request('Newsletter', $newsletter->getId());
            $this->modelContent->loadByCategories($categories, $newsletter->getId(), array('status' => 1));

            $this->model->loadObjects('Article', array($newsletter->getId() => $newsletter));
            if (!empty($newsletter->getObjects('Article'))) {
                VSFileHandler::requestFeatured('Article', VSArray::keys($newsletter->getObjects('Article')));
            }

            $this->view->addNav($newsletter->getTitle());
            $this->view->make(array(
                'categories' => $categories,
                'newsletter' => $newsletter,
                'remains'    => $this->model->getRemains(VSSetting::s('newsletter_public_index_remains_limit', 10)),
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->error404();
        }
    }

    public function content()
    {
        $categories = $this->modelCategory->getByModule('Newsletter');
        VSArray::shift($categories);

        // Load attribute for this category
        if (VSModule::checkInstall('Attribute') && VSSetting::s('newsletter_category_allow_select_attribute', 0)) {
            $modelAttribute = VSModel::load('Attribute');
            $modelAttribute->loadByObjects($categories);
        }

        $newsletter = $this->model->getRecent($this->lang->getLanguage()->getCode());

        if (!empty($newsletter)) {
            VSFileHandler::request('Newsletter', $newsletter->getId());
            $this->modelContent->loadByCategories($categories, $newsletter->getId(), array('status' => 1));

            $this->model->loadObjects('Article', array($newsletter->getId() => $newsletter));
            if (!empty($newsletter->getObjects('Article'))) {
                VSFileHandler::requestFeatured('Article', VSArray::keys($newsletter->getObjects('Article')));
            }
        }

        $this->view->pureRender('Newsletter/content', array(
            'categories' => $categories,
            'newsletter' => $newsletter,
        ));
    }
}
