<?php 

    function base_url()
    {
        $base_url = isset($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off' ? 'https' : 'http';
        $base_url .= '://' . $_SERVER['HTTP_HOST'];
        return $base_url;
    }

    define('SUB_FOLDER', "/new_pr");
    define('BASE_PATH',dirname(__DIR__));
    define('BASE_DIR',__DIR__);
    // define('MGMT_URL', BASE_DIR.'/management');
    define('RESOURCES_URL', base_url() . SUB_FOLDER . '/resources/');
    define('SITE_URL', base_url() . SUB_FOLDER);
    define('BASE_URL', 'http://localhost/new_pr');
    define('MGMT_URL', BASE_URL . '/management');
    define('AUTH_URL',BASE_URL . '/auth');
    define('HOST','localhost');
    define('DB_NAME','inventory_db');
    define('USER','root');
    define('ENCRYPTION_KEY', "K&I^N&G)I(T*W)3K4EY*&BBA");


?>

