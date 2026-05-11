<?php

function error($field)
{
    return isset($_SESSION["error"][$field]) ? $_SESSION["error"][$field] : "";
}

function old($field)
{
    return isset($_SESSION["old"][$field]) ? $_SESSION["old"][$field] : "";
}

function escape($data)
{
    return stripslashes(trim(htmlspecialchars($data)));
}

function slugify($str)
{
    // replace non letter or digits by -
    $str = preg_replace('~[^\pL\d]+~u', '-', $str);
    // transliterate
    $str = iconv('utf-8', 'us-ascii//TRANSLIT', $str);
    // remove unwanted characters
    $str = preg_replace('~[^-\w]+~', '', $str);
    // trim
    $str = trim($str, '-');
    // remove duplicate -
    $str = preg_replace('~-+~', '-', $str);
    // lowercase
    $str = strtolower($str);
    if (empty($str)) {
        return 'n-a';
    }
    return $str;
}

function generateUUID($length = 20, $prefix = '')
{
    if ($length == 20) {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        $uuid = vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    } else {
        $uuid = substr(bin2hex(random_bytes(ceil($length / 2))), 0, $length);
    }
    return $prefix . $uuid;
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user']);
}
