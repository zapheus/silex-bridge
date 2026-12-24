<?php

namespace Zapheus\Bridge\Silex;

use Zapheus\Bridge\Silex\Fixture\Providers\BlogServiceProvider;
use Zapheus\Bridge\Silex\Fixture\Providers\ErrorServiceProvider;
use Zapheus\Bridge\Silex\Fixture\Providers\UserServiceProvider;
use Zapheus\Container\Container;
use Zapheus\Provider\Config;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class BridgeProviderTest extends Testcase
{
    const BLOG_CONTROLLER = 'Zapheus\Bridge\Silex\Fixture\Controllers\BlogController';

    const USER_CONTROLLER = 'Zapheus\Bridge\Silex\Fixture\Controllers\UserController';

    /**
     * @var \Zapheus\Contract\Container\Writable
     */
    protected $app;

    /**
     * @var \Zapheus\Contract\Provider\Provider
     */
    protected $self;

    /**
     * @return void
     */
    public function test_passed_if_blog_controller_is_resolved()
    {
        $app = $this->self->register($this->app);

        /** @var \Pimple\Container */
        $app = $app->get(BridgeProvider::CONTAINER);

        $expect = self::BLOG_CONTROLLER;

        $actual = $app['blog'];

        $this->assertInstanceOf($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_user_controller_is_resolved()
    {
        $app = $this->self->register($this->app);

        /** @var \Pimple\Container */
        $app = $app->get(BridgeProvider::CONTAINER);

        $expect = self::USER_CONTROLLER;

        $actual = $app['user'];

        $this->assertInstanceOf($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_failed_if_provider_throws()
    {
        $exception = 'RuntimeException';

        $this->doExpectException($exception);

        $items = array(new ErrorServiceProvider);

        $self = new BridgeProvider($items);

        $self->register($this->app);
    }

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $this->app = new Container;

        $config = new Config;

        $this->app->set(BridgeProvider::CONFIG, $config);

        $items = array(new UserServiceProvider);

        $items[] = new BlogServiceProvider;

        $this->self = new BridgeProvider($items);
    }
}
