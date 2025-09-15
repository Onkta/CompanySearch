<?php
    if(session_status() !== PHP_SESSION_ACTIVE) session_start();

    require GetLanguageFile();

    function GetLanguageFile()
    {
        $lang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
        $acceptLang = [ 'de', 'en']; 
        $lang = in_array($lang, $acceptLang) ? $lang : 'en';

        $_SESSION['lang'] = $_SESSION['lang'] ?? $lang;
        $_SESSION['lang'] = $_GET['lang'] ?? $_SESSION['lang'];
        
        return "Languages/" . $_SESSION['lang'] . ".php";
    }

    function __($str)
    {
        global $lang;

        if (!empty($lang[$str])) {
            return $lang[$str];
        }

        return $str;
    }

