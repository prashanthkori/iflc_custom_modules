<?php

/**
 * Implementation of hook_views_default_views().
 */
function iflc_employment_views_default_views()
{
    $viewsPath = drupal_get_path('module', 'iflc_employment'). '/views';
    $files = file_scan_directory($viewsPath, '/\.view$/');

    foreach ($files as $absolute => $file) {
        require $absolute;
        if (isset($view)) {
            $views[$file->name] = $view;
        }
    }

    return $views;
}
