<?php

if (!function_exists('getRandomHash')) {
    function getRandomHash($nbr = 5, $type = 'alphanumerique')
    {
        if (strtolower($type) == strtolower('alpha')) {
            $chaine = 'abcdefghijklmnopqrstuvwxyz';
        } elseif (strtolower($type) == strtolower('numerique')) {
            $chaine = '0123456789';
        } else {
            $chaine = 'abcdefghijklmnopqrstuvwxyz0123456789';
        }

        $min = 0;
        $max = strlen($chaine) - 1;
        $hash = '';
        for ($i = 0; $i < $nbr; $i++) {
            $index = random_int($min, $max);
            $hash .= $chaine[$index];
        }

        return $hash;
    }
}

if (!function_exists('getRandomColorHex')) {
    function getRandomColorHex()
    {
        $chaine = 'ABCDEF0123456789';
        $min = 0;
        $max = strlen($chaine) - 1;
        $hash = '';
        for ($i = 0; $i < 6; $i++) {
            $index = random_int($min, $max);
            $hash .= $chaine[$index];
        }
        return '#' . $hash;
    }
}
