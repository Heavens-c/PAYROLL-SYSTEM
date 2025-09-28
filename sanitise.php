<?php
function sanitise($str) {
    $str = trim($str);
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}


?>