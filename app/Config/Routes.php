<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

/*
|--------------------------------------------------------------------------
| Default Route Setup
|--------------------------------------------------------------------------
*/

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Auth\Login');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

$routes->group('', static function ($routes) {

    $routes->get('/', 'Auth\Login::index');

    $routes->get('login', 'Auth\Login::index');
    $routes->post('login/authenticate', 'Auth\Login::authenticate');

    $routes->get('logout', 'Auth\Login::logout');


});

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

$routes->group('', ['filter' => 'auth'], static function ($routes) {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    $routes->get('dashboard', 'Dashboard::index');

    /*
    |--------------------------------------------------------------------------
    | Masters
    |--------------------------------------------------------------------------
    | Routes will be added module by module.
    |--------------------------------------------------------------------------
    */

    $routes->group('masters', static function ($routes) {

        // Future Routes
    });

    /*
    |--------------------------------------------------------------------------
    | Incident
    |--------------------------------------------------------------------------
    */

    $routes->group('incident', static function ($routes) {

        // Future Routes
    });

    /*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */

    $routes->group('reports', static function ($routes) {

        // Future Routes
    });

    /*
    |--------------------------------------------------------------------------
    | Administration
    |--------------------------------------------------------------------------
    */

    $routes->group('admin', static function ($routes) {

        // Future Routes
    });


    $routes->group('admin', static function ($routes) {

        $routes->get('roles', 'Admin\Roles::index');

        $routes->post('roles/store', 'Admin\Roles::store');
        $routes->get('roles/edit/(:num)', 'Admin\Roles::edit/$1');
        $routes->post('roles/update/(:num)', 'Admin\Roles::update/$1');
        $routes->post('roles/delete/(:num)', 'Admin\Roles::delete/$1');


        
    });

});