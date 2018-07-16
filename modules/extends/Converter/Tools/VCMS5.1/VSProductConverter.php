<?php
/**
 * Class VSProductConverter
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Converter 1.0
 */

class VSProductConverter extends VSModelBackend
{
    const TABLE_PREFIX          = 'vsf_';
    protected $_sourceTableName = self::TABLE_PREFIX . 'product';
    protected $_sourcePrefix    = 'product';

    protected $_tableFile  = self::TABLE_PREFIX . 'file';
    protected $_prefixFile = 'file';

    protected $_tableNameA   = TABLE_PREFIX . 'articles';
    protected $_fieldPrefixA = 'articles_';

    protected $_tableNameP   = TABLE_PREFIX . 'products';
    protected $_fieldPrefixP = 'products_';

    protected $_tableCategory  = self::TABLE_PREFIX . 'menu';
    protected $_prefixCateogry = 'menu';

    public function __construct()
    {
        parent::__construct();
        $this->run();
    }

    private function __mapCategories()
    {
        $DB          = new VSConverterDB();
        $categorySql = 'SELECT * FROM ' . $this->_tableCategory . '
            WHERE ' . $this->_prefixCateogry . 'IsAdmin = -1
            AND (' . $this->_prefixCateogry . 'Url = ' . $this->doQuote('products') . '
            OR ' . $this->_prefixCateogry . 'Url = ' . $this->doQuote('products/') . ')';
        $dataCategory = $DB->query($categorySql);
        $DB           = null;

        $sources = array();
        foreach ($dataCategory as $row) {
            $sources[] = new VSConverterMapObject($row[$this->_prefixCateogry . 'Id'], $row[$this->_prefixCateogry . 'Title']);
        }

        $modelCategory = VSModel::load('Category');
        $modelLanguage = VSLanguageBackend::getInstance();
        $languages     = $modelLanguage->getAll(true);

        $categories  = array();
        $languageMap = array();
        foreach ($languages as $language) {
            $modelCategory->setCurrentLanguage($language->getCode());
            $rootCategory = $modelCategory->getRoot();
            $children     = $modelCategory->getChildren($rootCategory->getId());
            foreach ($children as $child) {
                if ($child->getKey() == 'product') {
                    $languageCategories = $modelCategory->getLevels($child->getId());
                    VSArray::shift($languageCategories);
                    foreach ($languageCategories as $languageCategory) {
                        $languageMap[$languageCategory->getId()] = $language->getCode();
                    }

                    $categories = VSArray::merge($categories, $languageCategories);
                    break;
                }
            }
        }

        VSSession::set('converter_products_language_data', $languageMap);

        $view = VSView::getInstance();
        $view->render('Converter/map', array(
            'sources'      => $sources,
            'destinations' => $categories,
        ));
    }

    public function run()
    {
        $page = intval(VSRequest::get('page'));

        if (empty($page)) {
            $this->__mapCategories();
            return;
        }

        $pageSize = 50;
        $startRow = $pageSize * ($page - 1);

        $destinationModule = VSSession::get('converter_destination_module');
        $dataMap           = VSSession::get('converter_map_data');
        $languageMap       = VSSession::get('converter_products_language_data');

        // For first time, create virtual module base from Contact module
        // $isCreatedVirtualModule = VSSession::get('converter_is_first_time');
        // if(null === $isCreatedVirtualModule) {
        //     $modelVirtual = VSModel::load('Virtual');
        //     if(!$modelVirtual->hasModule('Products')) {
        //         $modelVirtual->add(array(
        //             'name' => 'Sản phẩm',
        //             'class' => 'Consult',
        //             'parent_class' => 'Article',
        //             'description' => 'Quản lý sản phẩm',
        //             'status' => 1
        //         ));
        //     }
        //
        //     VSSession::set('converter_is_first_time', true);
        // }

        $DB        = new VSConverterDB();
        $sourceSql = 'SELECT f.*, n.* FROM ' . $this->_sourceTableName . ' n
            LEFT JOIN ' . $this->_tableFile . ' f
                ON f.' . $this->_prefixFile . 'Id = n.' . $this->_sourcePrefix . 'Image
            ORDER BY ' . $this->_sourcePrefix . 'Id LIMIT ' . $startRow . ',' . $pageSize;
        $data = $DB->query($sourceSql);
        $DB   = null; // Close connection

        if (empty($data)) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'Product', 'Product'
            ));

            VSSession::forget('converter_destination_module');
            VSSession::forget('converter_map_data');
            VSSession::forget('converter_products_language_data');
            VSRedirect::to('converter/convert');
        }

        $modelFile           = VSModel::load('File');
        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');
        $modelProduct        = VSModel::load('Product');
        $modelAttribute      = VSModel::load('Attribute');
        // List attribute value with old fields
        $attributeMaps = [
            'Capacity'      => 4,
            'Year'          => 5,
            'Concentration' => 6
        ];

        $time      = VSDateTime::create();
        $directory = VS_UPLOAD_FILE_PATH . VSString::replace($time->format('Y-m-d'), '-', DS) . DS;
        VSDir::make($directory);

        foreach ($data as $row) {
            $modelProduct->start();
            $fileName = ltrim($row[$this->_prefixFile . 'Name'], '~');
            // Process moving file
            $fileId      = null;
            $hasFileName = $modelFile->hasName($fileName);
            if (!empty($row[$this->_prefixFile . 'Id']) && !$hasFileName) {
                $fileExtension = $row[$this->_prefixFile . 'Type'];
                $fileSource    = VS_UPLOAD_PATH . 'backups' . DS . $row[$this->_prefixFile . 'Path'] . $fileName . '_'
                    . $row[$this->_prefixFile . 'UploadTime'] . '.' . $fileExtension;
                $fileDestination = $directory . $fileName . '.' . $fileExtension;

                if (VSFile::isValid($fileSource)) {
                    $resultMove = VSFile::move($fileSource, $fileDestination);

                    if (false !== $resultMove) {
                        $fileType = VSFileType::getByExtension($fileExtension);

                        $fileId = $modelFile->add(array(
                            'name'        => $fileName,
                            'title'       => ltrim($row[$this->_prefixFile . 'Title'], '~'),
                            'extension'   => $fileExtension,
                            'folder_id'   => 1,
                            'type_id'     => false === $fileType ? 0 : $fileType->getId(),
                            'size'        => $row[$this->_prefixFile . 'Size'],
                            'owner_id'    => 1,
                            'is_deleted'  => 0,
                            'description' => $row[$this->_prefixFile . 'Intro'],
                            'created_at'  => $time->format(VSDateTime::DB_DATETIME),
                        ));
                    }
                }
            } elseif ($hasFileName) {
                $file   = $modelFile->getByName($fileName);
                $fileId = $file->getId();
            }

            $categoryId = 0;
            if (isset($dataMap[$row[$this->_sourcePrefix . 'CatId']])) {
                $categoryId = $dataMap[$row[$this->_sourcePrefix . 'CatId']];
            }

            $langCode = 'vi';
            if (isset($languageMap[$categoryId])) {
                $langCode = $languageMap[$categoryId];
            }

            $content = VSHTML::decode($row[$this->_sourcePrefix . 'Content']);
            $title   = $row[$this->_sourcePrefix . 'Title'];
            $slug    = VSString::slugify($title);
            if (empty($slug) && !empty(trim($title))) {
                $slug = $title;
            }

            $publishedAt = VSDateTime::createFromFormat('U', $row[$this->_sourcePrefix . 'PostDate']);
            $dataProduct = array(
                'title'      => $row[$this->_sourcePrefix . 'Title'],
                'slug'       => $slug,
                'sku'        => $row[$this->_sourcePrefix . 'Code'],
                'intro'      => $row[$this->_sourcePrefix . 'Intro'],
                'content'    => $content,
                'price'      => $row[$this->_sourcePrefix . 'Price'],
                'order'      => $row[$this->_sourcePrefix . 'Index'],
                'status'     => 1,
                'created_at' => $publishedAt->format(VSDateTime::DB_DATETIME),
                'type'       => VSProductType::SIMPLE,
                'has_weight' => 1,
                'visibility' => VSProductVisibility::CATALOG_SEARCH,
            );

            try {
                $productId     = $modelProduct->add($dataProduct);
                $dataAttribute = [
                    $attributeMaps['Capacity']      => $row[$this->_sourcePrefix . 'Capacity'],
                    $attributeMaps['Year']          => $row[$this->_sourcePrefix . 'Year'],
                    $attributeMaps['Concentration'] => $row[$this->_sourcePrefix . 'Concentration'],
                ];
                $modelAttribute->addObjectValues('Product', $productId, $dataAttribute);
            } catch (VSException $e) {
                $modelProduct->back();
                continue;
            }

            $product = $modelProduct->getItem($productId);
            if (null !== $fileId) {
                $modelFile->addData($product, array(
                    'object'   => array(
                        'Product' => array(
                            'image' => array(
                                array(
                                    'file_id' => $fileId,
                                    'link'    => $row[$this->_prefixFile . 'Url'],
                                ),
                            ),
                        ),
                    ),
                    'featured' => array(
                        'Product' => array(
                            'image' => $fileId,
                        ),
                    ),
                ));
            }

            if (!empty($categoryId)) {
                $modelCategoryObject->addToItem(array($categoryId), $product);
            }

            $modelProduct->end();
        }

        $totalRows = count($data);
        VSAlert::setSuccess(VSString::format(
            'Chuyển đổi dữ liệu cho %d records thành công!',
            $totalRows
        ));

        if ($totalRows < $pageSize) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'Product', 'Product'
            ));

            VSSession::forget('converter_is_first_time');
            VSRedirect::to('converter/convert');
        }

        $view = VSView::getInstance();
        $view->render('Converter/result', array(
            'page' => $page,
        ));
    }
}
