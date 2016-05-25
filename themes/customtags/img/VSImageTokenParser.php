<?php
/**
 * Class VSImageTokenParser
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net> (edited by asmking)
 */

class VSImageTokenParser extends Twig_TokenParser
{
    private $__openTag = "img";

    public function parse(\Twig_Token $token)
    {
        $parser = $this->parser;
        $stream = $parser->getStream();

        if ($stream->test(Twig_Token::NAME_TYPE)) {
            $name = $stream->expect(Twig_Token::NAME_TYPE)->getValue();
        }

        $stream->expect(Twig_Token::BLOCK_END_TYPE);

        return new VSImageNode($name, $token->getLine(), $this->getTag());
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
