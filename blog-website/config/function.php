<?php

/**
 * Safely escape text for HTML output.
 */
function sanitize($data)
{
    return htmlspecialchars(
        (string) $data,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}


/**
 * Redirect to a URL.
 *
 * Only use this with trusted application URLs.
 */
function redirect($url)
{
    header("Location: " . $url);
    exit();
}


/**
 * Shorten text without breaking UTF-8 characters.
 */
function shortenText($text, $length = 150)
{
    $text = (string) $text;

    if (mb_strlen($text, 'UTF-8') <= $length) {
        return $text;
    }

    return mb_substr(
        $text,
        0,
        $length,
        'UTF-8'
    ) . "...";
}


/**
 * Format a database date.
 */
function formatDate($date)
{
    $timestamp = strtotime($date);

    if ($timestamp === false) {
        return '';
    }

    return date(
        "d M Y",
        $timestamp
    );
}

?>
