<?php

if (!function_exists('toast_success')) {
    function toast_success($message)
    {
        session()->flash('messages', [[
            'type' => 'success',
            'text' => $message,
        ]]);
    }
}

if (!function_exists('toast_error')) {
    function toast_error($message)
    {
        session()->flash('messages', [[
            'type' => 'error',
            'text' => $message,
        ]]);
    }
}

if (!function_exists('toast_info')) {
    function toast_info($message)
    {
        session()->flash('messages', [[
            'type' => 'info',
            'text' => $message,
        ]]);
    }
}
