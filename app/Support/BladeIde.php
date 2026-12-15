<?php

if (! function_exists('__blade_extends')) {
    function __blade_extends(mixed ...$_arguments): void
    {
        unset($_arguments);
    }
}

if (! function_exists('__blade_render')) {
    function __blade_render(mixed ...$_arguments): void
    {
        unset($_arguments);
    }
}
