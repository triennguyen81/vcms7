<?php
/**
 * Class VSRemoveWPMore
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSRemoveWPMoreConverter implements VSCustomToolInterface {
    private function __parse($content = '') {
        $content = VSHTML::clean($content, true);
        $content = VSString::replace($content, '<p></p>');

        return $content;
    }

    public function run(VSController $controller) {
        $page = intval($controller->request->get('page'));
        if($page < 1) $page = 1;

        // Converting articles custom field to attributes
        $modelArticle = VSModel::load('Article');
        $modelArticle->virtualFilter = false;

        $limit = 50;
        $articles = $modelArticle->getAll(array(
            // 'module' => 'workshops',
            'limit' => $limit,
            'paging' => true
        ));

        if(empty($articles)) VSRedirect::to('converter');

        $count = 0;
        foreach($articles as $article) {
            if(!VSString::has($article->getContent(), 'class="wp-')) continue;

            $content = $this->__parse($article->getContent());
            $modelArticle->updateField($article->getId(), 'content', $content);
            $count++;
        }

        VSAlert::setSuccess('Converted '.$count.' rows successfully!');
        $controller->view->render('Converter/result', array(
            'page' => $page
        ));
    }
}
