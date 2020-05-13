<?php
/**
 * Class VSUrlConverter
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4, Converter 1.0
 */

// require_once __DIR__.DS.'VSConverterLibrary'.PHP_EXT;

class VSUrlConverter extends VSModelBackend
{
    const TABLE_PREFIX          = 'vcms_';
    protected $_sourceTableName = self::TABLE_PREFIX . 'files_';

    public $modelFile = null;
    public $modelFolder = null;

    public function __construct()
    {
        parent::__construct();

        // Loading neccessary model
        $this->modelFile = VSModel::load('File');
        $this->modelFolder = VSModel::load($this->modelFile, 'Folder');

        $this->run();
    }

    /**
     * Run method to convert data for Page module.
     */
    public function run()
    {
        $page = intval(VSRequest::get('page'));
        if(empty($page)) $page = 1;

        $pageSize    = 20;

        $modelPath = VSModel::load('Path');
        $modelArticle = VSModel::load('Article');
        $articles = $modelArticle->getAll([
            'module' => 'Article',
            'paging' => true,
            'limit' => $pageSize,
            'sort' => ['id' => 'DESC']
        ]);

        if (empty($articles)) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'Url', 'Path'
            ));

            VSRedirect::to('converter/convert');
        }

        $articleCount = 0;
        $convertedArtile = 0;
        foreach ($articles as $article) {
            $articleCount++;
            
            $dataPath = [
                'real' => 'article/detail/'.$article->getId(),
                'alias' => $article->publishedAt()->format('Y/m/').$article->getSlug(),
                'redirect' => VSPath::REDIRECT
            ];

            try {
                $modelPath->start();
                $modelPath->add($dataPath);
                $modelPath->end();

                VSAlert::setSuccess(VSString::format(
                    'Bài viết <b>%s</b> đã được thêm đường dẫn chuyển hướng thành công', $article->getTitle()
                ));

            } catch (VSException $e) {
                VSAlert::setError($e->message());
                // Back transaction
                $modelPath->back();
                continue;
            }
        }

        VSAlert::setSuccess(VSString::format(
            '<b>Chuyển đổi dữ liệu cho %d records thành công!</b>',
            $convertedArticle
        ));

        if($articleCount < $pageSize) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'Url','Path'
            ));

            VSRedirect::to('converter/convert');
        }

        $view = VSView::getInstance();
        $view->render('Converter/result', [
            'page' => $page,
        ]);
    }
}
