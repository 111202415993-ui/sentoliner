<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/login', 'Auth::login');
$routes->post('/authenticate', 'Auth::authenticate');

$routes->get('/register', 'Auth::register');
$routes->post('/register/save', 'Auth::saveRegister');

$routes->get('/logout', 'Auth::logout');

$routes->get('/', 'Home::index');

$routes->group(
'admin',
['filter'=>['auth','admin']],
function($routes){

    $routes->get(
    'dashboard',
    'Admin\Dashboard::index'
    );

});

$routes->group(
'user',
['filter'=>['auth']],
function($routes){

    $routes->get(
    'dashboard',
    'User\Dashboard::index'
    );

});

$routes->group('',[
'filter'=>['auth','admin']
],function($routes){

    $routes->get('/category','Category::index');

    $routes->get('/category/create','Category::create');

    $routes->post('/category/store','Category::store');

    $routes->get('/category/edit/(:num)',
        'Category::edit/$1');

    $routes->post('/category/update/(:num)',
        'Category::update/$1');

    $routes->get('/category/delete/(:num)',
        'Category::delete/$1');

      
});

$routes->post('/culinary/geocode', 'Culinary::geocode'); 

$routes->group('', [
    'filter' => ['auth', 'admin']
], function ($routes) {

    $routes->get('/tag', 'Tag::index');

    $routes->get('/tag/create', 'Tag::create');

    $routes->post('/tag/store', 'Tag::store');

    $routes->get('/tag/edit/(:num)', 'Tag::edit/$1');

    $routes->post('/tag/update/(:num)', 'Tag::update/$1');

    $routes->get('/tag/delete/(:num)', 'Tag::delete/$1');
});

$routes->group('',[
'filter'=>['auth']
],function($routes){

    $routes->get(
        '/culinary',
        'Culinary::index'
    );

    $routes->get(
        '/culinary/create',
        'Culinary::create'
    );

    $routes->post(
        '/culinary/store',
        'Culinary::store'
    );

});

$routes->get(
'/culinary/approve/(:num)',
'Culinary::approve/$1'
);

$routes->get(
'/culinary/detail/(:num)',
'Culinary::detail/$1'
);

$routes->post(
    '/review/store',
    'Review::store',
    ['filter' => 'auth']
);

$routes->post(
    'favorite/store',
    'Favorite::store'
);

$routes->get(
    'favorite/delete/(:num)',
    'Favorite::delete/$1'
);

$routes->get(
    'favorite',
    'Favorite::index'
);

$routes->get(
    'culinary/approve/(:num)',
    'Culinary::approve/$1'
);

$routes->get(
    'culinary/reject/(:num)',
    'Culinary::reject/$1'
);

$routes->get(
    'api/culinary',
    'Api\CulinaryApi::index'
);

$routes->get(
    'api/culinary/(:num)',
    'Api\CulinaryApi::detail/$1'
);

$routes->get(
    'api/category',
    'Api\CategoryApi::index'
);

$routes->get(
    'api/category/(:num)',
    'Api\CategoryApi::detail/$1'
);

$routes->get(
    'api/review',
    'Api\ReviewApi::index'
);

$routes->get(
    'api/review/(:num)',
    'Api\ReviewApi::detail/$1'
);