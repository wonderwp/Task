<?php

declare(strict_types=1);

namespace {
    if (!function_exists('add_action')) {
        function add_action($hook, $callback, $priority = 10, $accepted_args = 1): bool
        {
            $GLOBALS['wwp_test_actions'][$hook][] = compact('callback', 'priority', 'accepted_args');

            return true;
        }
    }
}
