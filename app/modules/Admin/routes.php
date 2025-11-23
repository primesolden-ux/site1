<?php
return [
    'admin' => 'Admin@AdminController@dashboard',
    'admin/products' => 'Admin@AdminProductsController@index',
    'admin/products/create' => 'Admin@AdminProductsController@create',
    'admin/products/edit/{id}' => 'Admin@AdminProductsController@edit',
    'admin/products/delete/{id}' => 'Admin@AdminProductsController@delete',
    'admin/orders' => 'Admin@AdminController@orders',
    'admin/categories' => 'Admin@AdminController@categories'
];
?>