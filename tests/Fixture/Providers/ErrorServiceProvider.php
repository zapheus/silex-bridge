<?php

namespace Zapheus\Bridge\Silex\Fixture\Providers;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ErrorServiceProvider implements ServiceProviderInterface
{
    /**
     * Registers services on the given container.
     *
     * @param \Pimple\Container $pimple
     *
     * @return void
     * @throws \RuntimeException
     */
    public function register(Container $pimple)
    {
        throw new \RuntimeException('Something went wrong');
    }
}
