<?php
$script = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"]);
$basePath = dirname($script);

if (basename($basePath) === "admin") {
    $basePath = dirname($basePath);
}

define("BASE_URL", rtrim($basePath, "/"));
define("PROJECT_ROOT", dirname(__DIR__));

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}