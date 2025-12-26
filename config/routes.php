<?php

return [
    'GET /' => 'HomeController@index',
    'GET /category/:id' => 'CategoryController@show',
    'GET /article/:id' => 'ArticleController@show',
    'GET /seed' => 'SeedController@index',
    'POST /seed' => 'SeedController@seed',
];

