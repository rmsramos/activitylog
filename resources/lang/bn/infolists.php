<?php

return [
    'components' => [
        'created_by_at'             => '<strong>:subject</strong> <strong>:causer</strong> দ্বারা <strong>:event</strong>। <br><small> আপডেটের সময়: <strong>:update_at</strong></small>',
        'updater_updated'           => ':causer নিম্নলিখিতটি :event: <br>:changes',
        'from_oldvalue_to_newvalue' => '- :key <strong>:old_value</strong> থেকে <strong>:new_value</strong>',
        'to_newvalue'               => '- :key <strong>:new_value</strong>',
        'unknown'                   => 'অজানা',
    ],
];
