<?php

class VSCriticalNode extends \Twig_Node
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
            ->string('VSCriticalNode::display')
            ->raw(', $_mytag);')
            ->raw(PHP_EOL);

        $compiler
            ->write('unset($_mytag);')
            ->raw(PHP_EOL);
    }

    private static function __getFileName() {
        $moduleName = VSRequest::vs(0);
        if(empty($moduleName)) $moduleName = 'home';

        $actionName = VSRequest::vs(1);
        if($actionName == 'index') $actionName = '';

        return $moduleName.(empty($actionName)?'':'.'.$actionName);
    }

    private static function __displayCriticalCSS()
    {
        $publicTheme = VSTheme::get();
        $cssPath     = VS_THEME_PATH . $publicTheme . DS . 'assets' . DS . 'css' . DS . 'critical' . DS;

        $cssFilePath = $cssPath.self::__getFileName().'.css';

        VSCSS::addCritical($cssFilePath);
        VSCSS::displayCritical();
    }

    public static function display()
    {
        $params = func_get_args();
        // Get parameters
        $name = $params[0];
        $type = $params[1];

        switch ($type) {
            case 'css':
                VSCSS::init();
                if (!VSCSS::isDisplayCritical()) {
                    return;
                }

                self::__displayCriticalCSS();

                break;

            case 'script':
                if (!VSSetting::s('seo_display_critical_script', 0)) {
                    return;
                }

                self::__displayCriticalJS($file);

                break;
        }
    }
}
