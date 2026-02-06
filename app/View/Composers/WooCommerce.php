<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class WooCommerce extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'woocommerce.*',
    ];

    /**
     * Data to be passed to view before rendering.
     *
     * @return array
     */
    public function with()
    {
        return [
            'is_shop' => is_shop(),
            'is_product' => is_product(),
            'is_cart' => is_cart(),
            'is_checkout' => is_checkout(),
        ];
    }
}
