<?php
// config.php for dietmeal.ae/app: one app, all kitchens.
// Copy this file to config.php on the server and fill in the passwords.
// config.php stays on the server only. Never upload it to GitHub.
return [
    'setup_key' => 'TYPE-A-LONG-RANDOM-KEY-OF-20-OR-MORE-CHARACTERS',

    // The FIRST kitchen is the main one: all logins are kept in its database.
    'kitchens' => [
        [
            'code'      => 'AE',
            'name'      => 'UAE',
            'currency'  => 'AED',
            'tax_label' => 'VAT',
            'nutrition' => 'usda',   // international values
            'db_host'   => 'localhost',
            'db_name'   => 'dynapixelsllc_meals',
            'db_user'   => 'dynapixelsllc_meals',
            'db_pass'   => 'TYPE-THE-UAE-DATABASE-PASSWORD',
        ],
        [
            'code'      => 'IN',
            'name'      => 'India',
            'currency'  => 'INR',
            'tax_label' => 'GST',
            'nutrition' => 'ifct',   // Indian Food Composition Tables (NIN)
            'db_host'   => 'localhost',
            'db_name'   => 'dynapixelsllc_india',
            'db_user'   => 'dynapixelsllc_india',
            'db_pass'   => 'TYPE-THE-INDIA-DATABASE-PASSWORD',
        ],
    ],
];
