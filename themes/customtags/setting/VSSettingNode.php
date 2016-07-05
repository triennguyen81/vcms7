<?php
/**
 * Class VSSettingNode
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net> (edited by asmking)
 */

class VSSettingNode extends \Twig_Node
{

    public function __construct($name, $value, $line, $tag = null)
    {
        parent::__construct(array('value' => $value), array('name' => $name), $line, $tag);
    }

    public function compile(Twig_Compiler $compiler)
    {
        // Writing key value
        $compiler
            ->addDebugInfo($this)
            ->write('$_mytag[] = "' . $this->getAttribute('name') . '"')
            ->raw(';')
            ->raw(PHP_EOL);

        // Writing text value
        if (!empty($this->getNode('value'))) {
            $compiler
                ->write('$_mytag[] = ')
                ->subcompile($this->getNode('value'))
                ->raw(';')
                ->raw(PHP_EOL);
        }

        // Calling display
        $compiler
            ->write('call_user_func_array(')
            ->string('VSSettingNode::display')
            ->raw(', $_mytag);')
            ->raw(PHP_EOL);

        $compiler
            ->write('unset($_mytag);')
            ->raw(PHP_EOL);
    }

    public static function display()
    {
        $params = func_get_args();
        $key    = array_shift($params);
        $value  = array_shift($params);

        echo VSSetting::getInstance()->s($key, $value);
    }
}
