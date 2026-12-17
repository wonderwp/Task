<?php

namespace WonderWp\Component\Task\Service;

use WonderWp\Component\Task\Definition\CommandInterface;
use WonderWp\Component\Task\Definition\WpCliCommandInterface;
use WonderWp\Component\Task\Response\CommandRegistrationResponse;
use WonderWp\Component\Task\Response\CommandRegistrationResponseInterface;

class WpCliCommandService extends AbstractCommandService
{

    public function registerCommand(CommandInterface $command): CommandRegistrationResponseInterface
    {
        // Also reached by projects that call registerCommand() themselves: never touch \WP_CLI outside WP-CLI.
        if (!$command instanceof WpCliCommandInterface || !$this->isWpCliRun()) {
            return new CommandRegistrationResponse(500, CommandRegistrationResponseInterface::ERROR);
        }

        $registered = \WP_CLI::add_command($command::getName(), $command, $command::getArgsDefinition());

        $code = $registered ? 200 : 500;
        $msgKey = $registered ? CommandRegistrationResponseInterface::SUCCESS : CommandRegistrationResponseInterface::ERROR;

        return new CommandRegistrationResponse($code, $msgKey);
    }

    protected function autoloadFile(string $className, string $filePath): object
    {
        $instance = parent::autoloadFile($className, $filePath);

        if($instance instanceof WpCliCommandInterface){
            $this->registerCommand($instance);
        }

        return $instance;
    }

    /**
     * Discovery callback: only concrete command classes are built. Abstract bases, helpers and classes
     * whose constructor needs arguments are left alone (no new, no register()).
     */
    protected function resolveSuccessCallback(?callable $successCallback = null): callable
    {
        if ($successCallback !== null) {
            return $successCallback;
        }

        return function (string $className, string $filePath) {
            return $this->isAutoloadableCommand($className) ? $this->autoloadFile($className, $filePath) : null;
        };
    }

    protected function isAutoloadableCommand(string $className): bool
    {
        if (!is_subclass_of($className, WpCliCommandInterface::class)) {
            return false;
        }

        $reflection  = new \ReflectionClass($className);
        $constructor = $reflection->getConstructor();

        return $reflection->isInstantiable()
            && ($constructor === null || $constructor->getNumberOfRequiredParameters() === 0);
    }
}
