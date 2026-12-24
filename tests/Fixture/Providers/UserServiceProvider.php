<?php

namespace Zapheus\Bridge\Silex\Fixture\Providers;

use Pimple\Container;
use Pimple\ServiceProviderInterface;
use Zapheus\Bridge\Silex\Fixture\Controllers\UserController;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class UserServiceProvider implements ServiceProviderInterface
{
    /**
     * Registers services on the given container.
     *
     * @param \Pimple\Container $pimple
     *
     * @return void
     */
    public function register(Container $pimple)
    {
        $pimple['user'] = new UserController;
    }
}
