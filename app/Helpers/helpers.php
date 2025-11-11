<?php

use Illuminate\Support\Facades\Route;

function isActiveRoute($routeName)
{
    return Route::currentRouteName() == $routeName;
}
