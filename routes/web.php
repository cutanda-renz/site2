<?php

/** @var \Laravel\Lumen\Routing\Router $router */

$router->get('/', function () use ($router) {
    return $router->app->version();
});

// User routes
$router->group(['prefix' => 'api'], function () use ($router) {
    // User routes
    $router->get('/users', 'UserController@index');
    $router->post('/users', 'UserController@add');
    $router->get('/users/{id}', 'UserController@show');
    $router->put('/users/{id}', 'UserController@update');
    $router->patch('/users/{id}', 'UserController@update');
    $router->delete('/users/{id}', 'UserController@delete');
    
    // User Job routes
    $router->get('/userjobs', 'UserJobController@index');
    $router->get('/userjobs/{id}', 'UserJobController@show');
});