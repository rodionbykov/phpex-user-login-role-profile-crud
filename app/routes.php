<?php

return [
    '/' => 'Home@index',
    'users' => 'User@index',
    'user/create' => 'User@create',
    'user/(\d+)' => 'User@show',
    'user/(\d+)/edit' => 'User@edit',

    // Authentication
    'signup' => 'Account@signup',
    'signin' => 'Account@signin',
    'signout' => 'Account@signout',
    'account' => 'Account@index',
    'account/edit' => 'Account@edit',
];