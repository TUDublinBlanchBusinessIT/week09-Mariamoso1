<?php

$router->get('/', function () use ($router) {
    return $router->app->version();
});

$router->group(['prefix' => 'api'], function () use ($router)
{
    $router->get('members', ['uses' => 'MemberController@showAllMembers']);
    $router->get('members/{id}', ['uses' => 'MemberController@showOneMember']);
    $router->get('member/{id}/bookings', ['uses' => 'MemberController@showMemberBookings']);
});
