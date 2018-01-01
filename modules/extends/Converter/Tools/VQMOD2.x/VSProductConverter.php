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
    protected $_sourceTableName = 'product';

    public function __construct()
    {
        parent::__construct();
        $this->run();
    }

    public function run()
    {
        $destinationModule = VSSession::get('converter_destination_module');

        $this->{'__' . $destinationModule}();
    }

    private function __productTags()
    {
        $dataMapProducts = VSSession::get('converter_map_products');

        if (empty($dataMapProducts)) {
            VSAlert::setError('Vui lòng convert dữ liệu Sản phẩm trước.');

            VSRedirect::to('converter');
        }

        $page = intval(VSRequest::get('page'));

        if (empty($page) || $page < 1) {
            $page = 1;
        }

        $pageSize = 50;
        $startRow = $pageSize * ($page - 1);

        $DB        = new VSConverterDB();
        $sourceSql = 'SELECT * FROM `product_tags` ORDER BY `product_id` LIMIT ' . $startRow . ',' . $pageSize;
        $data      = $DB->query($sourceSql);
        $list      = array();

        $DB = null; // Close connection

        if (empty($data)) {
            VSAlert::setSuccess('Quá trình chuyển đổi dữ liệu hoàn tất cho module Product Tags');

            VSSession::forget('converter_destination_module');
            VSRedirect::to('converter/convert');
        }

        foreach ($data as $row) {
            if (isset($dataMapProducts[$row['product_id']]) && !empty($dataMapProducts[$row['product_id']]) && !empty($row['tag'])) {
                $list[$dataMapProducts[$row['product_id']]][] = $row['tag'];
            }
        }

        $modelProduct = VSModel::load('Product');
        $modelTag     = VSModel::load('Tag');

        foreach ($list as $productId => $tags) {
            $modelTag->start();

            try {
                $modelTag->addTags($modelProduct, $productId, VSArray::unique($tags));
            } catch (VSException $e) {
                VSAlert::setError($e->message());
                $modelTag->back();
                continue;
            }

            $modelTag->end();
        }

        $totalRows = count($data);
        VSAlert::setSuccess(VSString::format(
            'Chuyển đổi dữ liệu cho %d records thành công!',
            $totalRows
        ));

        if ($totalRows < $pageSize) {
            VSAlert::setSuccess('Quá trình chuyển đổi dữ liệu hoàn tất cho module Product Tags');

            VSSession::forget('converter_destination_module');
            VSRedirect::to('converter/convert');
        }

        $view = VSView::getInstance();
        $view->render('Converter/result', array(
            'page' => $page,
        ));
    }

    private function __productRelated()
    {
        $dataMapProducts = VSSession::get('converter_map_products');

        if (empty($dataMapProducts)) {
            VSAlert::setError('Vui lòng convert dữ liệu Sản phẩm trước.');

            VSRedirect::to('converter');
        }

        $page = intval(VSRequest::get('page'));

        if (empty($page) || $page < 1) {
            $page = 1;
        }

        $pageSize = 50;
        $startRow = $pageSize * ($page - 1);

        $DB        = new VSConverterDB();
        $sourceSql = 'SELECT * FROM `product_related` ORDER BY `product_id` LIMIT ' . $startRow . ',' . $pageSize;
        $data      = $DB->query($sourceSql);
        $list      = array();

        $DB = null; // Close connection

        if (empty($data)) {
            VSAlert::setSuccess('Quá trình chuyển đổi dữ liệu hoàn tất cho module Product Related');

            VSSession::forget('converter_destination_module');
            VSRedirect::to('converter/convert');
        }

        foreach ($data as $row) {
            if (isset($dataMapProducts[$row['product_id']]) && !empty($dataMapProducts[$row['product_id']]) && isset($dataMapProducts[$row['related_id']]) && !empty($dataMapProducts[$row['related_id']])) {
                $list[$dataMapProducts[$row['product_id']]][] = $dataMapProducts[$row['related_id']];
            }
        }

        $modelProduct = VSModel::load('Product');

        foreach ($list as $productId => $productIds) {
            $modelProduct->start();

            try {
                $modelProduct->addToObject($modelProduct, $productId, $productIds);
            } catch (VSException $e) {
                VSAlert::setError($e->message());
                $modelProduct->back();
                continue;
            }

            $modelProduct->end();
        }

        $totalRows = count($data);
        VSAlert::setSuccess(VSString::format(
            'Chuyển đổi dữ liệu cho %d records thành công!',
            $totalRows
        ));

        if ($totalRows < $pageSize) {
            VSAlert::setSuccess('Quá trình chuyển đổi dữ liệu hoàn tất cho module Product Related');

            VSSession::forget('converter_destination_module');
            VSRedirect::to('converter/convert');
        }

        $view = VSView::getInstance();
        $view->render('Converter/result', array(
            'page' => $page,
        ));
    }

    private function __product()
    {
        $dataMapCategories = VSSession::get('converter_map_product_categories');

        if (empty($dataMapCategories['product'])) {
            VSAlert::setError('Vui lòng convert dữ liệu Danh mục sản phẩm trước.');

            VSRedirect::to('converter');
        }

        $page = intval(VSRequest::get('page'));

        if (empty($page) || $page < 1) {
            $page = 1;
        }

        $pageSize = 50;
        $startRow = $pageSize * ($page - 1);

        $DB        = new VSConverterDB();
        $sourceSql = 'SELECT l.code,p.*, pd.*,ptc.category_id FROM ' . $this->_sourceTableName . ' p ' .
            'LEFT JOIN product_description pd ON p.product_id = pd.product_id ' .
            'LEFT JOIN language l ON pd.language_id = l.language_id ' .
            'LEFT JOIN product_to_category ptc ON p.product_id = ptc.product_id ' .
            'ORDER BY p.product_id LIMIT ' . $startRow . ',' . $pageSize;
        $data = $DB->query($sourceSql);

        $urlSql  = 'SELECT * FROM `url_alias` WHERE `query` LIKE "product_id=%"';
        $dataUrl = $DB->query($urlSql);

        foreach ($dataUrl as $k => $v) {
            $dataUrl[$k]['product_id'] = VSString::replace($v['query'], 'product_id=');
            $dataUrl[$k]['slug']       = VSString::slugify($v['keyword']);
        }

        $DB = null; // Close connection

        if (empty($data)) {
            VSAlert::setSuccess('Quá trình chuyển đổi dữ liệu hoàn tất cho module Product');

            VSSession::forget('converter_destination_module');
            VSRedirect::to('converter/convert');
        }

        $modelFile           = VSModel::load('File');
        $modelFileFolder     = VSModel::load($modelFile, 'Folder');
        $modelProduct        = VSModel::load('Product');
        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');

        $time               = VSDateTime::create();
        $vsFolderRoot       = $modelFileFolder->getItem();
        $productFolderTitle = 'Sản phẩm';
        $productFolder      = $modelFileFolder->getByName($productFolderTitle);
        $directory          = VS_UPLOAD_FILE_PATH . VSString::replace($time->format('Y-m-d'), '-', DS) . DS;

        if ($productFolder === false) {
            $modelFileFolder->add(array(
                'title'     => $productFolderTitle,
                'parent_id' => $vsFolderRoot->getId(),
            ));
        }

        VSDir::make($directory);

        $dataMapProducts = VSSession::get('converter_map_products');

        if (empty($dataMapProducts)) {
            $dataMapProducts = array();
        }

        foreach ($data as $row) {
            if (isset($dataMapProducts[$row['product_id']]) && !empty($dataMapProducts[$row['product_id']])) {
                $product = $modelProduct->getItem($dataMapProducts[$row['product_id']]);

                if ($product !== false) {
                    continue;
                }
            }

            $modelProduct->start();

            $fileId = null;
            if (!empty($row['image'])) {
                // Process moving file
                $fileNameSafe = VSString::removeLast(VSFile::filterName($row['image']));
                $hasFileName  = $modelFile->hasName($fileNameSafe);
                if (!empty($row['product_id']) && !$hasFileName) {
                    $fileExtension   = VSString::getLast($row['image'], '.');
                    $fileSource      = VS_UPLOAD_PATH . 'image' . DS . VSString::replace($row['image'], '/', DS);
                    $fileDestination = $directory . $fileNameSafe . '.' . $fileExtension;

                    if (VSFile::isValid($fileSource)) {
                        $resultMove = VSFile::move($fileSource, $fileDestination);

                        if (false !== $resultMove) {
                            $fileType = VSFileType::getByExtension($fileExtension);

                            $fileId = $modelFile->add(array(
                                'name'       => $fileNameSafe,
                                'title'      => $fileNameSafe,
                                'extension'  => $fileExtension,
                                'folder_id'  => $productFolder->getId(),
                                'type_id'    => false === $fileType ? 0 : $fileType->getId(),
                                'size'       => filesize($fileDestination),
                                'owner_id'   => 1,
                                'is_deleted' => 0,
                                'created_at' => $time->format(VSDateTime::DB_DATETIME),
                            ));
                        }
                    }
                } elseif ($hasFileName) {
                    $file   = $modelFile->getByName($fileNameSafe);
                    $fileId = $file->getId();
                }
            }

            $listLang = array(
                'vn' => 'vi',
                'en' => 'en',
            );

            $langCode = $listLang[$row['code']];
            $title    = VSHTML::decode($row['name']);
            $slug     = '';

            foreach ($dataUrl as $k => $v) {
                if ($v['product_id'] == $row['product_id']) {
                    $slug = $v['slug'];
                    break;
                }
            }

            $dataProduct = array(
                'title'            => $title,
                'title_tag'        => $title,
                'content'          => VSHTML::decode($row['description']),
                'meta_keyword'     => $row['meta_keywords'],
                'meta_description' => $row['meta_description'],
                'slug'             => $slug,
                'sku'              => $row['model'],
                'status'           => $row['status'],
                'price'            => $row['price'],
                'lang'             => $langCode,
                'created_at'       => $row['date_added'],
                'updated_at'       => $row['date_modified'],
            );

            if (null !== $fileId) {
                $dataProduct['files'] = array(
                    'object'   => array(
                        'Product' => array(
                            'image' => array(
                                array(
                                    'file_id' => $fileId,
                                ),
                            ),
                        ),
                    ),
                    'featured' => array(
                        'Product' => array(
                            'image' => $fileId,
                        ),
                    ),
                );
            }

            try {
                $productId = $modelProduct->add($dataProduct);
            } catch (VSException $e) {
                VSAlert::setError($e->message());
                $modelProduct->back();
                continue;
            }

            if (isset($dataMapCategories['product'][$row['category_id']]) && !empty($dataMapCategories['product'][$row['category_id']])) {
                $modelCategoryObject->addToItem(array($dataMapCategories['product'][$row['category_id']]), 'Product', $productId);
            }

            $modelProduct->end();

            $dataMapProducts[$row['product_id']] = $productId;
        }

        VSSession::set('converter_map_products', $dataMapProducts);

        $totalRows = count($data);
        VSAlert::setSuccess(VSString::format(
            'Chuyển đổi dữ liệu cho %d records thành công!',
            $totalRows
        ));

        if ($totalRows < $pageSize) {
            VSAlert::setSuccess('Quá trình chuyển đổi dữ liệu hoàn tất cho module Sản phẩm');

            VSSession::forget('converter_destination_module');
            VSRedirect::to('converter/convert');
        }

        $view = VSView::getInstance();
        $view->render('Converter/result', array(
            'page' => $page,
        ));
    }
}
