<?php
class VSForumPublicController extends VSControllerPublic
{

    public function __construct()
    {
        parent::__construct();

        $this->model         = VSModel::getInstance()->load($this);
        $this->modelCategory = VSModel::getInstance()->load('Category');
        $this->modelFile     = VSFile::getInstance();

        $this->modelCategory->setDataSetting(VSSetting::s('product_category_data', 1));
    }
   
    public function index()
    {
        $this->view->make(array(
            'contactContent' => VSString::htmlDecode(VSLanguagePublic::getInstance()->t('contact_content')),
        ));
    }

    public function category()
    {
        $id = intval($this->request->vs(2));
        // Get category
        try {
            $category = $this->modelCategory->getItem($id);
        } catch (VSException $e) {
            $this->error404();
        }

        // Get category path to build breadcrumb
        $categoryPath = $this->modelCategory->getPath($id);
        if(!empty($categoryPath)) VSArray::shift($categoryPath);
        if(!empty($categoryPath)) VSArray::pop($categoryPath);
        // Build breadcrumb
        foreach ($categoryPath as $pathItem) {
            $this->view->addNav($pathItem->getTitle(), $pathItem->getPath());
        }


        // Set meta information
        // Title tag
        $titleTag = $category->getTitleTag();
        if(empty($titleTag)) $titleTag = $category->getTitle();
        $this->view->setTitleTag($titleTag);

        // Meta description
        $description = $category->getDescription();
        if(empty($description)) {
            $defaultText = $this->lang->t('product_default_category_meta_description',"Sản phẩm %s cao cấp chất lượng");
            $categoryText = $titleTag;
            $parentTitles = array();
            foreach($categoryPath as $pathItem) {
                $parentTitles[] = $pathItem->getTitle();
            }
            $categoryText = $titleTag;
            if(!empty($parentTitles)) $categoryText .= " (".VSString::implode(" - ", $parentTitles).")";

            $description = sprintf($defaultText,$categoryText);
        }
        if(intval($this->request->get('page')) > 1) {
            $description .= ". ".$this->lang->t('global_page',"Trang")." ".$this->request->get('page');
        }
        $this->view->setMetaDescription($description);

        $this->view->setMetaKeyword($category->getKeyword());
        // Get products
        
        $products    = $this->model->getByCategoryIds(array($id), VSSetting::s($this->request->vs(0) . '_category_limit', 24));
        $productImgs = VSFile::getInstance()->getRepresentative('Product', VSArray::keys($products));
        // Get attribute
        if (VSModule::checkInstall('Attribute')) {
            $modelAttribute = VSModel::getInstance()->load("Attribute");
            $modelAttribute->loadForObjects($products);
        }

        $this->view->make(array(
            'products'        => $products,
            'productCategory' => $category,
            'productImgs'     => $productImgs,
        ));
    }
}