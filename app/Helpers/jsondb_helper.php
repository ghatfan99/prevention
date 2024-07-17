<?php

if (!function_exists('getPhotoProfil')) {

    function getPhotoProfil($idprofil)
    {
        $pathsource = APPPATH . "/JsonDB/profil_db.php";;
        $output = (file_exists($pathsource)) ? file_get_contents($pathsource) : json_encode(array());
        //$json = json_decode($output);
        $json = json_decode($output, true);

        if ( is_array($json) && !empty($json) && array_key_exists($idprofil, $json)) {
            return $json[$idprofil]['image'];
        }

        return null;
    }
}

if (!function_exists('getAutorisationsProfil')) {

    function getAutorisationsProfil($idprofil)
    {
        $pathsource = APPPATH . "/JsonDB/profil_db.php";;
        $output = (file_exists($pathsource)) ? file_get_contents($pathsource) : json_encode(array());
        //$json = json_decode($output);
        $json = json_decode($output, true);

        if ( is_array($json) && !empty($json) && array_key_exists($idprofil, $json)) {
            return $json[$idprofil];
        }

        return null;
    }
}