<?php
/**
 * Site assets — drop your logo file into /images/ using the filename below.
 * Supported formats: PNG, JPG, SVG, or WebP (PNG/SVG with transparent background recommended).
 */
define('SITE_LOGO', 'images/Logo.png');
define('SITE_LOGO_ALT', 'SAAOL Heart Center Bangladesh');

function site_logo_path(): ?string
{
    $fullPath = dirname(__DIR__) . '/' . SITE_LOGO;
    return file_exists($fullPath) ? SITE_LOGO : null;
}
