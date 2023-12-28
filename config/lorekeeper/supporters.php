<?php

return [
    // set to the ID of the supporter rank
    // rank ids have been appended to the description of a rank in the admin/users/ranks page
    'supporter_rank_id' => 3,

    // if set to 1, the supporter rank will be reset to the default rank when a supporter's subscription ends
    // if set to 0, the supporter rank will not be reset
    'supporter_rank_reset' => 0,

    /**************************************************************
     * PATREON STUFF
     **************************************************************/
    'patreon' => [
        'client_id'     => env('PATREON_CLIENT_ID'),
        'client_secret' => env('PATREON_CLIENT_SECRET'),
    ],

    /**************************************************************
     * KOFI STUFF
     **************************************************************/
    'kofi' => [
        'verification_token' => env('KOFI_VERIFICATION_TOKEN'),
    ],
];
