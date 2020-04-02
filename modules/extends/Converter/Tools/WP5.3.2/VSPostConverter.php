<?php
/**
 * Class VSPostConverter
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4, Converter 1.0
 */

require_once __DIR__.DS.'VSConverterLibrary'.PHP_EXT;

class VSPostConverter extends VSModelBackend
{
    const TABLE_PREFIX          = 'wp_';
    protected $_sourceTableName = self::TABLE_PREFIX . 'posts';

    public function __construct()
    {
        parent::__construct();
        $this->run();
    }

    public function convert()
    {
        $page = intval(VSRequest::get('page'));

        $pageSize = 50;
        $startRow = $pageSize * ($page - 1);
    }

    private function __mapCategories()
    {
        $DB = new VSConverterDB();
        // Get source data to start converting
        $sourceSql = 'SELECT t.*, tt.description, tt.parent FROM wp_terms t
            LEFT JOIN wp_term_taxonomy tt 
                ON t.term_id = tt.term_id
            WHERE tt.taxonomy = "category"
            ORDER BY tt.parent';
        $dataCategory = $DB->query($sourceSql);

        $DB = null; // Close connection

        $sources = [];
        foreach ($dataCategory as $row) {
            $sources[] = new VSConverterMapObject($row['term_id'], $row['name']);
        }

        $modelCategory = VSModel::load('Category');
        $categories  = $modelCategory->getByModule('Article');
        VSArray::shift($categories);

        $view = VSView::getInstance();
        $view->render('Converter/map', [
            'sources'      => $sources,
            'destinations' => $categories,
        ]);
    }

    public function getCategoryIds($wpPostID = 0, $dataMap = []) {
        $DB = new VSConverterDB();
        $sqlCategory = 'SELECT tt.term_id FROM wp_term_taxonomy tt
            LEFT JOIN wp_term_relationships tr
                ON tr.term_taxonomy_id = tt.term_taxonomy_id
            WHERE tr.object_id = '.$wpPostID.'
                AND tt.taxonomy="category"';
        $dataCategory = $DB->query($sqlCategory);

        $DB = null; // Close connection

        $categoryIds = [];
        foreach($dataCategory as $row) {
            $categoryIds[] = $dataMap[$row['term_id']];
        }

        return $categoryIds;
    }

    public function run()
    {
        $page = intval(VSRequest::get('page'));

        if (empty($page)) {
            $this->__mapCategories();
            return;
        }

        $dataMap     = VSSession::get('converter_map_data');
        $pageSize    = 30;
        $startRow    = $pageSize * ($page - 1);

        $DB        = new VSConverterDB();
        $sourceSql = 'SELECT p.* FROM ' . $this->_sourceTableName . ' p
            WHERE p.post_content !="" AND p.post_parent=0 AND p.post_type="post"
            ORDER BY ID ASC LIMIT ' . $startRow . ',' . $pageSize;
        $data = $DB->query($sourceSql);
        $DB   = null; // Close connection
        // ddd($data, $sourceSql);

        if (empty($data)) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'Post', 'Article'
            ));

            VSSession::forget('converter_map_data');
            VSRedirect::to('converter/convert');
        }
        // ddd($data);

        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');
        $modelArticle        = VSModel::load('Article');
        $modelPath = VSModel::load('Path');
        $modelComment = VSModel::load('Comment');
        $convertedPost = 0;$flag = false;
        foreach ($data as $row) {
            // if($flag == false) { $flag = true; continue; }
            // Identify Category Id from mapped data
            // $categoryId = 0;
            // if (isset($dataMap[$row[$this->_sourcePrefix . 'CatId']])) {
            //     $categoryId = $dataMap[$row[$this->_sourcePrefix . 'CatId']];
            // }

            $langCode = 'vi';
            // if (isset($languageMap[$categoryId])) {
            //     $langCode = $languageMap[$categoryId];
            // }

            $content = VSConverterLibrary::compilePost($row['post_content']);
            $intro = VSConverterLibrary::compileIntro($content);
            $title   = $row['post_title'];
            $slug    = $row['post_name'];

            $publishedAt = VSDateTime::createFromFormat(VSDateTime::DB_DATETIME, $row['post_date']);
            $dataArticle = [
                'virtual'    => 'Article',
                'title'      => $title,
                'slug'       => $slug,
                'intro'      => $intro,
                'content'    => $content,
                'status'     => 1,
                'author_id'  => 1,
                'publish'    => true,
                'start_date' => $publishedAt->format('d/m/Y'),
                'hour'       => $publishedAt->format('H'),
                'minute'     => $publishedAt->format('i'),
                'lang'       => $langCode,
                'author_profile_id' => 1
            ];

            try {
                $modelArticle->start();
                $articleId = $modelArticle->add($dataArticle);
                $article = $modelArticle->getItem($articleId);
                
                // Adding categories
                $categoryIds = $this->getCategoryIds($row['ID'], $dataMap);
                $modelCategoryObject->addItems($categoryIds, $article);

                // Adding comments
                if($row['comment_count'] > 0) {
                    VSConverterLibrary::addComments($article, $row['ID']);
                }

                // Adding article path
                $modelPath->addPath($article);
                
                $modelArticle->end();

                VSAlert::setSuccess(
                    'Chuyển đổi bài viết <b>'.$article->getTitle().'</b>'
                );
                
                $convertedPost++;
            } catch (VSException $e) {
                VSAlert::setError($e->message());
                $modelArticle->back();
            }
        }

        VSAlert::setSuccess(VSString::format(
            'Chuyển đổi dữ liệu cho %d records thành công!',
            $convertedPost
        ));

        if ($convertedPost < $pageSize) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'News', 'Article'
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
