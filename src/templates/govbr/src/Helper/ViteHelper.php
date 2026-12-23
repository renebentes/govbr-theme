<?php

/**
 * GovBR Theme based on Brazilian Design System available on https://gov.br/ds
 * for Joomla! Content Management System.
 *
 * @package     Joomla.Templates
 * @subpackage  GovBR.Helper
 *
 * @author      Rene Bentes Pinto <renebentes@yahoo.com.br>
 * @copyright   Copyright (c) 2025 Rene Bentes Pinto. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE
 *
 * @since       __DEPLOY_VERSION__
 */

declare(strict_types=1);

namespace ReneBentes\Templates\GovBR\Site\Helper;

\defined('_JEXEC') or exit;

use Joomla\CMS\Document\HtmlDocument;
use Joomla\CMS\Factory;

/**
 * Helper to detect and load the Vite development environment.
 *
 * This class checks if the Vite development server is available
 * and injects the necessary scripts into the Joomla document when in dev mode.
 *
 * @since  __DEPLOY_VERSION__
 */
class ViteHelper
{
    /**
     * Vite host used in development mode.
     *
     * @since  __DEPLOY_VERSION__
     */
    protected const string VITE_HOST = 'http://localhost:5173';

    /**
     * Checks if the Vite development server is active in development mode.
     *
     * @return bool true if the Vite server is available, false otherwise
     *
     * @since  __DEPLOY_VERSION__
     */
    public static function isDev(): bool
    {
        $headers = @get_headers(self::VITE_HOST);

        return $headers !== false;
    }

    /**
     * Loads the Vite scripts into the HTML document.
     *
     * Inserts the Vite client scripts and the main template file
     * to enable hot reloading and local development.
     *
     * @since  __DEPLOY_VERSION__
     */
    public static function load(): void
    {
        /** @var HtmlDocument $doc */
        $doc = Factory::getApplication()->getDocument();
        $doc->addCustomTag(
            '<script type="module" src="' . self::VITE_HOST . '/@vite/client"></script>'
        );
        $doc->addCustomTag(
            '<script type="module" src="' . self::VITE_HOST . '/assets/js/template.js"></script>'
        );
    }
}
