<?php

// Laravel bootstrap cache file
// Ensures all classes including Str are available

if (!defined("__DIR__")) {
    define("__DIR__", dirname(__FILE__));
}

// Charge l'autoloader Composer complet
require __DIR__."/../vendor/autoload.php";

// Vérifier et charger Str si nécessaire
if (!function_exists("Str")) {
    // S'assurer que la classe Str est chargée
    $str = new Illuminate\Support\Str;
}