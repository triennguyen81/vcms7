<?php
/**
 * Class VSEventTokenParser
 * @category Module
 * @package CustomTag
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Event 1.1
 */

class VSEventTokenParser extends Twig_TokenParser
{
    private $__openTag = "event";
    private $__closeTag = "endevent";

    public function parse(\Twig_Token $token)
    {
        $lineno = $token->getLine();
        // recovers all inline parameters close to your tag name
        $params = array_merge(array (), $this->getInlineParams($token));

        return new VSEventNode(new \Twig_Node($params), $token->getLine(), $this->getTag());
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
       $params = array ();
       while (!$stream->test(\Twig_Token::BLOCK_END_TYPE))
       {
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
    public function decideEndTag(\Twig_Token $token)
    {
       return $token->test(array ($this->__closeTag));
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
