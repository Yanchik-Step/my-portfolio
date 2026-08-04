<?php

return [
   'name' => 'Nova discount',
   'description' => "Self written plugin for integration with Nova website",
   'version' => '1.0.0',
   'frontend' => true,
   'handlers' => [
      'frontend_homepage' => 'checker',
      'frontend_homepage' => 'renderBannerCSS',
      'order_calculate_discount' => 'discount',
      'frontend_cart' => 'frontendCart',
      'frontend_footer' => 'renderBanner'
      ],
   'img' => 'img/discount.png',
];
