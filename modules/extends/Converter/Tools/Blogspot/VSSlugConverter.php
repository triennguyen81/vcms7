<?php
/**
 * Class VSSlugConverter
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4, Converter 1.0
 */

class VSSlugConverter extends VSModelBackend
{
    public function __construct()
    {
        parent::__construct();
        $this->run();
    }

    private function __upload()
    {
        VSAlert::setInfo('Vui lòng upload file export từ Blogspot trước khi thực hiện convert.');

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

        if (empty($page)) {
            $this->__upload();
            return;
        }
        
        $modelArticle = VSModel::load('Article');
        $modelPath = VSModel::load('Path');

        // require_once __DIR__.DS.'VSBlogspotModel'.PHP_EXT;
        // $modelBlog = VSBlogspotModel::getInstance();
        // if($page == 1) {
        $directory = VS_UPLOAD_FILE_PATH . 'Convert'.DS;
        $content = file_get_contents($directory.VSRequest::get('file'));
        preg_match_all('/<entry><id>tag:blogger.com,1999:blog-[0-9]+.(post|page)(.*?)<\/id>(.*?)<\/entry>/', $content, $entryMatches);
        foreach($entryMatches[0] as $entryMatch) {
            preg_match_all('/<published>(.*?)<\/published>(.*?)<category(.*?)\/><title type=\'text\'>(.*?)<\/title><content type=\'html\'>(.*?)<\/content>(.*?)(<link rel=\'alternate\' type=\'text\/html\' href=\'(.*?)\'[^>]+>)/', $entryMatch, $matches);
            // Ignoring comment
            if(VSString::has($matches[3][0],'kind#comment')) continue;

            $moduleName = 'Article';
            if(VSString::has($matches[3][0],'kind#page')) $moduleName = 'Page';
            
            $link = VSString::getLast($matches[8][0]);
            $slug = VSString::removeLast($link);
            $article = $modelArticle->getByTitle($matches[4][0]);
            if(null === $article) {
                VSAlert::setWarning('Không tồn tại bài viết <b>'.$matches[4][0].'</b> để chuyển đổi!');
                continue;
            }

            if($article->getSlug() == $slug) {
                VSAlert::setWarning('Slug bài viết <b>'.$article->getTitle().'</b> đã đúng, quá trình chuyển đổi bỏ qua.');
                continue;
            }

            try {
                $modelArticle->start();
                $modelArticle->updateField($article->getId(), 'slug', $slug);
                
                $updatedArticle = clone $article;
                $updatedArticle->setId($article->getId());
                $updatedArticle->setSlug($slug);

                $modelPath->editPath($article, $updatedArticle);
                $modelArticle->end();

                VSAlert::setSuccess('Cập nhật slug cho bài viết <b>'.$article->getTitle().'</b> thành công.');
            }
            catch(VSException $e) {
                VSAlert::setError($e->message());
                $modelArticle->back();
            }
        }
        // }

    
        VSAlert::setSuccess(VSString::format(
            'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
            'Post', 'Article'
        ));

        VSRedirect::to('converter/convert');
    }
}
