<?php
// Copy this file to config.php in the kitchen's folder (app/ or india/) and fill in the values.
// config.php stays on the server only. Never upload it to GitHub.
return [
    'db_host'   => 'localhost',
    'db_name'   => 'dynapixelsllc_meals',      // India: dynapixelsllc_india
    'db_user'   => 'dynapixelsllc_meals',      // India: dynapixelsllc_india
    'db_pass'   => 'TYPE-THE-DATABASE-PASSWORD',
    'setup_key' => 'TYPE-A-LONG-RANDOM-KEY-OF-20-OR-MORE-CHARACTERS',

    // Kitchen settings. For the UAE kitchen (dietmeal.ae/app):
    'kitchen' => [
        'code'      => 'AE',
        'name'      => 'UAE',
        'currency'  => 'AED',
        'tax_label' => 'VAT',
        'nutrition' => 'usda',   // usda = international values
        'links'     => [ ['label' => 'India kitchen', 'url' => '/india/'] ],
    ],

    // For the India kitchen (dietmeal.ae/india) use this block instead:
    // 'kitchen' => [
    //     'code'      => 'IN',
    //     'name'      => 'India',
    //     'currency'  => 'INR',
    //     'tax_label' => 'GST',
    //     'nutrition' => 'ifct',   // ifct = Indian Food Composition Tables (NIN)
    //     'links'     => [ ['label' => 'UAE kitchen', 'url' => '/app/'] ],
    // ],
];
