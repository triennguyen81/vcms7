<?php

class VSJSOutputNode extends \Twig_Node
{

    public function __construct($name, $value, $line, $tag = null)
    {
        parent::__construct(array('value' => $value), array('name' => $name), $line, $tag);
    }

    public function compile(Twig_Compiler $compiler)
    {
        $compiler
            ->addDebugInfo($this);
        $compiler
            ->write('$_mytag[] = "' . $this->getAttribute('name')->getNode(0) . '"')
            ->raw(';')
            ->raw(PHP_EOL);
        $compiler
            ->write('$_mytag[] = ')
            ->subcompile($this->getNode('value'))
            ->raw(';')
            ->raw(PHP_EOL);
        $compiler
            ->write('call_user_func_array(')
            ->string('VSJSOutputNode::display')
            ->raw(', $_mytag);')
            ->raw(PHP_EOL);

        $compiler
            ->write('unset($_mytag);')
            ->raw(PHP_EOL);
    }

    public static function display()
    {
        if(!VSSetting::s('seo_minify_js', 0)) return;
        
        $params = func_get_args();
        // Get parameters
        $key   = $params[0];
        $value = $params[1];

        $cachePath = VS_CACHE_PATH . 'javascripts' . DS;
        if (!VSDir::exists($cachePath)) {
            VSDir::create($cachePath);
        }

        $cacheFilePath = $cachePath.$value;
        $cacheURL = 'cache/javascripts/'.$value;

        VSMinifyJS::createFile($cacheFilePath);

        echo '<script type="text/javascript" src="'.$cacheURL.'"></script>';
    }
}
