<?php


/**
 * Theme the form element, add the error, when one occurred.
 */
function theme_inline_form_error($variables) {
  $output = '';

  // Add in the error if set.
  if (isset($variables['element']['#error']) && $variables['element']['#error']) {
    $errors = '';
    foreach ($variables['element']['#error'] as $error) {
      $errors .= '<small class="error '. $error['class'] . '">' .
        $error['message'] . '</small>';
    }
    $output = $variables['element']['#children'] . $errors;
  }

  return $output;
}
