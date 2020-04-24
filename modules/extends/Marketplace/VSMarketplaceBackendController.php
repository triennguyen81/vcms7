<?php
/*
 * Class VSMarketplaceBackendController
 * @category Marketplace
 * @package Module
 * @author BabyWolf (Tony Nguyen) <tuananh@enetsol.net>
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

    public function viewResponse() {
        $data = VSJson::decodeFile(__DIR__.'/response.json');
        echo $data['data'];
    }

    public function viewPostData() {
        $data = VSJson::decodeFile(__DIR__.'/postdata.json');
        ddd($data['products'][0]);
    }

    public function postProducts() {
        // This is just local test URL
        // $apiURL = VSSetting::s('marketplace_pfs_api_url', 'http://gpf.me/rest/marketplace/').'pushproduct';
        $apiURL = 'http://pfs.demo.websiteviet.com/rest/marketplace/pushproduct';
        // $postData = [
        //     /*
        //      * Sign up marketplace account, then register seller and get API credential there.
        //      */
        //     'auth' => [
        //         'code' => 'DMQH63YV',
        //         'key' => 'dtYB5uPK6ZrChlmGvEHfqX5DzipmQ4cv76yh7D3R1LnpJTHtr9S68RUyXl19BF5V'
        //     ],
        //     /**
        //      * Product data structure. All commented line temporary not tested yet by API Provider.
        //      */
        //     'products' => [
        //         [
        //             'title' => 'Product 02',
        //             'type' => 'configurable',
        //             'sku' => 'ABC-02',
        //             'description' => 'This is a configurable product',
        //             'content' => 'detail description of a product',
        //             'quantity' => '1000', // Integer
        //             'price' => '1.99', // double, float
        //             'cost' => '1.00', // double, float (Optional)
        //             // 'msrp' => '1.80', // double, float (Optional)
        //             // 'special_price' => '1.99', // double, float (Optional)
        //             // 'special_from' => '2020-04-01 00:00:00', // Optional
        //             // 'special_to' => '2020-04-10 00:00:00', // Optional
        //             'lang' => 'en', // language code, if empty use default language `en`
        //             'has_weight' => true, // boolean | default: false
        //             'weight' => 450, // integer, gram unit  | default: 0
        //             'visibility' => 3, // Integer [0: Not individually, 1: catalog, 2: search, 3: catalog_search]
        //             // 'new_from' => '2020-04-01 00:00:00',  // suggested optional
        //             // 'new_to' => '2020-04-10 00:00:00', //  suggested optional
        //             /**
        //              * Marketplace currently just allow adding products to lv2 category.
        //              * If specified wrong or invalid category, product will be moved to Uncategorized category.
        //              */
        //             // 'category_id' => 10,
        //             'images' => [
        //                 /**
        //                  * List of origin url of product's images
        //                  */
        //                 'https://cdn.platfox.com/nda37r8r61/1582281179_trio_wireless_charging_pad-1582281178.jpg',
        //                 'https://cdn.platfox.com/nda37r8r61/1582281182_trio_wireless_charging_pad-1582281181.jpg'
        //             ],
        //             /**
        //              * Optional. This is attribute group of main or simple product.
        //              */
        //             'attribute_group' => [
        //                 // Parent product attributes
        //                 'group_id' => 1, // Optional
        //                 'group_key' => 't-shirt', // Optional. If not specified, system will generate from name
        //                 'group_name' => 'T-Shirt', // required
        //                 'attributes' => [
        //                     /** 
        //                      * attribute key or id => array.
        //                      * If specified key, later post need to use key too for consistent.
        //                      */
        //                     'material' => [
        //                         'key' => 'material', // Should be specified if key of this array using id
        //                         'name' => 'Material', // If not specified, key will be used as name
        //                         /**
        //                          * Supported types: text|text_swatch|image_swatch|image|dropdown|number|textarea|rte|yesno|color|color_swatch
        //                          * Some type has items, then the values should be specified as array. @see Sample of attributes in varants.
        //                          */
        //                         'type' => 'text', // Required
        //                         'value' => 'silk'
        //                     ]
        //                 ]
        //             ],
        //             'varants' => [
        //                 /** 
        //                  * If specified, system will search existed attributes to map data.
        //                  * Otherwise, system will auto generate attribute group and attribute by varants' attributes
        //                  */
        //                 'attribute_group' => [
        //                     // Parent product attributes
        //                     'group_id' => 1,
        //                     'group_key' => 't-shirt-varants',
        //                     'group_name' => 'T-Shirt Varants',
        //                     'attributes' => [
        //                         // attribute key or id => value
        //                         'color' => [
        //                             'name' => 'Color',
        //                             'type' => 'color_swatch',
        //                             'items' => [
        //                                 [
        //                                     'name' => 'Red',
        //                                     'value' => '#f00',
        //                                 ],
        //                                 [
        //                                     'name' => 'Green',
        //                                     'value' => '#0f0',
        //                                 ]
        //                             ]
        //                         ],
        //                         'size-is' => [
        //                             'name' => 'Size IS',
        //                             'type' => 'image_swatch',
        //                             'items' => [
        //                                 [
        //                                     'name' => 'XS',
        //                                     'value' => 'https://cdn.platfox.com/nda37r8r61/1582281179_trio_wireless_charging_pad-1582281178.jpg',
        //                                 ],
        //                                 [
        //                                     'name' => 'S',
        //                                     'value' => 'https://cdn.platfox.com/nda37r8r61/1582281179_trio_wireless_charging_pad-1582281178.jpg',
        //                                 ],
        //                                 [
        //                                     'name' => 'M',
        //                                     'value' => 'https://cdn.platfox.com/nda37r8r61/1582281179_trio_wireless_charging_pad-1582281178.jpg',
        //                                 ],
        //                                 [
        //                                     'name' => 'L',
        //                                     'value' => 'https://cdn.platfox.com/nda37r8r61/1582281179_trio_wireless_charging_pad-1582281178.jpg',
        //                                 ]
        //                             ]
        //                         ]
        //                     ]
        //                 ],
        //                 'items' => [
        //                     [
        //                         'title' => 'Varant 01',
        //                         'sku' => 'ABC-02-Red-XL',
        //                         'description' => 'This is a simple product act as configuration varant',
        //                         'quantity' => 1000, // Integer
        //                         'price' => '1.99', // double, float
        //                         'visibility' => 1, // Integer [0: Not indiendually, 1: catalog, 2: search, 3: catalog_search]
        //                         'attributes' => [
        //                             'color' => 'Red',
        //                             'size-is' => 'S'
        //                         ]
        //                     ],[
        //                         'title' => 'Varant 02',
        //                         'sku' => 'ABC-02-Green-XL',
        //                         'description' => 'This is a simple product act as configuration varant',
        //                         'quantity' => 1000, // Integer
        //                         'price' => '1.99', // double, float
        //                         'visibility' => 1, // Integer [0: Not indiendually, 1: catalog, 2: search, 3: catalog_search]
        //                         'attributes' => [
        //                             'color' => 'Red',
        //                             'size-is' => 'M'
        //                         ]
        //                     ],[
        //                         'title' => 'Varant 03',
        //                         'sku' => 'ABC-02-Green-XL',
        //                         'description' => 'This is a simple product act as configuration varant',
        //                         'quantity' => 1000, // Integer
        //                         'price' => '1.99', // double, float
        //                         'has_weight' => true, // boolean 
        //                         'weight' => 450, // integer, gram unit
        //                         'visibility' => 1, // Integer [0: Not indiendually, 1: catalog, 2: search, 3: catalog_search]
        //                         'attributes' => [
        //                             'color' => 'Red',
        //                             'size-is' => 'L'
        //                         ]
        //                     ],[
        //                         'title' => 'Varant 04',
        //                         'sku' => 'ABC-02-Green-XL',
        //                         'description' => 'This is a simple product act as configuration varant',
        //                         'quantity' => 1000, // Integer
        //                         'price' => '1.99', // double, float
        //                         'has_weight' => true, // boolean 
        //                         'weight' => 450, // integer, gram unit
        //                         'visibility' => 1, // Integer [0: Not indiendually, 1: catalog, 2: search, 3: catalog_search]
        //                         'attributes' => [
        //                             'color' => 'Green',
        //                             'size-is' => 'L'
        //                         ]
        //                     ]
        //                 ]
        //             ]
        //         ],[
        //             'title' => 'Product 01',
        //             'type' => 'simple',
        //             'sku' => 'ABC-01',
        //             'description' => 'Just a simple product.',
        //             'content' => 'detail description of a product',
        //             'quantity' => '1000', // Integer
        //             'price' => '1.99', // double, float
        //             'cost' => '1.00', // double, float (Optional)
        //             // 'msrp' => '1.80', // double, float (Optional)
        //             // 'special_price' => '1.99', // double, float (Optional)
        //             // 'special_from' => '2020-04-01 00:00:00', // Optional
        //             // 'special_to' => '2020-04-20 00:00:00', // Optional
        //             'lang' => 'en', // language code, if empty use default language
        //             'has_weight' => true, // boolean 
        //             'weight' => 450, // integer, gram unit
        //             'visibility' => 3, // Integer [0: Not individually, 1: catalog, 2: search, 3: catalog_search]
        //             // 'new_from' => '2020-04-01 00:00:00',
        //             // 'new_to' => '2020-04-20 00:00:00',
        //             'category_id' => 10, // This is level 2, allow to add
        //             'images' => [
        //                 'https://cdn.platfox.com/nda37r8r61/1582281179_trio_wireless_charging_pad-1582281178.jpg',
        //                 'https://cdn.platfox.com/nda37r8r61/1582281182_trio_wireless_charging_pad-1582281181.jpg'
        //             ],
        //             'attribute_group' => [
        //                 // Parent product attributes
        //                 'group_id' => 1,
        //                 'group_key' => 't-shirt',
        //                 'group_name' => 'T-Shirt',
        //                 'attributes' => [
        //                     // attribute key => value
        //                     'color' => [
        //                         'key' => 'color',
        //                         'name' => 'Color',
        //                         'type' => 'color_swatch',
        //                         'value' => [ 'Red' => 'rgba(255,0,0,0)' ]
        //                     ],
        //                     'material' => [
        //                         'key' => 'material',
        //                         'name' => 'Material',
        //                         'type' => 'text',
        //                         'value' => 'silk'
        //                     ]
        //                 ]
        //             ]
        //         ]
        //     ]
        // ];

        $jsonData = VSJson::encode($postData);
        $curl = curl_init();
        // curl_setopt($this->handle, CURLOPT_ENCODING, '');
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_URL, $apiURL);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($curl, CURLOPT_HTTPHEADER, false);
        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        
        // $ch = curl_init($apiURL);
        // curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        // curl_setopt($ch, CURLOPT_POSTFIELDS,json_encode($postData));
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // curl_setopt($ch, CURLOPT_HTTPHEADER, [
        //     'Content-Type: application/json'
        // ]);
        
        // $response = curl_exec($ch);
        // $response = VSRequest::doPost(VSJson::encode($postData), $apiURL, [
        //     'Content-Type: application/json'
        // ]);
        echo $response;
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