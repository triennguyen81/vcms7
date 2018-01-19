<?php
/**
 * Class VSGoogleAmp
 * @category Module
 * @package Google
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Google 1.0
 */

// require_once VS_VENDOR_PATH.'event'.DS.'src'.DS.'ListenerAcceptorInterface.php';
// require_once VS_VENDOR_PATH.'event'.DS.'src'.DS.'EmitterInterface.php';
// require_once VS_VENDOR_PATH.'event'.DS.'src'.DS.'ListenerInterface.php';
// require_once VS_VENDOR_PATH.'event'.DS.'src'.DS.'CallbackListener.php';
// require_once VS_VENDOR_PATH.'event'.DS.'src'.DS.'Emitter.php';
// require_once VS_VENDOR_PATH.'event'.DS.'src'.DS.'EventInterface.php';
// require_once VS_VENDOR_PATH.'event'.DS.'src'.DS.'AbstractEvent.php';
// require_once VS_VENDOR_PATH.'event'.DS.'src'.DS.'Event.php';
// require_once VS_VENDOR_PATH.'html-to-amp'.DS.'src'.DS.'AmpConverter.php';
// require_once VS_VENDOR_PATH.'html-to-amp'.DS.'src'.DS.'Environment.php';
// require_once VS_VENDOR_PATH.'html-to-amp'.DS.'src'.DS.'ElementInterface.php';
// require_once VS_VENDOR_PATH.'html-to-amp'.DS.'src'.DS.'Element.php';
// require_once VS_VENDOR_PATH.'html-to-amp'.DS.'src'.DS.'Converter'.DS.'ConverterInterface.php';
// require_once VS_VENDOR_PATH.'html-to-amp'.DS.'src'.DS.'Converter'.DS.'ImageConverter.php';
//
// use Predmond\HtmlToAmp\{Environment,AmpConverter};

require_once VS_VENDOR_PATH.'QueryPath/src/qp.php';
require_once VS_VENDOR_PATH.'html5-php'.DS.'src'.DS.'HTML5.php';
require_once VS_VENDOR_PATH.'html5-php'.DS.'src'.DS.'HTML5'.DS.'Elements.php';
require_once VS_VENDOR_PATH.'html5-php'.DS.'src'.DS.'HTML5'.DS.'Entities.php';
require_once VS_VENDOR_PATH.'html5-php'.DS.'src'.DS.'HTML5'.DS.'Parser'.DS.'InputStream.php';
require_once VS_VENDOR_PATH.'html5-php'.DS.'src'.DS.'HTML5'.DS.'Parser'.DS.'StringInputStream.php';
require_once VS_VENDOR_PATH.'html5-php'.DS.'src'.DS.'HTML5'.DS.'Parser'.DS.'UTF8Utils.php';
require_once VS_VENDOR_PATH.'html5-php'.DS.'src'.DS.'HTML5'.DS.'Parser'.DS.'EventHandler.php';
require_once VS_VENDOR_PATH.'html5-php'.DS.'src'.DS.'HTML5'.DS.'Parser'.DS.'DOMTreeBuilder.php';
require_once VS_VENDOR_PATH.'html5-php'.DS.'src'.DS.'HTML5'.DS.'Parser'.DS.'Scanner.php';
require_once VS_VENDOR_PATH.'html5-php'.DS.'src'.DS.'HTML5'.DS.'Parser'.DS.'TreeBuildingRules.php';
require_once VS_VENDOR_PATH.'html5-php'.DS.'src'.DS.'HTML5'.DS.'Parser'.DS.'Tokenizer.php';
require_once VS_VENDOR_PATH.'html5-php'.DS.'src'.DS.'HTML5'.DS.'Parser'.DS.'CharacterReference.php';
require_once VS_VENDOR_PATH.'html5-php'.DS.'src'.DS.'HTML5'.DS.'Serializer'.DS.'RulesInterface.php';
require_once VS_VENDOR_PATH.'html5-php'.DS.'src'.DS.'HTML5'.DS.'Serializer'.DS.'OutputRules.php';
require_once VS_VENDOR_PATH.'html5-php'.DS.'src'.DS.'HTML5'.DS.'Serializer'.DS.'Traverser.php';

require_once VS_VENDOR_PATH.'fast-image-size'.DS.'lib'.DS.'FastImageSize.php';
require_once VS_VENDOR_PATH.'fast-image-size'.DS.'lib'.DS.'Type'.DS.'TypeInterface.php';
require_once VS_VENDOR_PATH.'fast-image-size'.DS.'lib'.DS.'Type'.DS.'TypeBase.php';
require_once VS_VENDOR_PATH.'fast-image-size'.DS.'lib'.DS.'Type'.DS.'TypePng.php';
require_once VS_VENDOR_PATH.'fast-image-size'.DS.'lib'.DS.'Type'.DS.'TypeGif.php';
require_once VS_VENDOR_PATH.'fast-image-size'.DS.'lib'.DS.'Type'.DS.'TypeJpeg.php';
require_once VS_VENDOR_PATH.'fast-image-size'.DS.'lib'.DS.'Type'.DS.'TypeJp2.php';
require_once VS_VENDOR_PATH.'fast-image-size'.DS.'lib'.DS.'Type'.DS.'TypePsd.php';
require_once VS_VENDOR_PATH.'fast-image-size'.DS.'lib'.DS.'Type'.DS.'TypeBmp.php';
require_once VS_VENDOR_PATH.'fast-image-size'.DS.'lib'.DS.'Type'.DS.'TypeTif.php';
require_once VS_VENDOR_PATH.'fast-image-size'.DS.'lib'.DS.'Type'.DS.'TypeWbmp.php';
require_once VS_VENDOR_PATH.'fast-image-size'.DS.'lib'.DS.'Type'.DS.'TypeIff.php';
require_once VS_VENDOR_PATH.'fast-image-size'.DS.'lib'.DS.'Type'.DS.'TypeIco.php';
require_once VS_VENDOR_PATH.'fast-image-size'.DS.'lib'.DS.'Type'.DS.'TypeWebp.php';

require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Spec'.DS.'validator-generated.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'AMP.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'Scope.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'ParsedValidatorRules.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'ParsedTagSpec.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'ParsedAttrSpec.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'ParsedUrlSpec.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'ParsedAttrTriggerSpec.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'TagSpecDispatch.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'SValidationResult.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'GroupedValidationResult.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'Context.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'Phase.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'CdataMatcher.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'ChildTagMatcher.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'CssLengthAndUnit.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'ParsedUrlSpecAttrErrorAdapter.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'SValidationError.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'RenderValidationResult.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Validate'.DS.'GroupedValidationError.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Utility'.DS.'AMPHTML5.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Utility'.DS.'AMPDOMTreeBuilder.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Utility'.DS.'AMPTokenizer.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Utility'.DS.'ParseUrl.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Utility'.DS.'ActionTakenLine.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Utility'.DS.'ActionTakenType.php';

require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'BasePass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'PreliminaryPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'ImgTagTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'IframeTagTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'IframeSoundCloudTagTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'BaseFacebookPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'IframeFacebookTagTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'IframeVimeoTagTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'IframeVineTagTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'IframeDailymotionTagTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'IframeYouTubeTagTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'InstagramTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'PinterestTagTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'FacebookNonIframeTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'ObjectYouTubeTagTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'ObjectVimeoTagTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'ObjectVideoTagTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'StandardScanPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'TwitterTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'AudioTagTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'VideoTagTransformPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'StandardFixPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'AmpImgFixPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'StandardFixPassTwo.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'MinimumValidFixPass.php';
require_once VS_VENDOR_PATH.'amp-library'.DS.'src'.DS.'Pass'.DS.'StatisticsPass.php';

use Lullabot\AMP\AMP;
use Lullabot\AMP\Validate\Scope;

class VSGoogleAmp {
    public static function convertHTML($html = '') {
        $converter = new AMP();
        $converter->loadHtml($html);
        return $converter->convertToAmpHtml();
    }
    /**
     * Get AMP theme.
     * @return string - Name of folder contain AMP theme.
     */
    public static function getTheme() {
        return VSSetting::s('google_amp_theme','amp');
    }

    /**
     * Retrieve AMP host.
     * @return string - AMP host name (or domain)
     */
    public static function host() {
        return empty(VSSetting::s('google_amp_domain'))?VSRequest::host():VSSetting::s('google_amp_domain');
    }

    /**
     * Check if AMP is enabled. This may use for non AMP domain to define AMP URL.
     * @return boolean
     */
    public static function isEnabled() {
        return !empty(VSSetting::s('google_amp_enabled', 0));
    }

    /**
     * Check if application is valid running AMP, it also can check if site is running AMP Application.
     * @return boolean
     */
    public static function isValid() {
        $host = VSRequest::host();
        $ampHost = VSSetting::s('google_amp_domain');

        if(empty(VSSetting::s('google_amp_enabled', 0))
        || empty($ampHost) || $host != $ampHost) return false;

        return true;
    }
}
