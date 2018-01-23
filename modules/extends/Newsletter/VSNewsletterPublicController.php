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

    public function index()
    {
        $categories = $this->modelCategory->getByModule('Newsletter');
        VSArray::shift($categories);

        $newsletter = $this->model->getRecentByStatus(1, $this->lang->getLanguage()->getCode());

        if (!empty($newsletter)) {
            VSFileHandler::request('Newsletter', $newsletter->getId());
            $this->modelContent->getAll($newsletter->getId(), false);
        }

        $this->view->make(array(
            'categories' => $categories,
            'newsletter' => $newsletter,
            'contents'   => $this->modelContent->getAll($newsletter->getId(), false),
        ));
    }

    public function content()
    {
        $categories = $this->modelCategory->getByModule('Newsletter');
        VSArray::shift($categories);

        $newsletter = $this->model->getRecentByStatus(0, $this->lang->getLanguage()->getCode());

        if (!empty($newsletter)) {
            VSFileHandler::request('Newsletter', $newsletter->getId());
        }

        $this->view->pureRender('Newsletter/content', array(
            'categories' => $categories,
            'newsletter' => $newsletter,
            'contents'   => $this->modelContent->getAll($newsletter->getId(), false),
        ));

        exit;
    }
}
