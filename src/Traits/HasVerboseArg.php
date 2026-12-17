<?php

namespace WonderWp\Component\Task\Traits;

trait HasVerboseArg
{
    /**
     * Synopsis entry for --verbose. A command run from cron or CI often has its output end up in a
     * log: do not print secrets or personal data under --verbose.
     */
    protected static function getVerboseArgDefinition()
    {
        return [
            'name' => HasVerboseInterface::VERBOSE_ARG,
            'description' => 'If set, the command will show detailed output including item details.',
            'type' => 'flag',
            'optional' => true,
        ];
    }
}

