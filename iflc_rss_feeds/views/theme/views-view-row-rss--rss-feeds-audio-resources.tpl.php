<?php

/**
 * @file
 * Default view template to display a item in an RSS feed.
 *
 * @ingroup views_templates
 */
?>
<?php foreach ($items as $item) : ?>
  <item>
    <title><?php print $item['title']; ?></title>
    <link><?php print $item['link']; ?></link>
    <description><?php print $item['description']; ?></description>
    <itunes:summary><?php print $item['itunes_summary']; ?></itunes:summary>
    <?php print $item['item_elements']; ?>
  </item>
<?php endforeach; ?>
