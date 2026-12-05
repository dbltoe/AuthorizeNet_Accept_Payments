<?php
/**
 * Authorize.Net Accept.js Payments -- table constant (admin).
 *
 * @package  AuthorizeNetAccept
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

if (!defined('TABLE_AUTHORIZENET_ACCEPT')) {
    define('TABLE_AUTHORIZENET_ACCEPT', DB_PREFIX . 'authorizenet_accept');
}
