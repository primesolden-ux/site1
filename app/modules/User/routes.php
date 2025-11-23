<?php
return [
    'login' => 'User@UserController@login',
    'register' => 'User@UserController@register', 
    'logout' => 'User@UserController@logout',
    'profile' => 'User@UserController@profile',
    'profile/orders' => 'User@UserController@orders',
    'profile/orders/{id}' => 'User@UserController@orderDetail', // ЭТА СТРОКА ОБЯЗАТЕЛЬНА
    'profile/settings' => 'User@UserController@settings'
];
?>