<?php
/**
 * Class VSConverterDB
 * Using for mysqli connect, VCMS 5.x sometimes get different charset.
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Converter 1.0
 */
class VSConverterDB {
    private $__connection = null;

    public function __construct() {
        $this->__connectDB();
    }

    public function __destruct() {
        $this->__closeDB();
    }

    public function query($sql = '') {
        $result = $this->__connection->query($sql);

        $data = array();
        if ($result->num_rows > 0) {
            // output data of each row
            while($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }

        return $data;
    }

    private function __closeDB() {
        $this->__connection->close();
    }

    private function __connectDB() {
        $config     = VSConfig::getInstance();
        $host       = $config->getDatabase('host', 'backend');
        $database   = $config->getDatabase('database', 'backend');
        $username   = $config->getDatabase('username', 'backend');
        $password   = $config->getDatabase('password', 'backend');

        // Create connection
        $conn = new mysqli($host, $username, $password, $database);
        // Check connection
        if ($conn->connect_error) {
            VSAlert::setError(
                'Kết nối database thất bại'
            );

            VSRedirect::to('converter');
        }

        $conn->query("SET NAMES 'latin1'");
        $conn->query("SET CHARACTER SET latin1");
        $conn->query("SET CHARACTER_SET_CONNECTION=latin1");
        $conn->query("SET SQL_MODE = ''");

        $this->__connection = $conn;
    }
}
