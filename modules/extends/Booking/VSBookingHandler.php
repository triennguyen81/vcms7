<?php
/**
 * Class VSBookingHandler
 * @category Module
 * @package Booking
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Booking 1.0
 */

class VSBookingHandler {
    private static $__instance = null;

    private $__bookings = [];
    private $__bookingsByTime = [];

    public function isBookedAt(VSDateTime $time) {
        if(isset($this->__bookingsByTime[$time->format(VSDateTime::DB_DATETIME)])) return true;

        return false;
    }

    public static function add($bookings = array()) {
        $handler = self::getInstance();

        $handler->__bookings += $bookings;

        foreach($bookings as $booking) {
            $handler->__bookingsByTime[$booking->date()->format(VSDateTime::DB_DATETIME)] = $booking;
        }

        return $handler;
    }

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    private function __construct()
    {}
}
