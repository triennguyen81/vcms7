<?php
/**
 * Class VSPageConverter
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4, Converter 1.0
 */

require_once __DIR__.DS.'VSConverterLibrary'.PHP_EXT;

class VSPageConverter extends VSModelBackend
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

    /**
     * Run method to convert data for Page module.
     */
    public function run()
    {
        $page = intval(VSRequest::get('page'));

        $pageSize    = 30;
        $startRow    = $pageSize * ($page - 1);
        if($startRow < 0) $startRow = 0;

        $DB        = new VSConverterDB();
        $sourceSql = 'SELECT p.* FROM ' . $this->_sourceTableName . ' p
            WHERE p.post_content !="" AND post_parent=0 AND post_type="page"
            ORDER BY ' . 'ID LIMIT ' . $startRow . ',' . $pageSize;
        $data = $DB->query($sourceSql);
        $DB   = null; // Close connection

        if (empty($data)) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'Page', 'Page'
            ));

            VSRedirect::to('converter/convert');
        }
        // ddd($data);
        $modelArticle        = VSModel::load('Article');
        $modelPath = VSModel::load('Path');
        $modelComment = VSModel::load('Comment');
        $convertedPage = 0;
        foreach ($data as $row) {
            // Begining transaction
            

            $publishedAt = VSDateTime::createFromFormat(VSDateTime::DB_DATETIME, $row['post_date']);
            $dataArticle = [
                'virtual'    => 'Page',
                'title'      => $row['post_title'],
                'slug'       => $row['post_name'],
                'intro'      => VSString::safeTruncate(strip_tags($row['post_content']),512),
                'content'    => $row['post_content'],
                'status'     => 1,
                'author_id'  => 1,
                'publish'    => true,
                'start_date' => $publishedAt->format('d/m/Y'),
                'hour'       => $publishedAt->format('H'),
                'minute'   => $publishedAt->format('i'),
                'lang'       => 'vi',
                'author_profile_id' => 1
            ];

            try {
                $modelArticle->start();
                $articleId = $modelArticle->add($dataArticle);
                $article = $modelArticle->getItem($articleId);
                // Adding article path
                $modelPath->addPath($article);

                VSConverterLibrary::addComments($article, $row['ID']);
                // Commit transaction
                $modelArticle->end();
                
                VSAlert::setSuccess(VSString::format(
                    'Trang <b>%s</b> đã được chuyển đổi thành công', $article->getTitle()
                ));

            } catch (VSException $e) {
                VSAlert::setError($e->message());
                // Back transaction
                $modelArticle->back();
                continue;
            }

            $convertedPage++;
        }

        VSAlert::setSuccess(VSString::format(
            '<b>Chuyển đổi dữ liệu cho %d records thành công!</b>',
            $convertedPage
        ));

        if($convertedPage < $pageSize) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'Page','Page'
            ));

            VSRedirect::to('converter/convert');
        }

        $view = VSView::getInstance();
        $view->render('Converter/result', [
            'page' => $page,
        ]);
    }
}
