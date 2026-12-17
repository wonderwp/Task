<?php

namespace WonderWp\Component\Task\Service;

use WonderWp\Component\Service\AbstractService;
use WonderWp\Component\Service\Traits\HasAutoloadingCapabilities;
use WonderWp\Component\Task\Traits\HasCommandAutoloader;

abstract class AbstractCommandService extends AbstractService implements CommandServiceInterface
{
    use HasAutoloadingCapabilities, HasCommandAutoloader {
        HasCommandAutoloader::resolveDiscoveryPaths insteadof HasAutoloadingCapabilities;
    }
    public function register()
    {
        // Commands only exist under WP-CLI: never scan, include or build them on web, REST, ajax or cron requests.
        if (!$this->isWpCliRun()) {
            return;
        }

        add_action('init', function () {
            $this->autoload();
        }, 9);
    }

    /**
     * True only inside a WP-CLI run. The WP_CLI class alone proves nothing: Composer's classmap
     * makes it loadable on any request as soon as wp-cli/wp-cli is installed.
     */
    protected function isWpCliRun(): bool
    {
        return defined('WP_CLI') && WP_CLI;
    }
}
