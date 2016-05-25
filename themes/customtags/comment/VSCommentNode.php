<?php

class VSCommentNode extends \Twig_Node
{

    public function __construct($name, $value, $line, $tag = null)
    {
        parent::__construct(array('value'=> $value), array('name' => $name), $line, $tag);
    }

    public function compile(Twig_Compiler $compiler)
    {
        $compiler
            ->addDebugInfo($this);
        $compiler
                ->write('$_mytag[] = "'.$this->getAttribute('name')->getNode(0).'"')
                ->raw(';')
                ->raw(PHP_EOL);
        $compiler
            ->write('$_mytag[] = ')
            ->subcompile($this->getNode('value'))
            ->raw(';')
            ->raw(PHP_EOL);
        $compiler
            ->write('call_user_func_array(')
            ->string('VSCommentNode::display')
            ->raw(', $_mytag);')
            ->raw(PHP_EOL);

        $compiler
            ->write('unset($_mytag);')
            ->raw(PHP_EOL);
    }

    public static function display()
    {
        $params = func_get_args();
        // Get parameters
        $key = $params[0];
        $value = $params[1];
        // Get tags
        $commentModel = VSModel::getInstance()->load("Comment");

        // Current comments of object
        $comments = $commentModel->getComments($key,$value);
        $view = VSView::getInstance();
        echo $view->render('Comment/comments',array(
            'list'=>$comments,
            'objectType' => $key,
            'itemId' => $value
        ),false);
    }
}
