<?php

class VSCSSOutputNode extends \Twig_Node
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
            ->string('VSCSSOutputNode::display')
            ->raw(', $_mytag);')
            ->raw(PHP_EOL);

        $compiler
            ->write('unset($_mytag);')
            ->raw(PHP_EOL);
    }

    public static function display()
    {
        if(!VSCSS::isMinified()) return;

        $params = func_get_args();
        // Get parameters
        $key   = $params[0];
        $value = $params[1];

        $cachePath = VS_CACHE_PATH . 'css' . DS;
        if (!VSDir::exists($cachePath)) {
            VSDir::create($cachePath);
        }

        $cacheFilePath = $cachePath.$value;
        $cacheURL = 'cache/css/'.$value;

        VSCSS::createFile($cacheFilePath);

        if(!VSCSS::isDisplayCritical()) {
            echo '<link href="'.$cacheURL.'" rel="stylesheet" />';
            return;
        }

        if(VSCSS::isDisplayCritical() && VSSetting::s('seo_hide_css_minify', 0)) return;

        echo "
<script>var cb = function() {
var l = document.createElement('link'); l.rel = 'stylesheet';
l.href = '".$cacheURL."';
var h = document.getElementsByTagName('head')[0]; h.parentNode.insertBefore(l, h);
};
var raf = requestAnimationFrame || mozRequestAnimationFrame ||
webkitRequestAnimationFrame || msRequestAnimationFrame;
if (raf) raf(cb);
else window.addEventListener('load', cb);</script>
        ";
    }
}
