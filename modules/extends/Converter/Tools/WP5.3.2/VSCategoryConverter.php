<?php
/**
 * Class VSCategoryConverter
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4, Converter 1.0
 */

class VSCategoryConverter extends VSModelBackend
{
    protected $_sourceTableName = 'wp_terms';

    public function __construct()
    {
        parent::__construct();
        $this->run();
    }

    public function run()
    {
        $page = intval(VSRequest::get('page'));

        $pageSize = 50;
        $startRow = $pageSize * ($page - 1);
        if($startRow < 0) $startRow = 0;

        $destinationModule = VSSession::get('converter_destination_module');

        $DB = new VSConverterDB();
        // Get source data to start converting
        $sourceSql = 'SELECT t.*, tt.description, tt.parent FROM ' . $this->_sourceTableName . ' t
            LEFT JOIN wp_term_taxonomy tt 
                ON t.term_id = tt.term_id
            WHERE tt.taxonomy = "category"
            ORDER BY tt.parent LIMIT ' . $startRow . ',' . $pageSize;
        $data = $DB->query($sourceSql);

        $DB = null; // Close connection

        /**
         * If data is empty, that's mean all data converted
         */
        if (empty($data)) {
            VSAlert::setSuccess('Quá trình chuyển đổi dữ liệu hoàn tất cho module Danh mục');

            VSSession::forget('converter_destination_module');
            VSRedirect::to('converter/convert');
        }

        $modelCategory       = VSModel::load('Category');
        $rootCategory = $modelCategory->getModuleRoot('Article');

        $dataMapCategories = VSSession::get('converter_map_product_categories');

        if (empty($dataMapCategories)) {
            $dataMapCategories = [];
        }

        $modelPath = VSModel::load('Path');
        $parentCategory = null;
        $convertedCount = 0;
        foreach ($data as $k => $row) {
            $dataCategory = [
                'title'       => $row['name'],
                'slug'        => $row['slug'],
                // 'parent_id'   => empty($row['parent']) ? 3 : $dataMapCategories['product'][$row['parent']],
                'status'      => 1,
                'intro' => $row['description']
            ];

            try {
                if(empty($row['parent'])) $parentCategory = $rootCategory;
                else {
                    $parentCategory = $modelCategory->getNode(
                        $dataMapCategories[$row['parent']], true
                    );

                    if($parentCategory->isRoot()) $parentCategory = $rootCategory;
                }

                $modelCategory->start();
                $category = $modelCategory->appendChild($parentCategory->getId(), $dataCategory);
                $dataMapCategories[$row['term_id']] = $category->getId();
                $modelPath->addPath($category);

                $modelCategory->end();
            
                VSAlert::setSuccess(VSString::format(
                    'Danh mục <b>%s</b> đã được thêm thành công!',
                    $category->getTitle()
                ));
            } catch (VSException $e) {
                $modelCategory->back();
                VSAlert::setError($e->message());
                continue;
            }
            
            $convertedCount++;
        }

        VSSession::set('converter_map_product_categories', $dataMapCategories);

        VSAlert::setSuccess(VSString::format(
            '<b>Chuyển đổi dữ liệu cho %d records thành công!</b>',
            $convertedCount
        ));

        if ($convertedCount < $pageSize) {
            VSAlert::setSuccess('Quá trình chuyển đổi dữ liệu hoàn tất cho module Danh mục');

            VSRedirect::to('converter/convert');
        }

        $view = VSView::getInstance();
        $view->render('Converter/result', [
            'page' => $page,
        ]);
    }
}
