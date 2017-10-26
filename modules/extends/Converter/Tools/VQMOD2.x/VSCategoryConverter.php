<?php
/**
 * Class VSCategoryConverter
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Converter 1.0
 */

class VSCategoryConverter extends VSModelBackend
{
    protected $_sourceTableName = 'category';

    public function __construct()
    {
        parent::__construct();
        $this->run();
    }

    public function run()
    {
        $page = empty(VSRequest::get('page')) ? 1 : intval(VSRequest::get('page'));

        $pageSize = 50;
        $startRow = $pageSize * ($page - 1);

        $destinationModule = VSSession::get('converter_destination_module');

        $DB = new VSConverterDB();

        $sourceSql = 'SELECT l.code,c.*, cd.* FROM ' . $this->_sourceTableName . ' c ' .
            'LEFT JOIN category_description cd ON c.category_id = cd.category_id ' .
            'LEFT JOIN language l ON cd.language_id = l.language_id ' .
            'ORDER BY c.category_id LIMIT ' . $startRow . ',' . $pageSize;
        $data = $DB->query($sourceSql);

        $urlSql  = 'SELECT * FROM `url_alias` WHERE `query` LIKE "category_id=%"';
        $dataUrl = $DB->query($urlSql);

        foreach ($dataUrl as $k => $v) {
            $dataUrl[$k]['category_id'] = VSString::replace($v['query'], 'category_id=');
            $dataUrl[$k]['slug']        = VSString::slugify($v['keyword']);
        }

        $DB = null; // Close connection

        if (empty($data)) {
            VSAlert::setSuccess('Quá trình chuyển đổi dữ liệu hoàn tất cho module Danh mục sản phẩm');

            VSSession::forget('converter_destination_module');
            VSRedirect::to('converter/convert');
        }

        $modelFile           = VSModel::load('File');
        $modelFileFolder     = VSModel::load($modelFile, 'Folder');
        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');
        $attributeModel      = VSModel::load('Attribute');
        $attributeGroupModel = VSModel::load($attributeModel, 'Group');

        $attributeCategoryGroupIds = VSArray::keys($attributeGroupModel->getByModule('Category'));
        $attributeProductGroupIds  = VSArray::keys($attributeGroupModel->getByModule('Product'));
        $attributeContent          = $attributeModel->getByKey('content');
        $attributeGroupModel->loadForAttribute($attributeContent);
        $groupSelectedId = VSArray::first($attributeContent->parentIds());

        $cateRoot        = $modelCategory->getModuleRoot('Product');
        $time            = VSDateTime::create();
        $vsFolderRoot    = $modelFileFolder->getItem();
        $cateFolderTitle = 'Danh mục sản phẩm';
        $cateFolder      = $modelFileFolder->getByName($cateFolderTitle);
        $directory       = VS_UPLOAD_FILE_PATH . VSString::replace($time->format('Y-m-d'), '-', DS) . DS;

        if ($cateFolder === false) {
            $modelFileFolder->add(array(
                'title'     => $cateFolderTitle,
                'parent_id' => $vsFolderRoot->getId(),
            ));
        }

        VSDir::make($directory);

        $listCateConverted = array();

        while (!empty($data)) {
            foreach ($data as $k => $row) {
                $cate = $modelCategory->getNode($row['category_id']);
                if ($cate !== false) {
                    unset($data[$k]);
                    continue;
                }

                if (!empty($row['parent_id'])) {
                    $parentCate = $modelCategory->getNode($row['parent_id']);
                    if ($parentCate === false) {
                        continue;
                    }
                }

                $modelCategory->start();

                if (!empty($row['image'])) {
                    $fileNameSafe = VSString::removeLast(VSFile::filterName($row['image']));
                    // Process moving file
                    $fileId      = null;
                    $hasFileName = $modelFile->hasName($fileNameSafe);
                    if (!empty($row['category_id']) && !$hasFileName) {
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
                                    'folder_id'  => $vsFolderRoot->getId(),
                                    'type_id'    => false === $fileType ? 0 : $fileType->getId(),
                                    'size'       => filesize($fileSource),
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
                $content  = VSHTML::decode($row['description']);
                $title    = $row['name'];

                foreach ($dataUrl as $k => $v) {
                    if ($v['category_id'] == $row['category_id']) {
                        $slug = $v['slug'];
                        break;
                    }
                }

                $dataCategory = array(
                    'id'          => $row['category_id'],
                    'title'       => $row['name'],
                    'slug'        => $slug,
                    'parent_id'   => empty($row['parent_id']) ? $cateRoot->getId() : $row['parent_id'],
                    'status'      => $row['status'],
                    'title_tag'   => $row['name'],
                    'keyword'     => $row['meta_keywords'],
                    'description' => $row['meta_description'],
                    'created_at'  => $row['date_added'],
                    'updated_at'  => $row['date_modified'],
                    'lang'        => $langCode,
                );

                if ($attributeContent instanceof VSEntity && VSArray::has($groupSelectedId, $attributeCategoryGroupIds) && VSArray::has($groupSelectedId, $attributeProductGroupIds)) {
                    $dataCategory['attribute_group_select']                  = $groupSelectedId;
                    $dataCategory['attribute_' . $attributeContent->getId()] = $content;
                }
                ddd($dataCategory);
                try {
                    $categoryId = $modelCategory->add($dataCategory);
                } catch (VSException $e) {
                    $modelCategory->back();
                    unset($data[$k]);
                    continue;
                }

                $category = $modelCategory->getItem($categoryId);
                if (null !== $fileId) {
                    $modelFile->addData($category, array(
                        'object'   => array(
                            'Category' => array(
                                'image' => array(
                                    array(
                                        'file_id' => $fileId,
                                    ),
                                ),
                            ),
                        ),
                        'featured' => array(
                            'Category' => array(
                                'image' => $fileId,
                            ),
                        ),
                    ));
                }

                $modelCategory->end();

                $listCateConverted[$categoryId] = $category;
                unset($data[$k]);
            }
        }

        $totalRows = count($listCateConverted);
        VSAlert::setSuccess(VSString::format(
            'Chuyển đổi dữ liệu cho %d records thành công!',
            $totalRows
        ));

        if ($totalRows < $pageSize) {
            VSAlert::setSuccess('Quá trình chuyển đổi dữ liệu hoàn tất cho module Danh mục sản phẩm');

            VSRedirect::to('converter/convert');
        }

        $view = VSView::getInstance();
        $view->render('Converter/result', array(
            'page' => $page,
        ));
    }
}
