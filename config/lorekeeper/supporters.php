<?php

return [
    // set to the ID of the supporter rank
    // rank ids have been appended to the description of a rank in the admin/users/ranks page
    'supporter_rank_id' => 3,

    // if set to 1, the supporter rank will be reset to the default rank when a supporter's subscription ends
    // if set to 0, the supporter rank will not be reset
    'supporter_rank_reset' => 1,

    /**************************************************************
     * PATREON STUFF
     **************************************************************/
    'patreon' => [
        'enabled'       => 0,
        'client_id'     => env('PATREON_CLIENT_ID'),
        'client_secret' => env('PATREON_CLIENT_SECRET'),

        // we don't access the creator tokens here since they can be updated directly in the Patreon API

        'widget'        => '', // https://www.patreon.com/dashboard/widgets

        /*
         * If set to 0, the date check will ensure that the user has been charged within the current month.
         * If set to 1, the date check will ensure that the user has been charged within the last 30 days.
         *
         * Option 0 is best for Patreons where users are charged on the 1st of the month.
         * Option 1 is best for Patreons where users are charged on the day they pledge.
         *
         * Be aware that option 1 could potentially allow a user to claim rewards and then cancel their pledge before the end of the month.
         * Option 0 will not allow this, but users may potentially have a smaller window to claim rewards.
         */
        'date_check'    => 0,
    ],

    /**************************************************************
     * KOFI STUFF
     **************************************************************/
    'kofi' => [
        'enabled'            => 1,
        'verification_token' => env('KOFI_VERIFICATION_TOKEN'),

        'widget' => '', // https://ko-fi.com/manage/widgets
    ],
];
