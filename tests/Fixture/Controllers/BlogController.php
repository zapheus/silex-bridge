<?php

namespace Zapheus\Bridge\Silex\Fixture\Controllers;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class BlogController
{
    /**
     * @var \Zapheus\Bridge\Silex\Fixture\Controllers\UserController
     */
    protected $user;

    /**
     * Initializes the controller instance.
     *
     * @param \Zapheus\Bridge\Silex\Fixture\Controllers\UserController $user
     */
    public function __construct(UserController $user)
    {
        $this->user = $user;
    }
}
