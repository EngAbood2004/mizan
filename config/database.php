<?php

/*
| Mizan stores everything in MongoDB (a NoSQL document database) through the
| official mongodb/laravel-mongodb package. Sessions and cache use files, so no
| SQL database is needed at all.
*/

return [

    'default' => env('DB_CONNECTION', 'mongodb'),

    'connections' => [

        'mongodb' => [
            'driver' => 'mongodb',
            'dsn' => env('MONGODB_URI', 'mongodb://127.0.0.1:27017'),
            'database' => env('MONGODB_DATABASE', 'mizan'),
        ],

    ],

    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],

];
