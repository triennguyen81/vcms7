<?php
/**
 * Class VSSeoQuotation
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSSeoQuotation {
    /**
     * USD Exchange rate
     * @var integer
     */
    const USD = 25000;
    /**
     * Minimum price.
     * @var integer
     */
    const MIN_PRICE = 2500000;

    /**
     * Calculate price with current position.
     * @param  integer $price    - Price at top 10.
     * @param  integer $position - Current position to calculate price.
     * @return float
     */
    public static function calculatePositionPrice($price = 0, $position = 300) {
        if($position < 10) return 0;
        if($position == 300) return $price;

        $positionDifferentRate = sqrt(1-(300-$position)/290);
        $positionPrice = floor($price*$positionDifferentRate/100000)*100000;

        return $positionPrice;
    }

    /**
     * Calculate top 10 price.
     * @param  array  $data
     * @return float
     */
    public static function calculatePrice($data = array()) {
        $words = explode(" ", trim($data['keyword']));
        $shortedDifficulty = 8-count($words);

        $volume = (intval($data['volume']) < 1)?1:$data['volume'];
        $sixMonthGoogleCost = $volume*$data['cpc']*0.03*6;
        // 25,000 is the usd exchange rate
        $price = intval(
            sqrt((1+$shortedDifficulty*0.02)*$sixMonthGoogleCost*(1+sqrt($data['difficulty'])*2)/40)*self::USD
        );

        // if($price < 2500000) $price = $price*$data['difficulty']*0.15;
        // if($price < 2500000) $price = $price*4*(1+$data['difficulty']/100);
        // if($price < 1500000) $price = $price*1.5;
        //
        $price = ceil($price/500000)*500000;
        if($price < self::MIN_PRICE) $price = self::MIN_PRICE;

        return $price;
    }
}
