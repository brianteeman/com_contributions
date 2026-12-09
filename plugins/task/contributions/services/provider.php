<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Task.contributions
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Plugin\Task\Contributions\Extension\Contributions;

return new class () implements ServiceProviderInterface {
    public function register(Container $container)
    {
        $container->set(
            PluginInterface::class,
            $container->lazy(Contributions::class, function (Container $container) {
                $plugin = new Contributions((array) PluginHelper::getPlugin('task', 'contributions'));
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            })
        );
    }
};
