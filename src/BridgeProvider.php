<?php

namespace Zapheus\Bridge\Silex;

use Pimple\Container;
use Zapheus\Contract\Container\Writable;
use Zapheus\Contract\Provider\Provider;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class BridgeProvider implements Provider
{
    const CONTAINER = 'Pimple\Container';

    /**
     * @var \Pimple\ServiceProviderInterface[]
     */
    protected $items;

    /**
     * Initializes the provider instance.
     *
     * @param \Pimple\ServiceProviderInterface[] $items
     */
    public function __construct(array $items)
    {
        $this->items = $items;
    }

    /**
     * Registers the bindings in the container.
     *
     * @param \Zapheus\Contract\Container\Writable $container
     *
     * @return \Zapheus\Contract\Container\Writable
     */
    public function register(Writable $container)
    {
        $pimple = $this->defaults(new Container);

        /** @var \Zapheus\Contract\Provider\Config */
        $config = $container->get(self::CONFIG);

        /** @var array<string, mixed> */
        $silex = $config->get('silex', array());

        foreach ($silex as $key => $value)
        {
            if (isset($pimple[$key]))
            {
                $pimple[$key] = $value;
            }
        }

        foreach ($this->items as $item)
        {
            $item->register($pimple);
        }

        $container->set(self::CONTAINER, $pimple);

        return $container;
    }

    /**
     * Returns a Pimple container with default parameters.
     *
     * @param \Pimple\Container $pimple
     *
     * @return \Pimple\Container
     */
    protected function defaults(Container $pimple)
    {
        $pimple['request.http_port'] = 80;

        $pimple['request.https_port'] = 443;

        $pimple['debug'] = false;

        $pimple['charset'] = 'UTF-8';

        $pimple['logger'] = null;

        return $pimple;
    }
}
