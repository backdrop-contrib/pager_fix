<?php
/**
 * @file
 *
 * Hooks provided by Pager Fix module.
 */

/**
 * Alter the exclude_paths definition.
 */
function hook_pager_fix_exclude_paths_alter(array &$exclude_paths) {
  $exclude_paths[] = 'my-module/custom-path';
  $exclude_paths[] = 'my-module/custom-path/*';
}
