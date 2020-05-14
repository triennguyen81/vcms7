<?php
/**
 * Class VSLinkConverter
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4, Converter 1.0
 */

// require_once __DIR__.DS.'VSConverterLibrary'.PHP_EXT;

class VSLinkConverter extends VSModelBackend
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

    private function __inputDomain() {
        VSAlert::setInfo('Vui lòng nhập đường dẫn gốc cần chuyển đổi internal link.');
        
        $view = VSView::getInstance();
        $view->render('Converter/domain');
    }

    /**
     * Run method to convert data for Page module.
     */
    public function run()
    {
        $page = intval(VSRequest::get('page'));
        if(empty($page)) $page = 1;

        if(empty(VSRequest::get('domain'))) {
            $this->__inputDomain();
            return;
        }
        
        $pageSize    = 30;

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
                'Link', 'Link'
            ));

            VSRedirect::to('converter/convert');
        }

        $articleCount = 0;
        $convertedArtile = 0;
        foreach ($articles as $article) {
            $articleCount++;
            
            $hasParsing = false;
            $dom = VSHTML::domLoad($article->getContent());
            foreach($dom->getElementsByTag('a') as $tag) {
                if(VSString::has($tag->href,'uploads/files/')) continue;
                if(!VSString::has($tag->href,VSRequest::get('domain'))) continue;

                $link = VSString::getLast($tag->href);
                $slug = VSString::removeLast($link);
                $linkedArticle = $modelArticle->getBySlug($slug);
                if(null === $linkedArticle) continue;
                
                $tag->setAttribute('href', $linkedArticle->getItemSlug());

                $hasParsing = true;
                // ddd($link,$linkedArticle,$article, $tag->href);
            }

            if(!$hasParsing) {
                VSAlert::setWarning('Bài viết <b>'.$article->getTitle().'</b> không có link để chuyển đổi.');
                continue;
            }

            $article->setContent($dom->__toString());

            try {
                $modelArticle->start();
                $modelArticle->edit($article->getId(), $article->toArray());
                $modelArticle->end();

                VSAlert::setSuccess(VSString::format(
                    'Bài viết <b>%s</b> đã được chỉnh sửa internal link thành công', $article->getTitle()
                ));

            } catch (VSException $e) {
                VSAlert::setError($e->message());
                // Back transaction
                $modelArticle->back();
                continue;
            }
        }

        VSAlert::setSuccess(VSString::format(
            '<b>Chuyển đổi dữ liệu cho %d records thành công!</b>',
            $articleCount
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
            'strParam' => '&domain='.VSRequest::get('domain')
        ]);
    }
}
