<?php

declare(strict_types=1);

// Lightweight stand-ins for the framework classes the package depends on but
// does not ship, so the unit suite stays isolated from wonderwp/service and
// wonderwp/plugin-skeleton (same approach as customposttype's stub file).

namespace WonderWp\Component\PluginSkeleton {
    if (!interface_exists(ManagerInterface::class, false)) {
        interface ManagerInterface
        {
            public function getConfig($index = null, $default = null);
        }
    }

    if (!interface_exists(ManagerAwareInterface::class, false)) {
        interface ManagerAwareInterface
        {
            public function getManager(): ManagerInterface;

            public function setManager(ManagerInterface $manager): static;
        }
    }

    if (!trait_exists(ManagerAwareTrait::class, false)) {
        trait ManagerAwareTrait
        {
            protected $manager;

            public function getManager(): ManagerInterface
            {
                return $this->manager;
            }

            public function setManager(ManagerInterface $manager): static
            {
                $this->manager = $manager;

                return $this;
            }
        }
    }
}

namespace WonderWp\Component\PluginSkeleton\Service {
    if (!interface_exists(RegistrableInterface::class, false)) {
        interface RegistrableInterface
        {
            public function register();
        }
    }
}

namespace WonderWp\Component\Service {
    if (!interface_exists(ServiceInterface::class, false)) {
        interface ServiceInterface
        {
            const COMMAND_SERVICE_NAME = 'command';
        }
    }

    if (!class_exists(AbstractService::class, false)) {
        abstract class AbstractService implements ServiceInterface, \WonderWp\Component\PluginSkeleton\ManagerAwareInterface
        {
            use \WonderWp\Component\PluginSkeleton\ManagerAwareTrait;

            public function __construct($manager = null)
            {
                $this->manager = $manager;
            }
        }
    }
}

namespace WonderWp\Component\Service\Traits {
    if (!trait_exists(HasAutoloadingCapabilities::class, false)) {
        // Only the surface AbstractCommandService/WpCliCommandService actually call in these
        // tests: the real discovery engine (ServicesAutoloaderService) is never exercised here.
        trait HasAutoloadingCapabilities
        {
            public function autoload(array $classNameFromFiles = [], array $discoveryPaths = [], ?callable $successCallback = null, array $excludedClasses = []): array
            {
                return $classNameFromFiles;
            }

            protected function resolveClassNameFromFiles(array $classNameFromFiles): array
            {
                return $classNameFromFiles;
            }

            protected function resolveDiscoveryPaths(array $discoveryPaths): array
            {
                return $discoveryPaths;
            }

            protected function resolveSuccessCallback(?callable $successCallback = null): callable
            {
                return $successCallback ?? function (string $className, string $filePath) {
                    return $this->autoloadFile($className, $filePath);
                };
            }

            protected function resolveExcludedClasses(array $excludedClasses): array
            {
                return $excludedClasses;
            }

            protected function autoloadFile(string $className, string $filePath): object
            {
                return new $className();
            }
        }
    }
}
