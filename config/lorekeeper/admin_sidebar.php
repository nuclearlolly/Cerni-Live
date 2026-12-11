<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin Sidebar Links
    |--------------------------------------------------------------------------
    |
    | Admin panel sidebar links.
    | Add links here to have them show up in the admin panel.
    | Users that do not have the listed power will not be able to
    | view the links in that section.
    |
    */

    'Admin'      => [
        'power' => 'admin',
        'links' => [
            [
                'name' => 'User Ranks',
                'url'  => 'admin/users/ranks',
            ],
            [
                'name' => 'Admin Logs',
                'url'  => 'admin/admin-logs',
            ],
            [
                'name' => 'Staff Reward Settings',
                'url'  => 'admin/staff-reward-settings',
            ],
        ],
    ],
    'Reports'    => [
        'power' => 'manage_reports',
        'links' => [
            [
                'name' => 'Report Queue',
                'url'  => 'admin/reports/pending',
            ],
        ],
    ],
    'News' => [
        'power' => 'manage_news',
        'links' => [
            [
                'name' => 'News',
                'url'  => 'admin/news',
            ],
        ],
    ],
    'Sales' => [
        'power' => 'manage_sales',
        'links' => [
            [
                'name' => 'Sales',
                'url'  => 'admin/sales',
            ],
        ],
    ],
    'Pages'       => [
        'power' => 'edit_pages',
        'links' => [
            [
                'name' => 'Pages',
                'url'  => 'admin/pages',
            ],
            [
                'name' => 'Templates',
                'url'  => 'admin/templates',
            ],
            [
                'name' => 'Maps',
                'url'  => 'admin/maps',
            ],
        ],
    ],
    'User_Ads' => [
        'power' => 'manage_user_ads',
        'links' => [
            [
                'name' => 'User Ads',
                'url'  => 'admin/user_ads',
            ],
        ],
    ],
    'Users'      => [
        'power' => 'edit_user_info',
        'links' => [
            [
                'name' => 'User Index',
                'url'  => 'admin/users',
            ],
            [
                'name' => 'Invitation Keys',
                'url'  => 'admin/invitations',
            ],
            [
                'name' => 'Mod Mail',
                'url'  => 'admin/mail',
            ],
        ],
    ],
    'Queues'     => [
        'power' => 'manage_submissions',
        'links' => [
            [
                'name' => 'Gallery Submissions',
                'url'  => 'admin/gallery/submissions',
            ],
            [
                'name' => 'Gallery Currency Awards',
                'url'  => 'admin/gallery/currency',
            ],
            [
                'name' => 'Prompt Submissions',
                'url'  => 'admin/submissions',
            ],
            [
                'name' => 'Claim Submissions',
                'url'  => 'admin/claims',
            ],
            [
                'name' => 'Trades',
                'url'  => 'admin/trades/incoming',
            ],
        ],
    ],
    'Grants'     => [
        'power' => 'edit_inventories',
        'links' => [
            [
                'name' => 'Currency Grants',
                'url'  => 'admin/grants/user-currency',
            ],
            [
                'name' => 'Item Grants',
                'url'  => 'admin/grants/items',
            ],
            [
                'name' => 'Event Settings',
                'url'  => 'admin/event-settings',
            ],
            [
                'name' => 'Loot Table Grants',
                'url'  => 'admin/grants/loot-tables',
            ],
            [
                'name' => 'Pet Grants',
                'url'  => 'admin/grants/pets',
            ],
            [
                'name' => 'User Reward Grants',
                'url'  => 'admin/grants/user-rewards',
            ],
            [
                'name' => 'Character Reward Grants',
                'url'  => 'admin/grants/character-rewards',
            ],
            [
                'name' => 'Supporter Rewards',
                'url'  => 'admin/supporter/rewards',
            ],
        ],
    ],
    'Foraging' => [
        'power' => 'edit_inventories',
        'links' => [
            [
                'name' => 'Forages',
                'url'  => 'admin/data/forages',
            ],
            [
                'name' => 'Border Grants',
                'url'  => 'admin/grants/borders',
            ],
        ],
    ],
    'Masterlist' => [
        'power' => 'manage_characters',
        'links' => [
            [
                'name' => 'Create Character',
                'url'  => 'admin/masterlist/create-character',
            ],
            [
                'name' => 'Create MYO Slot',
                'url'  => 'admin/masterlist/create-myo',
            ],
            [
                'name' => 'Character Transfers',
                'url'  => 'admin/masterlist/transfers/incoming',
            ],
            [
                'name' => 'Design Updates',
                'url'  => 'admin/design-approvals/pending',
            ],
            [
                'name' => 'MYO Approvals',
                'url'  => 'admin/myo-approvals/pending',
            ],
        ],
    ],
    'Data'       => [
        'power' => 'edit_data',
        'links' => [
            [
                'name' => 'Galleries',
                'url'  => 'admin/data/galleries',
            ],
            [
                'name' => 'Awards',
                'url'  => 'admin/data/awards',
            ],
            [
                'name' => 'Character Categories',
                'url'  => 'admin/data/character-categories',
            ],
            [
                'name' => 'Sub Masterlists',
                'url'  => 'admin/data/sublists',
            ],
            [
                'name' => 'Rarities',
                'url'  => 'admin/data/rarities',
            ],
            [
                'name' => 'Species',
                'url'  => 'admin/data/species',
            ],
            [
                'name' => 'Subtypes',
                'url'  => 'admin/data/subtypes',
            ],
            [
                'name' => 'Traits',
                'url'  => 'admin/data/traits',
            ],
            [
                'name' => 'Character Titles',
                'url'  => 'admin/data/character-titles',
            ],
            [
                'name' => 'Shops',
                'url'  => 'admin/data/shops',
            ],
            [
                'name' => 'Dailies',
                'url'  => 'admin/data/dailies',
            ],
            [
                'name' => 'Currencies',
                'url'  => 'admin/data/currencies',
            ],
            [
                'name' => 'Prompts',
                'url'  => 'admin/data/prompts',
            ],
            [
                'name' => 'Loot Tables',
                'url'  => 'admin/data/loot-tables',
            ],
            [
                'name' => 'Items',
                'url'  => 'admin/data/items',
            ],
            [
                'name' => 'Pets',
                'url'  => 'admin/data/pets',
            ],
            [
                'name' => 'Dynamic Limits',
                'url'  => 'admin/data/limits',
            ],
            [
                'name' => 'FAQ',
                'url'  => 'admin/data/faq',
            ],
            [
                'name' => 'Carousel',
                'url'  => 'admin/data/carousel',
            ],
            [
                'name' => 'Library',
                'url'  => 'admin/data/volumes',
            ],
            [
                'name' => 'Collections',
                'url'  => 'admin/data/collections',
            ],
            [
                'name' => 'Codes',
                'url'  => 'admin/prizecodes',
            ],
            [
                'name' => 'Weather',
                'url'  => 'admin/weather/weathers',
            ],
            [
                'name' => 'Referrals',
                'url'  => 'admin/data/referrals',
            ],
            [
                'name' => 'User Borders',
                'url'  => 'admin/data/borders',
            ],
            [
                'name' => 'Periodic Reward Defaults',
                'url'  => 'admin/data/periodic-defaults',
            ],
            [
                'name' => 'Criteria Rewards',
                'url'  => 'admin/data/criteria',
            ],
            [
                'name' => 'Games',
                'url'  => 'admin/data/games',
            ],
        ],
    ],
    'World_Expanded' => [
        'power' => 'manage_world',
        'links' => [
            [
                'name' => 'Glossary',
                'url'  => 'admin/world/glossary',
            ],
            [
                'name' => 'Locations',
                'url'  => 'admin/world/locations',
            ],
            [
                'name' => 'Fauna',
                'url'  => 'admin/world/faunas',
            ],
            [
                'name' => 'Flora',
                'url'  => 'admin/world/floras',
            ],
            [
                'name' => ' Events',
                'url'  => 'admin/world/events',
            ],
            [
                'name' => ' Figures',
                'url'  => 'admin/world/figures',
            ],
            [
                'name' => 'Factions',
                'url'  => 'admin/world/factions',
            ],
            [
                'name' => 'Concepts',
                'url'  => 'admin/world/concepts',
            ],
        ],
    ],
    'Raffles'    => [
        'power' => 'manage_raffles',
        'links' => [
            [
                'name' => 'Raffles',
                'url'  => 'admin/raffles',
            ],
        ],
    ],
    'Pairings'   => [
        'power' => 'edit_data',
        'links' => [
            [
                'name' => 'Pairing Roller',
                'url'  => 'admin/pairings/roller',
            ],
        ],
    ],
    'Settings'   => [
        'power' => 'edit_site_settings',
        'links' => [
            [
                'name' => 'Site Settings',
                'url'  => 'admin/settings',
            ],
            [
                'name' => 'Site Images',
                'url'  => 'admin/images',
            ],
            [
                'name' => 'File Manager',
                'url'  => 'admin/files',
            ],
            [
                'name' => 'Log Viewer',
                'url'  => 'admin/logs',
            ],
            [
                'name' => 'Ajax Search Settings',
                'url'  => 'admin/ajax-search',
            ],
            [
                'name' => 'Theme Manager',
                'url'  => 'admin/themes',
            ],
        ],
    ],
];
