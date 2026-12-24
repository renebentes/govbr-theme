<?php

/**
 * GovBR Theme based on Brazilian Design System available on https://gov.br/ds
 * for Joomla! Content Management System.
 *
 * @package     Joomla.Plugin
 * @subpackage  Console.GovBR
 *
 * @author      Rene Bentes Pinto <renebentes@yahoo.com.br>
 * @copyright   Copyright (c) 2026 Rene Bentes Pinto. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE
 *
 * @since       __DEPLOY_VERSION__
 */

declare(strict_types=1);

namespace ReneBentes\Plugin\Console\GovBR;

use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Installer\InstallerScriptTrait;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Extension;
use Joomla\Database\DatabaseInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

/*
 * Service provider for the GovBR plugin installer script.
 *
 * This service provider enables the GovBR plugin after installation,
 * ensuring that it is immediately available for use in the Joomla! console.
 */

return new class implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            InstallerScriptInterface::class,
            new class($container->get(AdministratorApplication::class), $container->get(DatabaseInterface::class)) implements InstallerScriptInterface {
                use InstallerScriptTrait {
                    InstallerScriptTrait::preflight as iScriptTraitPreflight;
                    InstallerScriptTrait::postflight as iScriptTraitPostflight;
                }

                public function __construct(
                    private AdministratorApplication $app,
                    private  DatabaseInterface $db
                ) {
                    $this->minimumPhp    = '8.3';
                    $this->minimumJoomla = '6.1.0';
                    $this->app           = $app;
                    $this->db            = $db;
                }

                public function install(InstallerAdapter $parent): bool
                {
                    return true;
                }

                public function update(InstallerAdapter $parent): bool
                {
                    return true;
                }

                public function uninstall(InstallerAdapter $parent): bool
                {
                    return true;
                }

                public function preflight(string $type, InstallerAdapter $parent): bool
                {
                    $this->iScriptTraitPreflight($type, $parent);

                    if (!$this->checkTemplateExists()) {
                        $this->app->enqueueMessage(Text::_('PLG_CONSOLE_GOVBR_INSTALLATION_TEMPLATE_NOT_FOUND'), 'error');

                        return false;
                    }

                    return true;
                }

                public function postflight(string $type, InstallerAdapter $parent): bool
                {
                    $this->iScriptTraitPostflight($type, $parent);

                    if (\in_array(
                        $parent->getRoute(),
                        ['discover_install', 'install', 'update'],
                        true
                    )) {
                        $this->enablePlugin($parent->extension);
                    }

                    return true;
                }

                /**
                 * Checks if the required template exists.
                 *
                 * @return bool
                 *
                 * @since __DEPLOY_VERSION__
                 */
                private function checkTemplateExists(): bool
                {
                    $query = $this->db->getQuery(true)
                        ->select($this->db->quoteName('template'))
                        ->from($this->db->quoteName('#__template_styles'))
                        ->where($this->db->quoteName('template') . ' = ' . $this->db->quote('govbr'));

                    return (bool) $this->db->setQuery($query)->loadResult();
                }

                /**
                 * Publishes the plugin after an installation. So, the plugin
                 * will be used by console immediately just after the installation.
                 *
                 * @param Extension $extension
                 * @return void
                 *
                 * @since __DEPLOY_VERSION__
                 */
                private function enablePlugin(Extension $extension): void
                {
                    if ($extension->enabled === 1) {
                        $this->app->enqueueMessage(Text::_('PLG_CONSOLE_GOVBR_INSTALLATION_ALREADY_ENABLED'), 'warning');

                        return;
                    }

                    $extension->enabled = 1;
                    if (!$extension->store()) {
                        $this->app->enqueueMessage(Text::_('PLG_CONSOLE_GOVBR_INSTALLATION_ENABLE_FAILED'), 'error');
                    }

                    $this->app->enqueueMessage(Text::_('PLG_CONSOLE_GOVBR_INSTALLATION_ENABLE_SUCCESS'), 'success');
                }
            }
        );
    }
};
