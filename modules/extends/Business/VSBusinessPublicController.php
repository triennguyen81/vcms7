<?php
/**
 * Class VSBusinessPublicController
 * @category Module
 * @package Business
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.5, Business 1.0.1
 */

class VSBusinessPublicController extends VSControllerPublic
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
        $this->model = VSModel::load($this);

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Doanh nghiệp/chi nhánh/văn phòng'), $link);
    }

    public function detail()
    {
        $businessId = intval($this->request->vs(2));
        $moduleName = $this->request->vs(0);

        try {
            // Getting item to view detail
            $business = $this->model->getItem($businessId);
            if (VSModule::checkInstall('Attribute') && VSSetting::s($moduleName . '_allow_select_attribute', 0)) {
                $modelAttribute = VSModel::load('Attribute');
                $modelAttribute->loadByObjects([$business->getId() => $business]);
            }
            $serviceModel = VSModel::load($this->model,'Service',true);
            $servicesList = $serviceModel->getAll(['supplier_id' => $business->getId(),'status'=>1]);
            $services=[];
            $products=[];
            foreach ($servicesList as $value) {
                if ($value->getGroup()->getType() == 1) {
                    $services[]=$value;
                }
                else{
                    $products[]=$value;
                }
            }
            $vars = array(
                'business' => $business,
                'services' => $services,
                'products' => $products,
            );

            VSFileHandler::requestFeatured('Business', VSArray::keys($this->model->getItems()))
                ->request('Business', $business->getId());

            // Setting title & title tag
            $this->view->setTitle($business->getTitle());

            $titleTag = $business->getTitleTag() ? $business->getTitleTag() : $business->getTitle();
            $this->view->setTitleTag($titleTag);
            $this->view->setMetaDescription($business->getDescription());
            $this->view->setMetaKeyword($business->getKeyword());
            // Set canonical URL
            $canonical = VSURL::base() . $business->getItemSlug();
            $this->view->setCanonical($canonical, false);

            if (VSSetting::s($moduleName . '_public_detail_show_item_breadcrumb', 1)) {
                $this->view->addNav($business->getTitle(), $business->getItemSlug());
            }

            $this->view->make($vars);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->error404();
        }
    }

    public function search()
    {
        $params = VSArray::removeKeys($this->request->get(), ['vs', 'page']);
        
        try {
            // Filter parameter with empty value
            $params = VSArray::removeNull($params);
            
            if (empty($params)) {
                throw new VSException('Không có giá trị tìm kiếm nào được yêu cầu', 'product_search_empty_parameter');
            }
            $params['paging'] = true;
            if (!empty($params['category'])) {
                if (!isset($params['categories'])) {
                    $params['categories'] = [];
                }

                $params['categories'] += [$params['category']];
            }
            $businesses = $this->model->getAll($params);
            $totalRows  = $this->model->getTotalRows();
            $businessesQuantity = count($businesses);
            if ($businessesQuantity > 0) {
                VSAlert::setSuccess(sprintf($this->lang->t('business_search_success', 'Tìm được <strong>%d</strong> doanh nghiệp.'), $totalRows));
            } else {
                VSAlert::setInfo($this->lang->t('business_find_not_found', 'Không có doanh nghiệp nào phù hợp với điều kiện tìm kiếm.'));
            }

            VSFileHandler::requestFeatured('Business', VSArray::keys($businesses));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        $categories = [];
        if (VSSetting::s('business_public_search_load_categories', 0)) {
            $modelCategory = VSModel::load('Category');
            $categories    = $modelCategory->getByModule('Business');
            VSArray::shift($categories);
        }
        $modelAddress = VSModel::load($this->model, 'Address', true);
        $address = $modelAddress->getAll(['lang'=>$this->lang->getLanguage()->getCode(),'status'=>1]);
        $this->view->setTitleTag($this->lang->t('business_search_page_title_tag', 'Tìm doanh nghiệp'));
        $this->view->addNav($this->lang->t('business_search_page_title_tag', 'Tìm doanh nghiệp'));
        $this->view->addNav($title);
        $this->view->render('Business/search', array(
            'categories' => $categories,
            'businesses' => $businesses,
            'totalRows'  => $totalRows,
            'address' => $address,
        ));
    }

    /**
     * Perform post search action.
     * This one will just build search url then redirect to get method.
     */
    public function postSearch()
    {
        $params = VSArray::removeNull($this->request->post());
        VSRedirect::to('business/search?' . VSURL::serialize($params));
    }

    public function postSearchByLocation()
    {
        $areas  = $this->request->post('areas');
        $isAjax = empty($this->request->post('ajax')) ? false : true;

        $businesses = $this->model->getAll(array(
            'areas' => $areas,
        ));

        if ($isAjax) {
            VSJson::process(function () use ($businesses) {
                $result['html'] = $this->view->render('Business/search', array(
                    'businesses' => $businesses,
                ), false);

                return $result;
            });
        }
    }

    public function index()
    {
        $moduleName = $this->request->vs(0);
        $businesses = $this->model->getAll([
            'sort'   => [
                VSSetting::s('business_public_index_order_by', 'order') => VSSetting::s('business_public_index_order_type', ''),
            ],
            'paging' => true,
            'limit'  => VSSetting::s('business_public_index_limit', 12),
        ]);

        VSFileHandler::requestFeatured('Business', VSArray::keys($businesses));

        $categories = [];
        if (VSSetting::s('business_public_index_load_categories', 0)) {
            $modelCategory = VSModel::load('Category');
            $categories    = $modelCategory->getByModule('Business');
            VSArray::shift($categories);
        }

        $provinces = [];
        if (VSSetting::s('business_public_index_load_provinces', 0)) {
            $modelLocation = VSModel::load('Location');
            // Get location
            $locationController = $modelLocation->getAPIController();
            $provinces          = $locationController->getProvinces();
        }
        $address = [];
        $modelAddress = VSModel::load($this->model, 'Address', true);
        $address = $modelAddress->getAll(['lang'=>$this->lang->getLanguage()->getCode(),'status'=>1]);
        $this->view->setTitle($this->lang->t($moduleName . '_public_title', 'Doanh nghiệp'));
        $this->view->setTitleTag($this->lang->t($moduleName . '_public_title_tag', 'Doanh nghiệp'));
        $this->view->setMetaDescription($this->lang->t($moduleName . '_public_meta_description', 'Thông tin doanh nghiệp'));
        $this->view->setMetaKeyword($this->lang->t($moduleName . '_public_meta_keyword', 'doanh nghiệp, doanh nghiep, thông tin doanh nghiệp, thong tin doanh nghiep'));
        $this->view->make(array(
            'categories' => $categories,
            'businesses' => $businesses,
            'provinces'  => $provinces,
            'address' => $address,
        ));
    }
    public function service()
    {
        
        $modelGroup = VSModel::load($this->model,'ServiceGroup', true);
        $groupSer = $this->__getGroup(1,0,44);
        $groupPro = $this->__getGroup(2,0,44);
        $modelService = VSModel::load($this->model,'Service', true);
        //$services = $modelService->getByGroupType(1);
        //$products = $modelService->getByGroupType(2);
        $this->view->setTitleTag($this->lang->t('business_service_page_title_tag', 'DV & SP CNTT'));
        $this->view->addNav($this->lang->t('business_service_page_title_tag', 'DV & SP CNTT'));
        $groups = VSArray::merge($groupSer,$groupPro);
        $last = null;
        foreach ($groups as $key => $value) {
            
            $modelService->getBygroup($groups[$key]);
            if ($value->getCode()==0) {
                $last =$groups[$key];
                unset($groups[$key]);
                continue;
            }
        }
        if ($last !=null) {
            $groups[]=$last;
        }
        
        $this->view->render('Business/service',array(
                            'groupPro' => $groupPro,
                            'groupSer' => $groupSer,
                            'groups' => $groups));
    }
    public function postSearchService()
    {
        $data = VSArray::removeNull($this->request->post());
        VSRedirect::to('business/searchservice?' . VSURL::serialize($data));
    }
    public function searchService()
    {
        $params = VSArray::removeKeys($this->request->get(), ['vs', 'page']);
        $filters['search'] = $params['name'];
        $modelService = VSModel::load($this->model,'Service', true);
        $filters['lang'] = $this->lang->getLanguage()->getCode();
        $filters['paging'] = false;
        $filters['status'] = 1;
        $services = $modelService->getAll($filters);
        foreach ($services as $key => $value) {
            $business = $this->model->getItem($value->getSupplierId());
            $services[$key]->setBusiness($business);
        }
        
        $modelGroup = VSModel::load($this->model,'ServiceGroup', true);
        $groupSer = $groupPro = $this->__getGroup(1,0,44);
        $groupPro = $groupPro = $this->__getGroup(2,0,44);
        $groups = VSArray::merge($groupPro,$groupSer);
        foreach ($groups as $key => $value) {
            $modelService->inGroup($groups[$key],$services);
        }
        foreach ($groups as $key => $value) {
            if (count($value->services())<1) {
                unset($groups[$key]);
            }
        }
        if ($groups==null) {
            VSAlert::setInfo($this->lang->t('business_service_find_not_found', 'Không có DV & SP nào phù hợp với điều kiện tìm kiếm.'));
        }
        $this->view->setTitleTag($this->lang->t('business_service_page_title_tag', 'DV & SP CNTT'));
        $this->view->addNav($this->lang->t('business_service_page_title_tag', 'DV & SP CNTT'));
        $this->view->render('Business/service',array(
                            'groups' => $groups,
                            'groupPro' => $groupPro,
                            'groupSer' => $groupSer,
        ));
    }
    public function postFilterService()
    {
        $data = VSArray::removeNull($this->request->post());
        $params = VSString::implode(',',$data['services']);
        
        VSRedirect::to('business/filterservice?services=' . $params );
    }
    public function filterService()
    {
        $params = VSArray::removeKeys($this->request->get(), ['vs', 'page']);
        $groupIds = VSString::explode($params['services'],',');
        $modelGroup = VSModel::load($this->model,'ServiceGroup', true);
        $modelService = VSModel::load($this->model,'Service', true);
        $groups = $modelGroup->getByIds($groupIds);
        $last = null;
        foreach ($groups as $key => $value) {
            
            $modelService->getBygroup($groups[$key]);
            if ($value->getCode() == 0 && count($value->services()) > 0) {
                $last =$groups[$key];
                unset($groups[$key]);
                continue;
            }
            if (count($value->services())<1) {
                unset($groups[$key]);
            }
        }
        if ($last != null) {
            $groups[]=$last;
        }
        
        /*foreach ($services as $key => $value) {
            $business = $this->model->getItem($value->getSupplierId());
            $services[$key]->setBusiness($business);
        }*/
        if ($groups == null) {
            VSAlert::setInfo($this->lang->t('business_service_find_not_found', 'Không có DV & SP nào phù hợp với điều kiện tìm kiếm.'));
        }
        $groupSer = $this->__getGroup(1,0,44);
        $groupPro = $this->__getGroup(2,0,44);
        $serArr = VSString::explode($params['services'],',');
        $this->view->setTitleTag($this->lang->t('business_service_page_title_tag', 'DV & SP CNTT'));
        $this->view->addNav($this->lang->t('business_service_page_title_tag', 'DV & SP CNTT'));
        $this->view->render('Business/service',array(
                            'groupPro' => $groupPro,
                            'groupSer' => $groupSer,
                            'serArray' => $serArr,
                            'groups'  => $groups,
                            
        ));
        
    }
    private function __getGroup($type = 0, $codeVi=0, $codeEn=0, $codeJp=0)
    {
        $lang = $this->lang->getLanguage()->getCode();
        $modelGroup = VSModel::load($this->model,'ServiceGroup', true);
        $groups = $modelGroup->getAll(['type'=>$type,'lang'=>$lang]);
        $last= null;
        foreach ($groups as $key => $value) {
            if ($value->getCode() == $codeVi || $value->getCode()==$codeEn || $value->getCode()==$codeJp) {
                $last = $value;
                unset($groups[$key]);
            }
        }
        if ($last !=null) {
            $groups[] = $last;
        }
        return $groups;
    }
}
