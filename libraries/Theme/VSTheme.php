<?php

class VSTheme {
    public static function get() {
        if(VSGoogleAmp::isValid()) return VSGoogleAmp::getTheme();

        if(defined('VS_VCMS') && VSModule::publicCheck('Landingpage')) {
            $modelLandingPage = VSModel::load('Landingpage');
            $landingPage = $modelLandingPage->getByDomain(VSRequest::server('HTTP_HOST'));
            if(null !== $landingPage) {
                return $landingPage->getTheme();
            }
        }

        return VSSetting::s('global_public_theme', 'public');
    }
}
