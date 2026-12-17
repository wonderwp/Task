<?php

namespace WonderWp\Component\Task\Traits;

trait HasLimitArg
{
    /**
     * Synopsis entry for --limit. WP-CLI hands the value over as a raw string: read it with parseLimitArg().
     */
    protected static function getLimitArgDefinition()
    {
        return [
            'name' => HasLimitInterface::LIMIT_ARG,
            'description' => 'Limit the number of items to process.',
            'type' => 'assoc',
            'optional' => true,
        ];
    }

    /**
     * --limit as a positive integer, null when absent. Any other value ("abc", "0", "-1") is refused:
     * a negative limit means "no limit" for get_posts()/WP_Query.
     */
    protected static function parseLimitArg(array $assocArgs): ?int
    {
        if (!array_key_exists(HasLimitInterface::LIMIT_ARG, $assocArgs)) {
            return null;
        }

        $limit = filter_var($assocArgs[HasLimitInterface::LIMIT_ARG], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($limit === false) {
            throw new \InvalidArgumentException(sprintf('--%s must be a positive integer.', HasLimitInterface::LIMIT_ARG));
        }

        return $limit;
    }
}

