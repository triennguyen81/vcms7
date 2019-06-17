<?php
/**
 * Class VSPermissionTokenParser
 * @category Module
 * @package CustomTag
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, CustomTag 1.0, Permission 1.0
 */

class VSPermissionTokenParser extends Twig_TokenParser
{
    private $__openTag  = "hasperm";
    private $__closeTag = "endperm";

    public function parse(\Twig_Token $token)
    {
        $lineno = $token->getLine();

        $stream = $this->parser->getStream();

        // recovers all inline parameters close to your tag name
        $params = array_merge(array(), $this->getInlineParams($token));
        $body = $this->parser->subparse(array($this, 'decidePermFork'));

        $noPerm   = null;
        $continue = true;
        while ($continue) {
            // I like to put a switch here, in case you need to add middle tags, such
            // as: {% mytag %}, {% nextmytag %}, {% endmytag %}.
            $tag = $stream->next()->getValue();

            switch ($tag) {
                case 'noperm':
                    $stream->expect(Twig_Token::BLOCK_END_TYPE);
                    $noPerm = $this->parser->subparse(array($this, 'decideEndTag'));
                    break;
                case $this->__closeTag:
                    $continue = false;
                    break;
                default:
                    throw new \Twig_Error_Syntax(sprintf('Unexpected end of template. Twig was looking for the following tags "' . $this->__closeTag . '" to close the "' . $this->__openTag . '" block started at line %d)', $lineno), -1);
            }

            // you want $body at the beginning of your arguments
            // $params[] = $content;

            // if your endmytag can also contains params, you can uncomment this line:
            // $params = array_merge($params, $this->getInlineParams($token));
            // and comment this one:
        }

        $stream->expect(\Twig_Token::BLOCK_END_TYPE);

        array_unshift($params, $body);

        return new VSPermissionNode(new \Twig_Node($params), $noPerm, $lineno, $this->getTag());
    }

    /**
     * Recovers all tag parameters until we find a BLOCK_END_TYPE ( %} )
     *
     * @param \Twig_Token $token
     * @return array
     */
    protected function getInlineParams(\Twig_Token $token)
    {
        $stream = $this->parser->getStream();
        $params = array();
        while (!$stream->test(\Twig_Token::BLOCK_END_TYPE)) {
            $params[] = $this->parser->getExpressionParser()->parseExpression();
        }

        $stream->expect(\Twig_Token::BLOCK_END_TYPE);

        return $params;
    }

    /**
     * Callback called at each tag name when subparsing, must return
     * true when the expected end tag is reached.
     *
     * @param \Twig_Token $token
     * @return bool
     */
    public function decidePermFork(\Twig_Token $token)
    {
        return $token->test(array($this->__closeTag, 'noperm' ));
    }

    /**
     * Callback called at each tag name when subparsing, must return
     * true when the expected end tag is reached.
     *
     * @param \Twig_Token $token
     * @return bool
     */
    public function decideEndTag(\Twig_Token $token)
    {
        return $token->test(array($this->__closeTag));
    }

    /**
     * Your tag name: if the parsed tag match the one you put here, your parse()
     * method will be called.
     *
     * @return string
     */
    public function getTag()
    {
        return $this->__openTag;
    }

    public function __construct()
    {
    }
}
