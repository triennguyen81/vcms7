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

    private function __upload()
    {
        VSAlert::setInfo('Vui lòng upload file export từ Blogspot trước khi thực hiện convert.');
        // Clear all saved session
        VSSession::forget('converter_blogspot_categories');

        $directory = VS_UPLOAD_FILE_PATH . 'Convert'.DS;
        VSDir::make($directory);
        
        $objects = VSDir::all($directory);
        
        $view = VSView::getInstance();
        $view->render('Converter/upload', [
            'uploadedFiles' => $objects
        ]);
    }

    public function run()
    {
        $page = intval(VSRequest::get('page'));

        if(empty($page)) {
            $this->__upload();
            return;
        }

        $modelCategory = VSModel::load('Category');
        $rootCategory = $modelCategory->getModuleRoot('Article');
        
        $directory = VS_UPLOAD_FILE_PATH . 'Convert'.DS;
        $filePath = $directory.VSRequest::get('file');

        if(!VSFile::isValid($filePath)) {
            VSAlert::setError('File được chỉ định không tồn tại: <b>'.VSRequest::get('file').'</b>');
            goto Redirect;
        }

        $content = file_get_contents($filePath);
        if(empty($content)) {
            VSAlert::setWarning('Không đọc được nội dung file được chỉ định: <b>'.VSRequest::get('file').'</b>');
            goto Redirect;
        }

        preg_match_all('/<entry><id>tag:blogger.com,1999:blog-[0-9]+.(post|page)(.*?)<\/id>(.*?)<category(.*?)\/><title(.*?)<\/entry>/', $content, $entryMatches);
        // ddd($entryMatches);
        if(empty($entryMatches)) {
            VSAlert::setError('Cấu trúc nội dung file không phù hợp để chuyển đổi dữ liệu: <b>'.VSRequest::get('file').'</b>');
            goto Redirect;
        }

        $saveCategories = [];
        foreach($entryMatches[4] as $entryMatch) {
            preg_match_all('/term=\'(.*?)\'/', $entryMatch, $matches);
            
            foreach($matches[1] as $strCategory) {
                // Ignore schema define category
                if(VSString::has($strCategory,'schemas.google.com')) continue;

                $slug = VSString::slugify($strCategory);
                // Ignore category has already imported
                if(isset($saveCategories[$slug])) continue;

                $dataCategory = [
                    'title' => $strCategory,
                    'slug' => $slug,
                    'parent_id' => $rootCategory->getId()
                ];

                $category = $modelCategory->add($dataCategory);
                $saveCategories[$slug] = $category->getId();

                VSAlert::setSuccess('Thêm danh mục <b>'.$strCategory.'</b> thành công!');
            }
        }
        
        VSSession::set('converter_blogspot_categories', $saveCategories);

        /**
         * If data is empty, that's mean all data converted
         */
        VSAlert::setSuccess('Quá trình chuyển đổi dữ liệu hoàn tất cho module Danh mục');

        Redirect:
        VSRedirect::to('converter/convert');
    }
}
