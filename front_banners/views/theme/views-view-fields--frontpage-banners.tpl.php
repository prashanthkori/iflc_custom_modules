<?php

/**
 * @file
 * Default simple view template to all the fields as a row.
 *
 * - $view: The view in use.
 * - $fields: an array of $field objects. Each one contains:
 *   - $field->content: The output of the field.
 *   - $field->raw: The raw data for the field, if it exists. This is NOT output safe.
 *   - $field->class: The safe class id to use.
 *   - $field->handler: The Views field handler object controlling this field. Do not use
 *     var_export to dump this object, as it can't handle the recursion.
 *   - $field->inline: Whether or not the field should be inline.
 *   - $field->inline_html: either div or span based on the above flag.
 *   - $field->wrapper_prefix: A complete wrapper containing the inline_html to use.
 *   - $field->wrapper_suffix: The closing tag for the wrapper.
 *   - $field->separator: an optional separator that may appear before a field.
 *   - $field->label: The wrap label text to use.
 *   - $field->label_html: The full HTML of the label to use including
 *     configured element type.
 * - $row: The raw result object from the query, with all data it fetched.
 *
 * @ingroup views_templates
 */
?>

<div style="background-image: url('<?php print $background_image; ?>')" class="frontpage-banners--banner" >
  <?php if (isset($link)) : ?>
  <a href="<?php print $link;?>">
  <?php endif; ?>
  <div class="frontpage-banners--text">
    <h4 class="frontpage-banner--caption-top">
    <?php if (isset($fields['frontpage_banner_top'])): ?>
      <span><?php print $fields['frontpage_banner_top']->content; ?></span>
    <?php endif; ?>
    </h4>

    <h1 class="frontpage-banner--caption-middle row">
    <?php if (isset($fields['frontpage_banner_middle'])): ?>
      <span><?php print $fields['frontpage_banner_middle']->content; ?></span>
    <?php endif; ?>
    </h1>

    <h4 class="frontpage-banner--caption-bottom">
    <?php if (isset($fields['frontpage_banner_bottom'])): ?>
      <span><?php print $fields['frontpage_banner_bottom']->content; ?></span>
    <?php endif; ?>
    </h4>
  </div>

  <?php if (isset($link)) : ?>
  </a>
  <?php endif; ?>
</div>
