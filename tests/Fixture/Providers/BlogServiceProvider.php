<?php

namespace Zapheus\Bridge\Silex\Fixture\Providers;

use Pimple\Container;
use Pimple\ServiceProviderInterface;
use Zapheus\Bridge\Silex\Fixture\Controllers\BlogController;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class BlogServiceProvider implements ServiceProviderInterface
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
        /** @var \Zapheus\Bridge\Silex\Fixture\Controllers\UserController */
        $user = $pimple['user'];

        $blog = new BlogController($user);

        $pimple['blog'] = $blog;
    }
}
