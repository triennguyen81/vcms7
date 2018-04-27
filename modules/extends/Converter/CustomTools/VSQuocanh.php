<?php

class VSQuocanhConverter implements VSCustomToolInterface {
    public function run($controller) {
        $page = intval($controller->request->get('page'));
        if($page < 1) $page = 1;

        // Converting articles custom field to attributes
        $modelArticle = VSModel::load("Article");
        $modelArticle->virtualFilter = false;

        $limit = 50;
        $articles = $modelArticle->getAll(array(
            'module' => 'workshops',
            'limit' => $limit,
            'paging' => true
        ));

        if(empty($articles)) VSRedirect::to("importer");

        $modelAttribute = VSModel::load("Attribute");
        $modelAttributeGroup = VSModel::load($modelAttribute, "Group");
        foreach($articles as $article) {
            $modelAttributeGroup->addObject(1, $article);
            $attributeValues[1] = $article->getStart();
            $attributeValues[2] = $article->getEnd();
            $attributeValues[3] = $article->getPlace();
            $attributeValues[4] = $article->getLink();

            $modelAttribute->addObjectValues($article, null, $attributeValues);
        }

        $controller->setMessage("Converted ".$limit." rows successfully!");
        $controller->view->render('Importer/result', array(
            'page' => $page
        ));
    }
}
