<?php
/*
 * Class VSMarketplaceBackendController
 * @category Marketplace
 * @package Module
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2019 VCMS Team
 * @version 1.0
 * @since VCMS 7.5.3
 */

class VSMarketplaceBackendController extends VSControllerBackend {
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

        // Module breadcrumb
        $this->view->addNav($this->lang->t('marketplace_nav', 'Sàn thương mại'), VSRequest::vs(0));
    }

    public function postProducts() {
        $apiURL = 'http://pfs.demo.websiteviet.com/rest/marketplace/pushproduct';

        $postData = [
            'products' => [
                [
                    'title' => 'Product 01',
                    'type' => 'simple',
                    'description' => 'Just a simple product.'
                ], [
                    'title' => 'Product 02',
                    'type' => 'configurable',
                    'description' => 'This is a configurable product',
                    'varants' => [
                        [
                            'title' => 'Varant 01',
                            'description' => 'This is a simple product act as configuration varant'
                        ],[
                            'title' => 'Varant 02',
                            'description' => 'This is a simple product act as configuration varant'
                        ]
                    ]
                ]
            ]
        ];

        
        $response = VSRequest::doPost(VSJson::encode($postData), $apiURL, [
            'Content-Type: application/json'
        ]);
        echo $response->body;
        ddd($response);
    }

    public function testSpreadsheet() {
        require_once VS_LIBS_PATH.'File'.DS.'Format'.DS.'VSFileTypeSpreadsheet'.PHP_EXT;
        
        $testFile = VSFileTypeSpreadsheet::readCSV(VS_ROOT_PATH.'data'.DS.'products_export.csv');
        $testFile->setActiveSheetIndex(0);
        
        $currentRow = 0;
        foreach ($testFile->getWorksheetIterator() as $worksheet) {
            // Processing first row
            $firstRow = $worksheet->getRowIterator(1)->current();
            $cellIterator = $firstRow->getCellIterator();
            foreach ($cellIterator as $cell) {s($cell->getCalculatedValue());
            }
            exit();
            foreach ($worksheet->getRowIterator() as $row) {

                $cellIterator = $row->getCellIterator();
                $cellIterator->setIterateOnlyExistingCells(false); // Loop all cells, even if it is not set
                $currentCell = 1;

                $rowData = [];
                foreach ($cellIterator as $cell) {ddd($cell->getCalculatedValue());
                    if ($currentCell == 1) {
                        $keywordName = trim($cell->getCalculatedValue());
                        if (empty($keywordName)) {
                            break;
                        }

                        $rowData['website_id'] = $websiteId;
                        $rowData['keyword']    = $keywordName;
                        $keyword               = $modelKeyword->has($keywordName);
                        if (false === $keyword) {
                            $keywordId = $modelKeyword->add([
                                'keyword' => $keywordName,
                            ]);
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
            }
        }
        
    }

    /**
     * Display list of sellers
     *
     * @return void
     */
    public function sellers() {
        $sellers = $this->model->getAll();
        
        $userIds = [];
        foreach($sellers as $seller) {
            $userIds[] = $seller->getUserId();
        }

        $modalUser = VSModel::load('User');
        $users = $modalUser->getByIds($userIds);

        $this->view->make([
            'sellers' => $sellers,
            'users' => $users
        ]);
    }
}