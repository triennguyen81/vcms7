<?php
/**
 * Class VSTaginputTokenParser
 * @category CustomTag
 * @package TagInput
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS GroupGroup
 * @version 1.0
 */
class VSTaginputTokenParser extends Twig_TokenParser
{
    private $__openTag = "taginput";

    public function parse(\Twig_Token $token)
    {
        $lineno = $token->getLine();

        $parser = $this->parser;
        $stream = $parser->getStream();

        $name = $stream->expect(Twig_Token::NAME_TYPE)->getValue();
        $stream->expect(Twig_Token::OPERATOR_TYPE, '=');
        $value = $parser->getExpressionParser()->parseExpression();
        $stream->expect(Twig_Token::BLOCK_END_TYPE);

        return new VSTaginputNode(new \Twig_Node(array($name)), $value, $token->getLine(), $this->getTag());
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
