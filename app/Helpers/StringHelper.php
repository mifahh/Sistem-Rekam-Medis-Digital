<?php

namespace App\Helpers;

class StringHelper
{
    public static function toCamelCase($string)
    {
        $string = strtolower($string);
        $string = ucwords($string);
        $string = str_replace(' ', '', $string);
        return lcfirst($string);
    }

    public static function toSnakeCase($string)
    {
        $string = preg_replace('/[A-Z]/', '_$0', $string);
        return strtolower(trim($string, '_'));
    }

    public static function toKebabCase($string)
    {
        $string = preg_replace('/[A-Z]/', '-$0', $string);
        return strtolower(trim($string, '-'));
    }

    public static function toTitleCase($string)
    {
        return ucwords(strtolower($string));
    }

    public static function toUpperCase($string)
    {
        return strtoupper($string);
    }

    public static function toLowerCase($string)
    {
        return strtolower($string);
    }

    public static function sentenceCase($string)
    {
        return ucfirst(strtolower($string));
    }
}
