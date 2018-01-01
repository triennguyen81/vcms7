<?php
/**
 * Class VSGoogleMap
 * @category Library
 * @package Google
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSGoogleMap
{
    public static function getPositionByAddress($address = '')
    {
        if (empty($address)) {
            throw new VSException(__METHOD__ . ' - Address is empty to get position');
        }

        try {
            $coordinates = @file_get_contents('http://maps.googleapis.com/maps/api/geocode/json?address=' . urlencode($address) . '&sensor=true');

            $data = VSJson::decode($coordinates);
            if (false === $coordinates || $data['status'] !== 'OK') {
                return false;
            }

            $dataLocation = VSArray::first($data['results'])['geometry']['location'];

            return VSGoogleMapPosition::create($dataLocation['lat'], $dataLocation['lng']);
        } catch (Exception $e) {
            return false;
        }
    }

    public static function calculateDistance(VSGoogleMapPosition $from, VSGoogleMapPosition $to)
    {
        return VSGoogleMapDistance::create($from, $to);
    }
}
