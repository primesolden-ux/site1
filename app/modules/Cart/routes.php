<?php
return [
    'cart' => 'Cart@CartController@index',
    'cart/add' => 'Cart@CartController@add',
    'cart/remove/{id}' => 'Cart@CartController@remove',
    'cart/update' => 'Cart@CartController@update',
    'checkout' => 'Cart@CartController@checkout',
    'order/create' => 'Cart@CartController@createOrder',
    'order/success' => 'Cart@CartController@orderSuccess'
];
?>