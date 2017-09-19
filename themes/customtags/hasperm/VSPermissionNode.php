<?php

class VSPermissionNode extends \Twig_Node
{

    public function __construct($params, $noPerm = null, $lineno = 0, $tag = null)
    {
        parent::__construct(array('params' => $params, 'noperm' => $noPerm), array(), $lineno, $tag);
    }

    public function compile(\Twig_Compiler $compiler)
    {
        $count = count($this->getNode('params'));

        $compiler
            ->addDebugInfo($this);

        for ($i = 0; ($i < $count); $i++) {
            // argument is not an expression (such as, a \Twig_Node_Textbody)
            // we should trick with output buffering to get a valid argument to pass
            // to the functionToCall() function.
            if (!($this->getNode('params')->getNode($i) instanceof \Twig_Node_Expression)) {
                $compiler
                    ->write('ob_start();')
                    ->raw(PHP_EOL);

                $compiler
                    ->subcompile($this->getNode('params')->getNode($i));

                $compiler
                    ->write('$_mytag[] = ob_get_clean();')
                    ->raw(PHP_EOL);
            } else {
                $compiler
                    ->write('$_mytag[] = ')
                    ->subcompile($this->getNode('params')->getNode($i))
                    ->raw(';')
                    ->raw(PHP_EOL);
            }
        }

        $compiler
            ->write('$_noperm = null;')
            ->raw(PHP_EOL);

        if ($this->hasNode('noperm') && null !== $this->getNode('noperm')) {
            $count = count($this->getNode('noperm'));
            $compiler
                ->write('ob_start();')
                ->raw(PHP_EOL);
            for ($i = 0; ($i < $count); $i++) {
                // argument is not an expression (such as, a \Twig_Node_Textbody)
                // we should trick with output buffering to get a valid argument to pass
                // to the functionToCall() function.
                if (!($this->getNode('noperm')->getNode($i) instanceof \Twig_Node_Expression)) {
                    $compiler
                        ->subcompile($this->getNode('noperm')->getNode($i))
                        ->raw(';')
                        ->raw(PHP_EOL);
                }
            }
            $compiler
                ->write('$_noperm[] = ob_get_clean();')
                ->raw(PHP_EOL);
        }

        $compiler
            ->write('call_user_func_array(')
            ->string('VSPermissionNode::display')
            ->raw(', array($_mytag, $_noperm));')
            ->raw(PHP_EOL);

        $compiler
            ->write('unset($_mytag);')
            ->write('unset($_noperm);')
            ->raw(PHP_EOL);
    }

    public static function display()
    {
        $params  = func_get_args();
        $hasPerm = VSArray::shift($params);
        $noPerm  = VSArray::shift($params);
        if (null !== $noPerm) {
            $noPermBody = VSArray::first($noPerm);
        }

        $body       = VSArray::shift($hasPerm);
        $hasPermTag = strpos($body, '<hasperm>');

        $admin    = VSAdmin::getInstance()->getAuthenticated();
        $language = VSLanguage::loadLanguage();

        $result  = true;
        $content = '';
        foreach ($hasPerm as $path) {
            if ($path == 'nolock') {
                continue;
            }

            // For permission mode
            if ($admin->mode() == 'permission') {
                // No need to do anything
                if ($path == 'nolock') {
                    break;
                }
                // Displaying lock
                $content .= '<a title="' . $language->t('global_add_permission', 'Thiết lập tính năng này vào phân quyền') .
                '" href="' . BASE_URL . BASE_ADMIN . '?vs=permission/add&path=' . $path . '&url=' . VSRequest::vs() . '"><i class="text-red fa fa-unlock-alt"></i></a> ';
                continue;
            }

            if (!$admin->hasPermission($path)) {
                $result = false;
                break;
            }
        }

        // If admin mode is permission, priority to process the followings
        if ($admin->mode() == 'permission') {
            // Empty if there is no lock
            if (in_array('nolock', $params)) {
                echo preg_replace("/<hasperm>(.*)<\/hasperm>/s", "", $body), PHP_EOL;
                return;
            }
            // Make sure admin has add permission
            if ($admin->hasPermission('permission/add')) {
                if ($hasPermTag !== false) {
                    echo preg_replace("/<hasperm>(.*)<\/hasperm>/s", $content, $body), PHP_EOL;
                } else {
                    echo $content;
                }

            }

            return; // Ignore the other process
        }

        // If user has permission output body
        if ($result === true) {
            $str = str_replace(array('<hasperm>', '</hasperm>'), '', $body);
            echo "{$str}", PHP_EOL;
            return;
        }

        if (isset($noPermBody)) {
            echo $noPermBody;
        }

    }

}
