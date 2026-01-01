<?php

namespace Drupal\iflc_misc\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Menu\MenuTreeParameters;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Menu\MenuLinkTreeInterface;
use Drupal\Core\Routing\RouteMatchInterface;

/**
 * Provides a 'Sidebar Menu' block.
 *
 * @Block(
 *   id = "sidebar_menu",
 *   admin_label = @Translation("Sidebar Menu"),
 *   category = @Translation("IFLC")
 * )
 */
class SidebarMenuBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * The menu link tree service.
   *
   * @var \Drupal\Core\Menu\MenuLinkTreeInterface
   */
  protected $menuTree;

  /**
   * The route match service.
   *
   * @var \Drupal\Core\Routing\RouteMatchInterface
   */
  protected $routeMatch;

  /**
   * Constructs a SidebarMenuBlock object.
   *
   * @param array $configuration
   *   A configuration array containing information about the plugin instance.
   * @param string $plugin_id
   *   The plugin_id for the plugin instance.
   * @param mixed $plugin_definition
   *   The plugin implementation definition.
   * @param \Drupal\Core\Menu\MenuLinkTreeInterface $menu_tree
   *   The menu link tree service.
   * @param \Drupal\Core\Routing\RouteMatchInterface $route_match
   *   The route match service.
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition, MenuLinkTreeInterface $menu_tree, RouteMatchInterface $route_match) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->menuTree = $menu_tree;
    $this->routeMatch = $route_match;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('menu.link_tree'),
      $container->get('current_route_match')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    // Get current route and determine if we should show the sidebar menu
    $current_path = \Drupal::service('path.current')->getPath();
    
    // Check visibility based on paths
    $visible_paths = [
      '/',
      '/contact',
      '/connect/podcast',
    ];
    
    $is_library_path = strpos($current_path, '/library/') === 0;
    $is_visible_path = in_array($current_path, $visible_paths);
    
    if (!$is_library_path && !$is_visible_path) {
      return [];
    }

    // Build sidebar menu based on current context
    return $this->buildSidebarMenu();
  }

  /**
   * Build the sidebar menu.
   */
  private function buildSidebarMenu() {
    $menu_item = $this->getMenuLinkInfo();
    
    if (!$menu_item) {
      return [];
    }

    $parameters = new MenuTreeParameters();
    $parameters->setMinDepth(2);
    $parameters->addCondition('p1', $menu_item['p1']);
    
    $tree = $this->menuTree->load($menu_item['menu_name'], $parameters);
    $manipulators = [
      ['callable' => 'menu.default_tree_manipulators:checkAccess'],
      ['callable' => 'menu.default_tree_manipulators:generateIndexAndSort'],
    ];
    $tree = $this->menuTree->transform($tree, $manipulators);
    
    return $this->menuTree->build($tree);
  }

  /**
   * Get menu link info for current page.
   */
  private function getMenuLinkInfo() {
    // This is a placeholder - you'll need to implement the logic
    // to find the current page's menu item information
    return NULL;
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheContexts() {
    return ['url.path', 'user.permissions'];
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheTags() {
    return ['config:system.menu.main'];
  }

}
