<?php

class VSJSNode extends \Twig_Node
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
            ->string('VSJSNode::display')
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
        $source   = $params[0];
        $fileName = $params[1];

        if(VSSetting::s('seo_minify_js', 0)) {
            // Identify path
            switch($source) {
                case 'global':
                    $jsPath = VS_THEME_PATH . 'global'.DS.'js'.DS;
                break;

                case 'vendor':
                    $jsPath = VS_THEME_PATH . 'vendor'.DS;
                break;

                case 'assets':
                    $publicTheme = VSTheme::get();
                    $jsPath = VS_THEME_PATH . $publicTheme . DS.'assets'.DS;
                break;

                default:
                    $publicTheme = VSTheme::get();
                    $jsPath = VS_THEME_PATH . $publicTheme . DS.'assets'.DS.'js'.DS;
                break;
            }

            VSMinifyJS::add($jsPath.$fileName);
            return;
        }

        $jsURL = BASE_URL.'themes/';
        // Identify path
        switch($source) {
            case 'global':
                $jsURL .= 'global/js/';
            break;

            case 'vendor':
                $jsURL .= 'vendor/';
            break;

            case 'assets':
                $publicTheme = VSTheme::get();
                $jsURL .= $publicTheme.'/assets/';
            break;

            default:
                $publicTheme = VSTheme::get();
                $jsURL .= $publicTheme.'/assets/js/';
            break;
        }

        echo '<script src="'.$jsURL.$fileName.'"></script>';
    }
}
