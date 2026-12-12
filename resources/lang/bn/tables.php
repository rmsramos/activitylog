<?php

return [
    'columns' => [
        'log_name' => [
            'label' => 'ধরন',
        ],
        'event' => [
            'label' => 'ইভেন্ট',
        ],
        'subject_type' => [
            'label'        => 'বিষয়',
            'soft_deleted' => ' (সফট ডিলিট করা)',
            'deleted'      => ' (মুছে ফেলা)',
        ],
        'causer' => [
            'label' => 'ব্যবহারকারী',
        ],
        'properties' => [
            'label' => 'বৈশিষ্ট্যসমূহ',
        ],
        'created_at' => [
            'label' => 'লগের সময়',
        ],
    ],
    'filters' => [
        'created_at' => [
            'label'                   => 'লগের সময়',
            'created_from'            => 'তৈরি থেকে ',
            'created_from_indicator'  => 'তৈরি থেকে: :created_from',
            'created_until'           => 'তৈরি পর্যন্ত ',
            'created_until_indicator' => 'তৈরি পর্যন্ত: :created_until',
        ],
        'event' => [
            'label' => 'ইভেন্ট',
        ],
        'log_name' => [
            'label' => 'লগের নাম',
        ],
    ],
];
