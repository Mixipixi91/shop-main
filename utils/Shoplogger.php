<?php
class Shoplogger
{
    private static $instance = null;

    protected function __construct()
    {

        // Prevent direct instantiation
    }

    public static function GetInstance()
    {
        if (Shoplogger::$instance == null) {
            Shoplogger::$instance = require_once("utils/Logging.php");
        }
        return Shoplogger::$instance;
    }
}
;

?>