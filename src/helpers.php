<?php

function old($key, $default = '') {
    return $_POST[$key] ?? $default;
}
function redirect($url) {
    header("Location: $url");
    exit;
}
