<?php

if (!function_exists('getJsonReleaseFilePath')) {
    function getJsonReleaseFilePath()
    {
        return  ROOTPATH . "/release.json";
    }
}

if (!function_exists('getReleaseApp')) {
    function getReleaseApp($index = null)
    {
        $result = null;
        //get Release file json for App
        $fichier_cree =  getJsonReleaseFilePath();
        if (file_exists($fichier_cree)) {
            $contentfile = file_get_contents($fichier_cree);
            if ($contentfile !== FALSE) {
                $json_result = json_decode($contentfile, true);
                $result = $json_result;
                if (!is_null($index) && !empty($index) && is_array($json_result) && array_key_exists($index, $json_result)) {
                    $result = $json_result[$index];
                }
            }
        }
        return $result;
    }
}
