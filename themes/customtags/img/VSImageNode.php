<?php
/**
 * Class VSImageNode
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net> (edited by asmking)
 */

class VSImageNode extends \Twig_Node
{

    public function __construct($name, $line, $tag = null)
    {
        parent::__construct(array(), array('name' => $name), $line, $tag);
    }

    public function compile(Twig_Compiler $compiler)
    {
        // Writing key value
        $compiler
            ->addDebugInfo($this)
            ->write('$_mytag[] = "' . $this->getAttribute('name') . '"')
            ->raw(';')
            ->raw(PHP_EOL);

        // Calling display
        $compiler
            ->write('call_user_func_array(')
            ->string('VSImageNode::display')
            ->raw(', $_mytag);')
            ->raw(PHP_EOL);

        $compiler
            ->write('unset($_mytag);')
            ->raw(PHP_EOL);
    }

    public static function display()
    {
        $params = func_get_args();
        $key    = $params[0];

        VSSetting::getInstance()->s($key);
        $settingId = VSSetting::getInstance()->getIdByKey($key);
    }
}
