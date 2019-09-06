<?php
/**
 * Class VSSeoserviceBackendController
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since Seoservice 1.0
 */

require_once __DIR__ . DS . 'autoload' . PHP_EXT;

class VSSeoserviceBackendController extends VSControllerBackend
{
    private $__instance = null;
    public $admin       = null;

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

        $this->model             = VSModel::load($this);
        $this->modelKeywordPrice = VSModel::load($this->model, 'KeywordPrice');
        $this->modelAdmin        = VSModel::load('Admin');
        $this->admin             = VSAdmin::getAuthenticated();
    }

    public function rankingCheck()
    {
        $google   = 'com.vn';
        $language = 'vi';
        $domain   = 'cattuongcorp.com';
        $keyword  = 'tấm cách nhiệt mái tôn';

        require_once __DIR__ . DS . 'Library' . DS . 'VSRankChecker.php';
        $position = VSRankChecker::doChecking($keyword, $domain, $google, $language);
        ddd($position);
    }

    public function postRankingCheck()
    {
        VSJson::process(function () {
            $priceId = $this->request->post('id');
            $price   = $this->modelKeywordPrice->getItem($priceId);

            if (!empty($price->getPosition())) {
                return $price->toArray();
            }

            require_once __DIR__ . DS . 'Library' . DS . 'VSRankChecker.php';

            $data             = $price->toArray();
            $google           = $this->request->post('google');
            $language         = $this->request->post('language');
            $data['position'] = VSRankChecker::doChecking(
                $price->keyword()->getKeyword(), $price->website()->getDomain(), $google, $language
            );

            $data['price']          = VSSeoQuotation::calculatePrice($data);
            $data['position_price'] = VSSeoQuotation::calculatePositionPrice($data['price'], $data['position']);

            $this->modelKeywordPrice->edit($price->getId(), $data);

            return $data;
        });
    }

    public function postMassTransfer()
    {
        $ownerId    = $this->request->post('owner_id');
        $receiverId = $this->request->post('receiver_id');

        try {
            // Check if current user has permission
            if (!$this->admin->hasPermission('seoservice/client/transfer')) {
                throw new VSException('Bạn không có quyền chuyển người sở hữu', 'seoservice_client_transfer_no_permission');
            }
            // Transer to same person
            if ($ownerId == $receiverId) {
                throw new VSException('Người chuyển và người nhận trùng nhau', 'seoservice_client_transfer_same_person');
            }

            $owner    = $this->modelAdmin->getItem($ownerId);
            $receiver = $this->modelAdmin->getItem($receiverId);
            // Check if user is root or can manage all clients
            if (!$this->admin->isRoot() && $this->admin->hasPermission('seoservice/client/all')) {
                if ($ownerId !== $this->admin->getId()) {
                    $owner = $this->modelAdmin->getItem($ownerId);
                    throw new VSException(
                        'Bạn không có quyền chuyển sở hữu từ <b>%s</b> đến <b>%s</b>',
                        'seoservice_client_transfer_no_permission_to_other',
                        $owner->getFirstName(), $receiver->getFirstName()
                    );
                }
            }

            $this->model->start();
            $this->model->massTransfer($owner, $receiver);
            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('seoservice_client_mass_transfer_success', 'Toàn bộ Khách hàng của <b>%s (#%d)</b> đã được chuyển sang cho <b>%s (#%d)</b> thành công!'),
                $owner->getFirstName(), $owner->getId(), $receiver->getFirstName(), $receiver->getId()
            ));
        } catch (VSException $e) {
            $this->model->back();
            VSAlert::setError($e->message());
        }

        $redirectURL = 'seoservice';
        if (!empty(VSRequest::get('page'))) {
            $redirectURL .= '&page=' . VSRequest::get('page');
        }

        VSRedirect::to($redirectURL);
    }

    /**
     * Edit keyword.
     */
    private function __saveKeyword()
    {
        VSJson::process(function () {
            $keywordId = $this->request->post('keyword_id');
            $name      = $this->request->post('keyword');

            $modelKeyword = VSModel::load($this->model, 'Keyword');
            $keyword      = $modelKeyword->getItem($keywordId);

            $modelKeyword->updateField($keyword->getId(), 'keyword', $name);
        });
    }

    public function postKeyword()
    {
        $action = $this->request->vs(2);

        switch ($action) {
            case 'save':$this->__saveKeyword();
                break;
        }
    }

    public function __saveCategory()
    {
        $categoryId = $this->request->vs(3);

        $data = $this->validate->run($this->request->post(), array(
            'title'     => 'required',
            'se_domain' => 'required',
        ), false);

        $errors        = $this->validate->getErrors($this);
        $modelCategory = VSModel::load($this->model, 'Category');

        if (empty($errors)) {
            try {
                $category = false;
                if (!empty($categoryId)) {
                    $category = $modelCategory->getItem($categoryId);
                }

                // Just temporary hard code for status here
                $data['status'] = 1;
                $modelCategory->start();
                if (false !== $category) {
                    // Edit code here
                    $modelCategory->edit($category->getId(), $data);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('seoservice_edit_category_success', 'Chỉnh sửa lĩnh vực <b>%s</b> (%s) thành công'),
                        $category->getTitle(), $category->getIntro()
                    ));
                } else {
                    $category = $modelCategory->add($data);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('seoservice_add_category_success', 'Thêm lĩnh vực <b>%s</b> (%s) thành công'),
                        $category->getTitle(), $category->getIntro()
                    ));
                }

                $modelCategory->end();

                VSRedirect::to('seoservice/achieve');
            } catch (VSException $e) {
                $modelCategory->back();
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);

            $vars             = $this->__getAchieveData($categoryId);
            $vars['category'] = $modelCategory->parseInput($this->request->post());
            $this->view->render('Seoservice/Achieve/index', $vars);
        }
    }

    /**
     * All post action related to category.
     */
    public function postCategory()
    {
        $action = $this->request->vs(2);

        switch ($action) {
            case 'save':$this->__saveCategory();
                break;
        }
    }

    private function __editCategory()
    {
        $categoryId = $this->request->vs(3);

        try {
            $vars = $this->__getAchieveData($categoryId);

            $this->view->render('Seoservice/Achieve/index', $vars);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('seoservice/achieve');
        }
    }

    /**
     * Delete a category. Category want to delete must not have any item in it.
     */
    public function __deleteCategory()
    {
        $categoryId = $this->request->vs(3);

        try {
            $modelCategory = VSModel::load($this->model, 'Category');
            $modelCategory->start();
            $category = $modelCategory->remove($categoryId);
            $modelCategory->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('seoservice_category_delete_success', 'Lĩnh vực <b>%s</b> đã được xoá thành công'),
                $category->getTitle()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to($this->request->get('back'));
    }

    public function category()
    {
        $action = $this->request->vs(2);

        switch ($action) {
            case 'delete':$this->__deleteCategory();
                break;
            case 'edit':$this->__editCategory();
                break;
        }
    }

    /**
     * Edit keyword.
     */
    private function __saveAchievePosition()
    {
        VSJson::process(function () {
            $achieveId = $this->request->post('achieve_id');
            $position  = $this->request->post('position');

            $modelAchieve = VSModel::load($this->model, 'Achieve');
            $achieve      = $modelAchieve->getItem($achieveId);

            $modelAchieve->updateField($achieve->getId(), 'position', $position);
        });
    }

    /**
     * Delete an achieve from category.
     */
    private function __deleteAchieve()
    {
        VSJson::process(function () {
            $achieveId    = $this->request->post('achieve_id');
            $modelAchieve = VSModel::load($this->model, 'Achieve');
            $modelAchieve->remove($achieveId);
        });
    }

    public function postAchieve()
    {
        $action = $this->request->vs(2);

        switch ($action) {
            case 'delete':$this->__deleteAchieve();
                break;
            case 'savekeyword':$this->__saveAchieveKeyword();
                break;
            case 'saveposition':$this->__saveAchievePosition();
                break;
        }
    }

    private function __getAchieveData($categoryId = 0)
    {
        $modelCategory = VSModel::load($this->model, 'Category');
        $categories    = $modelCategory->getChildren();

        $category = null;
        if (!empty($categoryId)) {
            $category = $modelCategory->getItem($categoryId);
        }

        $achieves = [];
        if (null !== $category) {
            $modelAchieve = VSModel::load($this->model, 'Achieve');
            $achieves     = $modelAchieve->getByCategory($category);
        }

        return array(
            'categories' => $categories,
            'category'   => $category,
            'achieves'   => $achieves,
        );
    }

    public function achieve()
    {
        $vars = $this->__getAchieveData();

        $this->view->render('Seoservice/Achieve/index', $vars);
    }

    public function postSearch()
    {
        $filters = VSArray::removeEmpty($this->request->post());
        VSRedirect::to('seoservice&' . VSURL::serialize($filters));
    }

    public function index()
    {
        $params  = $this->request->get();
        $filters = VSArray::removeKeys($params, ['vs', 'page']);
        $clients = $this->model->getAll($filters);
        // Get list of creators
        $creatorIds = [];
        foreach ($clients as $client) {
            $creatorIds[$client->getCreatorId()] = $client->getCreatorId();
        }

        $creators = $this->modelAdmin->getByIds($creatorIds);

        // Get list of owners
        $ownerIds = [];
        foreach ($clients as $client) {
            $ownerIds[$client->getOwnerId()] = $client->getOwnerId();
        }

        $owners = $this->modelAdmin->getByIds($ownerIds);

        $this->view->make(array(
            'clients'  => $clients,
            'creators' => $creators,
            'owners'   => $owners,
        ));
    }

    /**
     * Sending a request to review the quotation
     */
    public function requestReviewQuotation()
    {

    }

    public function downloadQuotation()
    {
        $websiteId     = $this->request->vs(2);
        $quotationTime = $this->request->vs(3);

        // Get website
        $modelWebsite = VSModel::load($this->model, 'Website');
        $website      = $modelWebsite->getItem($websiteId);

        // Get price list
        $this->modelKeywordPrice = VSModel::load($this->model, 'KeywordPrice');
        $prices                  = $this->modelKeywordPrice->getQuotation($websiteId, $quotationTime);

        $excel = VSFileTypeExcel::create(array(
            'author' => $this->admin->getName(),
            'title'  => 'Viet Solution SEO quotation',
        ));

        $excel->setActiveSheetIndex(0)
            ->setCellValue('A1', $this->lang->t('seoservice_quotation_excel_column1', 'STT'))
            ->setCellValue('B1', $this->lang->t('seoservice_quotation_excel_column2', 'Từ khoá'))
            ->setCellValue('C1', $this->lang->t('seoservice_quotation_excel_column3', 'Lượng tìm kiếm'))
            ->setCellValue('D1', $this->lang->t('seoservice_quotation_excel_column4', 'CPC'))
            ->setCellValue('E1', $this->lang->t('seoservice_quotation_excel_column5', 'Độ khó'))
            ->setCellValue('F1', $this->lang->t('seoservice_quotation_excel_column6', 'Vị trí hiện tại'))
            ->setCellValue('G1', $this->lang->t('seoservice_quotation_excel_column7', 'Đẩy Top 10'))
            ->setCellValue('H1', $this->lang->t('seoservice_quotation_excel_column8', 'Duy trì Top 10'))
            ->setCellValue('I1', $this->lang->t('seoservice_quotation_excel_column9', 'Đẩy Top 5'))
            ->setCellValue('J1', $this->lang->t('seoservice_quotation_excel_column10', 'Duy trì Top 5'));

        $rowCount = 2;
        foreach ($prices as $price) {
            $excel->setActiveSheetIndex(0)
                ->setCellValue('A' . $rowCount, $rowCount - 1)
                ->setCellValue('B' . $rowCount, $price->keyword()->getKeyword())
                ->setCellValue('C' . $rowCount, $price->getVolume())
                ->setCellValue('D' . $rowCount, $price->getCpc())
                ->setCellValue('E' . $rowCount, $price->getDifficulty() * 2)
                ->setCellValue('F' . $rowCount, $price->getPosition())
                ->setCellValue('G' . $rowCount, $price->getPositionPrice())
                ->setCellValue('H' . $rowCount, $price->maintainPrice())
                ->setCellValue('I' . $rowCount, $price->priceAtPosition(5))
                ->setCellValue('J' . $rowCount, $price->maintainPrice(5));
            $rowCount++;
        }

        $excel->getActiveSheet()->setTitle($this->lang->t('seoservice_quotation_excel_title', 'Báo giá'))
            ->getStyle('C2:J' . ($rowCount - 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        $fileName = $website->getDomain() . ' - ' . $this->lang->t('seoservice_quotation_excel_filename', 'Báo giá SEO');
        VSFileTypeExcel::download($fileName, $excel);
    }

    public function viewQuotation()
    {
        $websiteId     = $this->request->vs(2);
        $quotationTime = $this->request->vs(3);

        $checkedPositions = $this->request->get('position');
        if (empty($checkedPositions)) {
            $checkedPositions[] = 5;
        }

        // Get website
        $modelWebsite = VSModel::load($this->model, 'Website');
        $website      = $modelWebsite->getItem($websiteId);
        try {
            // Get client
            $client         = $this->model->getItem($website->getClientId());
            $quotationTimes = $this->modelKeywordPrice->getTotalQuotationTimeByWebsiteId($websiteId);
            // Get price list
            $prices         = $this->modelKeywordPrice->getQuotation($websiteId, $quotationTime);
            $pagingElements = $this->modelKeywordPrice->getPaging();
            $this->view->render('Seoservice/quotation.view', array(
                'client'           => $client,
                'website'          => $website,
                'quotationTime'    => $quotationTime,
                'quotationTimes'   => $quotationTimes,
                'checkedPositions' => $checkedPositions,
                'prices'           => $prices,
                'paging'           => $pagingElements,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('seoservice');
        }
    }

    public function postQuotation()
    {
        $clientName = trim($this->request->post('client_name'));
        $clientId   = $this->request->post('client_id');
        $domain     = VSString::replace($this->request->post('website_domain'), array(
            'http:', 'https:', '/', 'www',
        ));

        try {
            if (empty($clientName) && empty($clientId)) {
                throw new VSException('Bạn chưa chọn hay nhập vào tên Khách hàng', 'seoservice_client_empty');
            }

            if (empty($domain)) {
                throw new VSException('Bạn chưa nhập vào tên miền', 'seoservice_domain_empty');
            }

            $client       = null;
            $modelWebsite = VSModel::load($this->model, 'Website');
            $website      = $modelWebsite->has($domain);
            if (false !== $website) {
                $websiteId = $website->getId();
                $client    = $this->model->getItem($website->getClientId());
            }

            if (null === $client) {
                if (!empty($clientId)) {
                    $client = $this->model->getItem($clientId);
                } else {
                    $client = $this->model->addByName($clientName);
                }

            }

            $websiteData = array(
                'client_id'  => $client->getId(),
                'creator_id' => $this->admin->getId(),
                'domain'     => $domain,
            );

            if (false === $website) {
                $websiteId = $modelWebsite->add($websiteData);
                $website   = $modelWebsite->getItem($websiteId);
            }

            $file = $this->request->files('keyword_file');

            $excel = VSFileTypeExcel::read($file['tmp_name']);
            // Remove temporary file
            VSFile::unlink($file['tmp_name']);
            $excel->setActiveSheetIndex(0);

            $currentRow              = 0;
            $processedRow            = 0;
            $quotations              = [];
            $modelKeyword            = VSModel::load($this->model, 'Keyword');
            $this->modelKeywordPrice = VSModel::load($this->model, 'KeywordPrice');
            // Get quotation time of current website
            $quotationTime    = $this->modelKeywordPrice->getLastQuotationTimeByWebsiteId($websiteId) + 1;
            $needRankingCheck = false;
            foreach ($excel->getWorksheetIterator() as $worksheet) {
                foreach ($worksheet->getRowIterator() as $row) {
                    $currentRow++;
                    // Ignore first row
                    if ($currentRow === 1) {
                        continue;
                    }

                    $cellIterator = $row->getCellIterator();
                    $cellIterator->setIterateOnlyExistingCells(false); // Loop all cells, even if it is not set
                    $currentCell = 1;

                    $rowData = [];
                    foreach ($cellIterator as $cell) {
                        if ($currentCell == 1) {
                            $keywordName = trim($cell->getCalculatedValue());
                            if (empty($keywordName)) {
                                break;
                            }

                            $rowData['website_id'] = $websiteId;
                            $rowData['keyword']    = $keywordName;
                            $keyword               = $modelKeyword->has($keywordName);
                            if (false === $keyword) {
                                $keywordId = $modelKeyword->add(array(
                                    'keyword' => $keywordName,
                                ));
                            } else {
                                $keywordId = $keyword->getId();
                            }

                            $rowData['keyword_id'] = $keywordId;
                        }

                        if ($currentCell == 2) {
                            $searchVolume = floatval($cell->getCalculatedValue());
                            if ($searchVolume < 1000 && VSString::has($searchVolume, '.')) {
                                $searchVolume = $searchVolume * 1000;
                            }

                            $rowData['volume'] = $searchVolume;
                        }

                        if ($currentCell == 3) {
                            // Convert cpc to vnd, minimum is 200 vnđ
                            $cpc = floatval(VSString::replace($cell->getCalculatedValue(), [',']));
                            if (empty($cpc)) {
                                $cpc = 200;
                            }

                            if ($cpc > 20 && $cpc < 1000 && VSString::has($cpc, '.')) {
                                $cpc = $cpc * 1000;
                            }

                            if ($cpc <= 100) {
                                $cpc = $cpc * VSSeoQuotation::USD;
                            } elseif ($cpc < 200) {
                                $cpc = 200;
                            }

                            $rowData['cpc'] = $cpc;
                        }

                        if ($currentCell == 4) {
                            $rowData['difficulty'] = $cell->getCalculatedValue();
                        }

                        if ($currentCell == 5) {
                            $position = $cell->getCalculatedValue();
                            if (!empty($position)) {
                                $rowData['position'] = $position;
                            } else {
                                $needRankingCheck = true;
                            }

                        }

                        $currentCell++;
                        if ($currentCell > 5) {
                            break;
                        }

                    }

                    if (empty($rowData)) {
                        break;
                    }

                    // No need to calculate price if position is not set this time
                    if (isset($rowData['position'])) {
                        $rowData['price']          = VSSeoQuotation::calculatePrice($rowData);
                        $rowData['position_price'] = VSSeoQuotation::calculatePositionPrice($rowData['price'], $rowData['position']);
                    }

                    $rowData['time'] = $quotationTime;

                    $this->modelKeywordPrice->add($rowData);

                    $processedRow++;
                }
                // Just process first sheet
                break;
            }

            if (empty($processedRow)) {
                throw new VSException(
                    'Không có từ khoá nào được nhập vào hệ thống để báo giá',
                    'seoservice_no_keyword'
                );
            }

            $modelSlack   = VSModel::load('Slack');
            $slackAccount = $modelSlack->getByAdminId($this->admin->getId());
            if (false !== $slackAccount) {
                $userText = '<@' . $slackAccount->getUserId() . '|' . $this->admin->getName() . '>';
            } else {
                $userText = $this->admin->getName();
                if (empty($userText)) {
                    $userText = $this->admin->getEmail();
                }

            }

            $clientText = $client->getName();
            if (!empty($website->getName())) {
                $clientText .= ' (' . $website->getName() . ')';
            }

            $responseData = VSJson::encode(array(
                'text' => sprintf($this->lang->t(
                    'seoservice_slack_quotation_message',
                    '%s vừa gửi yêu cầu báo giá SEO cho khách hàng %s. Bạn có thể xem và duyệt tại địa chỉ: <%s|tại đây>.'),
                    $userText, $clientText, VSUrl::base() . 'seoservice/viewquotation/' . $websiteId . '/' . $quotationTime
                ),
            ));

            VSRequest::doPost($responseData, 'https://hooks.slack.com/services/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');

            $paramString = '';
            if ($needRankingCheck) {
                $paramString = '&google=' . $this->request->post('google') . '&language=' . $this->request->post('language');
                VSAlert::setWarning(
                    $this->lang->t('seoservice_rank_checking', 'Hệ thống đang kiểm tra thứ hạng từ khóa, vui lòng chờ hoặc không tắt trình duyệt cho đến khi trang web ngừng tải<br>Refresh lại trang trong trường hợp có từ khóa chưa check được thứ hạng')
                );
            }

            VSRedirect::to('seoservice/viewquotation/' . $websiteId . '/' . $quotationTime . $paramString);
        } catch (VSException $e) {
            $clients = $this->model->getAll();
            VSAlert::setError($e->message());
            $this->view->render('Seoservice/quotation.form', array(
                'clients' => $clients,
            ));
        }
    }

    public function create()
    {
        $clients = $this->model->getSimpleList();
        $this->view->render('Seoservice/quotation.form', array(
            'clients' => $clients,
        ));
    }

    public function edit()
    {
        $client  = $this->_checkRequestId();
        $clients = $this->model->getAll();

        $this->view->render('Seoservice/index', array(
            'client' => $client,
            'items'  => $clients,
        ));
    }

    public function postSave()
    {
        $client = $this->_checkRequestId();

        $data = $this->validate->run($this->request->post(), array(
            'name' => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);

        if ($data !== false) {
            try {
                if ($client === false) {
                    $this->model->add($data);
                    $msg = $this->lang->t('rest_add_success', 'Thêm khách hàng mới thành công');
                } else {
                    $this->model->edit($client->getId(), $data);
                }

                VSAlert::setSuccess($msg);
                VSRedirect::to('seoservice');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            $clients = $this->model->getAll();
            $this->view->render('Seoservice/index', array(
                'client' => $this->model->parseEntity($data),
                'items'  => $clients,
            ));
        }
    }
}
