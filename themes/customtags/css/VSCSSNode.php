<?php

class VSCSSNode extends \Twig_Node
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
            ->string('VSCSSNode::display')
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

        VSCSS::init();
        if(VSCSS::isMinified()) {
            // Identify path
            switch($source) {
                case 'global':
                    $cssPath = VS_THEME_PATH . 'global'.DS.'css'.DS;
                break;

                case 'vendor':
                    $cssPath = VS_THEME_PATH . 'vendor'.DS;
                break;

                case 'assets':
                    $publicTheme = VSTheme::get();
                    $cssPath = VS_THEME_PATH . $publicTheme . DS.'assets'.DS;
                break;

                default:
                    $publicTheme = VSTheme::get();
                    $cssPath = VS_THEME_PATH . $publicTheme . DS.'assets'.DS.'css'.DS;
                break;
            }

            VSCSS::add($cssPath.$fileName);
            return;
        }

        $cssURL = BASE_URL.'themes/';
        // Identify path
        switch($source) {
            case 'global':
                $cssURL .= 'global/css/';
            break;

            case 'vendor':
                $cssURL .= 'vendor/';
            break;

            case 'assets':
                $publicTheme = VSTheme::get();
                $cssURL .= $publicTheme.'/assets/';
            break;

            default:
                $publicTheme = VSTheme::get();
                $cssURL .= $publicTheme.'/assets/css/';
            break;
        }

        echo '<link href="'.$cssURL.$fileName.'" rel="stylesheet" />';
    }
}
