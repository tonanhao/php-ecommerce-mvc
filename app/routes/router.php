<?php
// Định nghĩa các route cho sản phẩm
$router->get('/DA_ADMIN_TEST/san-pham', 'ProductController@index');
$router->get('/DA_ADMIN_TEST/san-pham/danh-muc/{id}', 'ProductController@byCategory');
$router->get('/DA_ADMIN_TEST/san-pham/chi-tiet/{id}', 'ProductController@detail');
$router->get('/DA_ADMIN_TEST/san-pham/tim-kiem', 'ProductController@search');

// API routes for AJAX operations
$router->post('/DA_ADMIN_TEST/api/products/filter', 'ProductController@filter');
$router->post('/DA_ADMIN_TEST/api/cart/add', 'CartController@add');
$router->post('/DA_ADMIN_TEST/api/wishlist/toggle', 'WishlistController@toggle');
?>