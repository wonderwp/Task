<?php

namespace WonderWp\Component\Task\Traits;

trait HasFocusArg
{
    /**
     * Synopsis entry for --focus. WP-CLI hands the value over as a raw comma-separated string:
     * read it with parseFocusArg().
     */
    protected static function getFocusArgDefinition(?string $description = null)
    {
        $defaultDescription = 'Comma-separated list of reference IDs to focus on.';

        return [
            'name' => HasFocusInterface::FOCUS_ARG,
            'description' => $description ?? $defaultDescription,
            'type' => 'assoc',
            'optional' => true,
        ];
    }

    /**
     * --focus as a list of trimmed, non-empty strings, null when absent. The values are still raw
     * command-line data: cast or validate them (absint(), allowlist) before any query, path or output.
     */
    protected static function parseFocusArg(array $assocArgs): ?array
    {
        if (!isset($assocArgs[HasFocusInterface::FOCUS_ARG])) {
            return null;
        }

        return array_values(array_filter(
            array_map('trim', explode(',', (string) $assocArgs[HasFocusInterface::FOCUS_ARG])),
            static fn (string $item) => $item !== ''
        ));
    }
}

