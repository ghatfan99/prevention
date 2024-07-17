<?php

if (!function_exists('checkStringIsJsonArray')) {

    function checkStringIsJsonArray(&$string)
    {
        $string = trim($string);
        return (is_string($string) &&
            is_array(json_decode($string, true)) &&
            (json_last_error() == JSON_ERROR_NONE) &&
            $string[0] == '[' &&
            $string[(strlen($string) - 1)] == ']') ? true : false;
    }
}

if (!function_exists('convertStringInJsonArray')) {
    
    function &convertStringInJsonArray(&$string)
    {
        $string = '[' . $string . ']';
        return $string;
    }
}

if (!function_exists('encodeParam') && !function_exists('decodeParam')) {
    /**
     * encodeParam
     * 
     * Retourne la chaine encodé en hexadécimale du paramètre, concatené à un code de vérification si déja encodé.
     *
     * @param  mixed $string
     * @return mixed
     */
    function encodeParam($string)
    {
        if (!empty($string) && !is_array($string)) {
            //vérificaton si pas encore encodé alors encoder sinon retourner la chaine;
            $separator = getSeparator();
            $textcode = substr(strrchr($string, $separator), 1);
            $textcode_model = textcode_model();
            if (empty($textcode) || $textcode != $textcode_model) {
                $string_encoded = bin2hex($string) . $separator . $textcode_model;
            } else {
                $string_encoded = $string;
            }
        } else {
            $string_encoded = $string;
        }
        return $string_encoded;
    }

    /**
     * decodeParam
     * 
     * Retourne la chaine décodée précédament encodée par la fonction encodeParam($string)
     * Si la chaine à décoder respecte l'encodage de la fonction encodeParam() elle retournera la chaine décodée
     * Sinon elle retournera la chaine non décodée.
     *
     * @param  mixed $string
     * @return mixed
     */
    function decodeParam($string)
    {

        if (!empty($string) && !is_array($string)) {
            $separator = getSeparator();
            //$separator_and_textcode = strrchr($string, $separator);
            $textcode = substr(strrchr($string, $separator), 1);
            $tb_string = explode($separator, $string);
            $textcode_model = textcode_model();
            if (count($tb_string) == 2 && !empty($textcode) && $textcode == $textcode_model) {
                $string_decoded = hex2bin($tb_string[0]);
            } else {
                $string_decoded = $string;
            }
        } else {
            $string_decoded = $string;
        }
        return $string_decoded;
    }

    function textcode_model()
    {
        $textcode_model = md5($_SERVER['SERVER_ADDR'] . '_encoded');
        return $textcode_model;
    }

    function getSeparator()
    {
        return '-';
    }
}
