<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Routes for users with powers.
|
 */

Route::get('/', 'HomeController@getIndex');

Route::get('admin-logs', 'HomeController@getLogs');
Route::group(['middleware' => 'admin'], function () {
    Route::get('staff-reward-settings', 'HomeController@getStaffRewardSettings');
    Route::post('staff-reward-settings/{key}', 'HomeController@postEditStaffRewardSetting');
});

Route::group(['prefix' => 'users', 'namespace' => 'Users'], function () {
    // USER LIST
    Route::group(['middleware' => 'power:edit_user_info'], function () {
        Route::get('/', 'UserController@getIndex');

        Route::get('{name}/edit', 'UserController@getUser');
        Route::post('{name}/basic', 'UserController@postUserBasicInfo');
        Route::post('{name}/location', 'UserController@postUserLocation');
        Route::post('{name}/faction', 'UserController@postUserFaction');
        Route::post('{name}/alias/{id}', 'UserController@postUserAlias');
        Route::post('{name}/account', 'UserController@postUserAccount');
        Route::post('{name}/birthday', 'UserController@postUserBirthday');
        Route::post('{name}/staff-profile', 'UserController@postStaffProfile');
        Route::post('{name}/staff-links', 'UserController@postStaffLinks');
        Route::get('{name}/updates', 'UserController@getUserUpdates');

        Route::get('{name}/ban', 'UserController@getBan');
        Route::get('{name}/ban-confirm', 'UserController@getBanConfirmation');
        Route::post('{name}/ban', 'UserController@postBan');
        Route::get('{name}/unban-confirm', 'UserController@getUnbanConfirmation');
        Route::post('{name}/unban', 'UserController@postUnban');

        Route::get('{name}/deactivate', 'UserController@getDeactivate');
        Route::get('{name}/deactivate-confirm', 'UserController@getDeactivateConfirmation');
        Route::post('{name}/deactivate', 'UserController@postDeactivate');
        Route::get('{name}/reactivate-confirm', 'UserController@getReactivateConfirmation');
        Route::post('{name}/reactivate', 'UserController@postReactivate');
    });

    // RANKS
    Route::group(['middleware' => 'admin'], function () {
        Route::get('ranks', 'RankController@getIndex');
        Route::get('ranks/create', 'RankController@getCreateRank');
        Route::get('ranks/edit/{id}', 'RankController@getEditRank');
        Route::get('ranks/delete/{id}', 'RankController@getDeleteRank');
        Route::post('ranks/create', 'RankController@postCreateEditRank');
        Route::post('ranks/edit/{id?}', 'RankController@postCreateEditRank');
        Route::post('ranks/delete/{id}', 'RankController@postDeleteRank');
        Route::post('ranks/sort', 'RankController@postSortRanks');
    });
});

// SETTINGS
Route::group(['prefix' => 'invitations', 'middleware' => 'power:edit_site_settings'], function () {
    Route::get('/', 'InvitationController@getIndex');

    Route::post('create', 'InvitationController@postGenerateKey');
    Route::post('delete/{id}', 'InvitationController@postDeleteKey');
});

// PRIZE CODES
Route::group(['prefix' => 'prizecodes', 'middleware' => 'power:edit_site_settings'], function () {
    Route::get('/', 'PrizeCodeController@getIndex');
    Route::get('/create', 'PrizeCodeController@getCreatePrize');
    Route::get('/edit/{id}', 'PrizeCodeController@getEditPrize');
    Route::get('/delete/{id}', 'PrizeCodeController@getDeletePrize');
    Route::post('/create', 'PrizeCodeController@postCreateEditPrize');
    Route::post('/edit/{id?}', 'PrizeCodeController@postCreateEditPrize');
    Route::post('/delete/{id}', 'PrizeCodeController@postDeletePrize');
});

// FILE MANAGER
Route::group(['prefix' => 'files', 'middleware' => 'power:edit_site_settings'], function () {
    Route::get('/{folder?}', 'FileController@getIndex');

    Route::post('upload', 'FileController@postUploadFile');
    Route::post('move', 'FileController@postMoveFile');
    Route::post('rename', 'FileController@postRenameFile');
    Route::post('delete', 'FileController@postDeleteFile');
    Route::post('folder/create', 'FileController@postCreateFolder');
    Route::post('folder/delete', 'FileController@postDeleteFolder');
    Route::post('folder/rename', 'FileController@postRenameFolder');
});

// LOG VIEWER
Route::group(['prefix' => 'logs', 'middleware' => 'power:edit_site_settings'], function () {
    Route::get('/', 'LogController@getIndex');
    Route::get('/{name}', 'LogController@getLog');
    Route::post('/delete', 'LogController@postDeleteLog');
});

// THEME MANAGER
Route::group(['prefix' => 'themes', 'middleware' => 'power:edit_site_settings'], function () {
    Route::get('/', 'ThemeController@getIndex');

    Route::get('create', 'ThemeController@getCreateTheme');
    Route::get('edit/{id}', 'ThemeController@getEditTheme');
    Route::get('delete/{id}', 'ThemeController@getDeleteTheme');
    Route::post('create', 'ThemeController@postCreateEditTheme');
    Route::post('edit/{id}', 'ThemeController@postCreateEditTheme');
    Route::post('delete/{id}', 'ThemeController@postDeleteTheme');
});

// SITE IMAGES
Route::group(['prefix' => 'images', 'middleware' => 'power:edit_site_settings'], function () {
    Route::get('/', 'FileController@getSiteImages');

    Route::post('upload/css', 'FileController@postUploadCss');
    Route::post('upload', 'FileController@postUploadImage');
    Route::post('reset', 'FileController@postResetFile');
});

// DATA
Route::group(['prefix' => 'data', 'namespace' => 'Data', 'middleware' => 'power:edit_data'], function () {
    // GALLERIES
    Route::get('galleries', 'GalleryController@getIndex');
    Route::get('galleries/create', 'GalleryController@getCreateGallery');
    Route::get('galleries/edit/{id}', 'GalleryController@getEditGallery');
    Route::get('galleries/delete/{id}', 'GalleryController@getDeleteGallery');
    Route::post('galleries/create', 'GalleryController@postCreateEditGallery');
    Route::post('galleries/edit/{id?}', 'GalleryController@postCreateEditGallery');
    Route::post('galleries/delete/{id}', 'GalleryController@postDeleteGallery');
    Route::post('galleries/sort', 'GalleryController@postSortGallery');

    // CURRENCIES
    Route::get('currency-categories', 'CurrencyController@getIndex');
    Route::get('currency-categories/create', 'CurrencyController@getCreateCurrencyCategory');
    Route::get('currency-categories/edit/{id}', 'CurrencyController@getEditCurrencyCategory');
    Route::get('currency-categories/delete/{id}', 'CurrencyController@getDeleteCurrencyCategory');
    Route::post('currency-categories/create', 'CurrencyController@postCreateEditCurrencyCategory');
    Route::post('currency-categories/edit/{id?}', 'CurrencyController@postCreateEditCurrencyCategory');
    Route::post('currency-categories/delete/{id}', 'CurrencyController@postDeleteCurrencyCategory');
    Route::post('currency-categories/sort', 'CurrencyController@postSortCurrencyCategory');

    Route::get('currencies', 'CurrencyController@getCurrencyIndex');
    Route::get('currencies/sort', 'CurrencyController@getSort');
    Route::get('currencies/create', 'CurrencyController@getCreateCurrency');
    Route::get('currencies/edit/{id}', 'CurrencyController@getEditCurrency');
    Route::get('currencies/delete/{id}', 'CurrencyController@getDeleteCurrency');
    Route::post('currencies/create', 'CurrencyController@postCreateEditCurrency');
    Route::post('currencies/edit/{id?}', 'CurrencyController@postCreateEditCurrency');
    Route::post('currencies/delete/{id}', 'CurrencyController@postDeleteCurrency');
    Route::post('currencies/sort/{type}', 'CurrencyController@postSortCurrency')->where('type', 'user|character');

    // RARITIES
    Route::get('rarities', 'RarityController@getIndex');
    Route::get('rarities/create', 'RarityController@getCreateRarity');
    Route::get('rarities/edit/{id}', 'RarityController@getEditRarity');
    Route::get('rarities/delete/{id}', 'RarityController@getDeleteRarity');
    Route::post('rarities/create', 'RarityController@postCreateEditRarity');
    Route::post('rarities/edit/{id?}', 'RarityController@postCreateEditRarity');
    Route::post('rarities/delete/{id}', 'RarityController@postDeleteRarity');
    Route::post('rarities/sort', 'RarityController@postSortRarity');

    // CHARACTER TITLES
    Route::get('character-titles', 'CharacterTitleController@getIndex');
    Route::get('character-titles/create', 'CharacterTitleController@getCreateTitle');
    Route::get('character-titles/edit/{id}', 'CharacterTitleController@getEditTitle');
    Route::get('character-titles/delete/{id}', 'CharacterTitleController@getDeleteTitle');
    Route::post('character-titles/create', 'CharacterTitleController@postCreateEditTitle');
    Route::post('character-titles/edit/{id?}', 'CharacterTitleController@postCreateEditTitle');
    Route::post('character-titles/delete/{id}', 'CharacterTitleController@postDeleteTitle');
    Route::post('character-titles/sort', 'CharacterTitleController@postSortTitle');

    // SPECIES
    Route::get('species', 'SpeciesController@getIndex');
    Route::get('species/create', 'SpeciesController@getCreateSpecies');
    Route::get('species/edit/{id}', 'SpeciesController@getEditSpecies');
    Route::get('species/delete/{id}', 'SpeciesController@getDeleteSpecies');
    Route::post('species/create', 'SpeciesController@postCreateEditSpecies');
    Route::post('species/edit/{id?}', 'SpeciesController@postCreateEditSpecies');
    Route::post('species/delete/{id}', 'SpeciesController@postDeleteSpecies');
    Route::post('species/sort', 'SpeciesController@postSortSpecies');
    Route::get('subtypes', 'SpeciesController@getSubtypeIndex');
    Route::get('subtypes/create', 'SpeciesController@getCreateSubtype');
    Route::get('subtypes/edit/{id}', 'SpeciesController@getEditSubtype');
    Route::get('subtypes/delete/{id}', 'SpeciesController@getDeleteSubtype');
    Route::post('subtypes/create', 'SpeciesController@postCreateEditSubtype');
    Route::post('subtypes/edit/{id?}', 'SpeciesController@postCreateEditSubtype');
    Route::post('subtypes/delete/{id}', 'SpeciesController@postDeleteSubtype');
    Route::post('subtypes/sort', 'SpeciesController@postSortSubtypes');

    // ITEMS
    Route::get('item-categories', 'ItemController@getIndex');
    Route::get('item-categories/create', 'ItemController@getCreateItemCategory');
    Route::get('item-categories/edit/{id}', 'ItemController@getEditItemCategory');
    Route::get('item-categories/delete/{id}', 'ItemController@getDeleteItemCategory');
    Route::post('item-categories/create', 'ItemController@postCreateEditItemCategory');
    Route::post('item-categories/edit/{id?}', 'ItemController@postCreateEditItemCategory');
    Route::post('item-categories/delete/{id}', 'ItemController@postDeleteItemCategory');
    Route::post('item-categories/sort', 'ItemController@postSortItemCategory');

    Route::get('item-subcategories', 'ItemController@getSubcategoryIndex');
    Route::get('item-subcategories/create', 'ItemController@getCreateItemSubcategory');
    Route::get('item-subcategories/edit/{id}', 'ItemController@getEditItemSubcategory');
    Route::get('item-subcategories/delete/{id}', 'ItemController@getDeleteItemSubcategory');
    Route::post('item-subcategories/create', 'ItemController@postCreateEditItemSubcategory');
    Route::post('item-subcategories/edit/{id?}', 'ItemController@postCreateEditItemSubcategory');
    Route::post('item-subcategories/delete/{id}', 'ItemController@postDeleteItemSubcategory');
    Route::post('item-subcategories/sort', 'ItemController@postSortItemSubcategory');

    Route::get('items', 'ItemController@getItemIndex');
    Route::get('items/create', 'ItemController@getCreateItem');
    Route::get('items/edit/{id}', 'ItemController@getEditItem');
    Route::get('items/delete/{id}', 'ItemController@getDeleteItem');
    Route::post('items/create', 'ItemController@postCreateEditItem');
    Route::post('items/edit/{id?}', 'ItemController@postCreateEditItem');
    Route::post('items/delete/{id}', 'ItemController@postDeleteItem');

    Route::get('items/delete-tag/{id}/{tag}', 'ItemController@getDeleteItemTag');
    Route::post('items/delete-tag/{id}/{tag}', 'ItemController@postDeleteItemTag');
    Route::get('items/tag/{id}/{tag}', 'ItemController@getEditItemTag');
    Route::post('items/tag/{id}/{tag}', 'ItemController@postEditItemTag');
    Route::get('items/tag/{id}', 'ItemController@getAddItemTag');
    Route::post('items/tag/{id}', 'ItemController@postAddItemTag');

    // PETS
    Route::get('pet-categories', 'PetController@getIndex');
    Route::get('pet-categories/create', 'PetController@getCreatePetCategory');
    Route::get('pet-categories/edit/{id}', 'PetController@getEditPetCategory');
    Route::get('pet-categories/delete/{id}', 'PetController@getDeletePetCategory');
    Route::post('pet-categories/create', 'PetController@postCreateEditPetCategory');
    Route::post('pet-categories/edit/{id?}', 'PetController@postCreateEditPetCategory');
    Route::post('pet-categories/delete/{id}', 'PetController@postDeletePetCategory');
    Route::post('pet-categories/sort', 'PetController@postSortPetCategory');

    Route::get('pets', 'PetController@getPetIndex');
    Route::get('pets/create', 'PetController@getCreatePet');
    Route::get('pets/edit/{id}', 'PetController@getEditPet');
    Route::get('pets/delete/{id}', 'PetController@getDeletePet');
    Route::post('pets/create', 'PetController@postCreateEditPet');
    Route::post('pets/edit/{id?}', 'PetController@postCreateEditPet');
    Route::post('pets/delete/{id}', 'PetController@postDeletePet');

    // evolutions
    Route::get('pets/edit/{pet_id}/evolution/create', 'PetController@getCreateEditEvolution');
    Route::get('pets/edit/{pet_id}/evolution/edit/{id}', 'PetController@getCreateEditEvolution');
    Route::post('pets/edit/{pet_id}/evolution/create', 'PetController@postCreateEditEvolution');
    Route::post('pets/edit/{pet_id}/evolution/edit/{id}', 'PetController@postCreateEditEvolution');

    Route::get('pets/drops', 'PetController@getDropIndex');
    Route::get('pets/drops/create', 'PetController@getCreateDrop');
    Route::get('pets/drops/edit/{pet_id}', 'PetController@getEditDrop');
    Route::get('pets/drops/delete/{pet_id}', 'PetController@getDeleteDrop');
    Route::post('pets/drops/create', 'PetController@postCreateEditDrop');
    Route::post('pets/drops/edit/{pet_id}', 'PetController@postCreateEditDrop');
    Route::post('pets/drops/delete/{pet_id}', 'PetController@postDeleteDrop');
    Route::get('pets/drops/widget/{id}', 'PetController@getDropWidget');

    // levels
    Route::get('pets/levels', 'PetController@getLevelIndex');
    Route::get('pets/levels/create', 'PetController@getCreateLevel');
    Route::get('pets/levels/edit/{id}', 'PetController@getEditLevel')->where('id', '[0-9]+');
    Route::get('pets/levels/delete/{id}', 'PetController@getDeleteLevel')->where('id', '[0-9]+');
    Route::post('pets/levels/create', 'PetController@postCreateEditLevel');
    Route::post('pets/levels/edit/{id}', 'PetController@postCreateEditLevel')->where('id', '[0-9]+');
    Route::post('pets/levels/delete/{id}', 'PetController@postDeleteLevel')->where('id', '[0-9]+');

    // level pets
    Route::get('pets/levels/edit/{level_id}/pets/add', 'PetController@getAddPetToLevel')->where('level_id', '[0-9]+');
    Route::get('pets/levels/edit/{level_id}/pets/edit/{id}', 'PetController@getEditPetLevel')->where('level_id', '[0-9]+')->where('id', '[0-9]+');
    Route::post('pets/levels/edit/{level_id}/pets/add', 'PetController@postAddPetToLevel')->where('level_id', '[0-9]+');
    Route::post('pets/levels/edit/{level_id}/pets/edit/{id}', 'PetController@postEditPetLevel')->where('level_id', '[0-9]+')->where('id', '[0-9]+');
    // AWARDS
    Route::get('award-categories', 'AwardController@getIndex');
    Route::get('award-categories/create', 'AwardController@getCreateAwardCategory');
    Route::get('award-categories/edit/{id}', 'AwardController@getEditAwardCategory');
    Route::get('award-categories/delete/{id}', 'AwardController@getDeleteAwardCategory');
    Route::post('award-categories/create', 'AwardController@postCreateEditAwardCategory');
    Route::post('award-categories/edit/{id?}', 'AwardController@postCreateEditAwardCategory');
    Route::post('award-categories/delete/{id}', 'AwardController@postDeleteAwardCategory');
    Route::post('award-categories/sort', 'AwardController@postSortAwardCategory');

    Route::get('awards', 'AwardController@getAwardIndex');
    Route::get('awards/create', 'AwardController@getCreateAward');
    Route::get('awards/edit/{id}', 'AwardController@getEditAward');
    Route::get('awards/delete/{id}', 'AwardController@getDeleteAward');
    Route::post('awards/create', 'AwardController@postCreateEditAward');
    Route::post('awards/edit/{id?}', 'AwardController@postCreateEditAward');
    Route::post('awards/delete/{id}', 'AwardController@postDeleteAward');

    // SHOPS
    Route::get('shops', 'ShopController@getIndex');
    Route::get('shops/create', 'ShopController@getCreateShop');
    Route::get('shops/edit/{id}', 'ShopController@getEditShop');
    Route::get('shops/delete/{id}', 'ShopController@getDeleteShop');
    Route::post('shops/create', 'ShopController@postCreateEditShop');
    Route::post('shops/edit/{id?}', 'ShopController@postCreateEditShop');
    Route::post('shops/delete/{id}', 'ShopController@postDeleteShop');
    Route::post('shops/sort', 'ShopController@postSortShop');
    Route::post('shops/restrictions/{id}', 'ShopController@postRestrictShop');
    // stock
    // create
    Route::get('shops/stock/{id}', 'ShopController@getCreateShopStock');
    Route::post('shops/stock/{id}', 'ShopController@postCreateShopStock');
    // edit
    Route::get('shops/stock/edit/{id}', 'ShopController@getEditShopStock');
    Route::post('shops/stock/edit/{id}', 'ShopController@postEditShopStock');
    // delete
    Route::get('shops/stock/delete/{id}', 'ShopController@getDeleteShopStock');
    Route::post('shops/stock/delete/{id}', 'ShopController@postDeleteShopStock');
    // misc
    Route::get('shops/stock-type', 'ShopController@getShopStockType');

    // stock
    // create
    Route::get('shops/stock/{id}', 'ShopController@getCreateShopStock');
    Route::post('shops/stock/{id}', 'ShopController@postCreateShopStock');
    // edit
    Route::get('shops/stock/edit/{id}', 'ShopController@getEditShopStock');
    Route::post('shops/stock/edit/{id}', 'ShopController@postEditShopStock');
    // delete
    Route::get('shops/stock/delete/{id}', 'ShopController@getDeleteShopStock');
    Route::post('shops/stock/delete/{id}', 'ShopController@postDeleteShopStock');
    // misc
    Route::get('shops/stock-type', 'ShopController@getShopStockType');
    Route::get('shops/stock-cost-type', 'ShopController@getShopStockCostType');

    // FEATURES (TRAITS)
    Route::get('trait-categories', 'FeatureController@getIndex');
    Route::get('trait-categories/create', 'FeatureController@getCreateFeatureCategory');
    Route::get('trait-categories/edit/{id}', 'FeatureController@getEditFeatureCategory');
    Route::get('trait-categories/delete/{id}', 'FeatureController@getDeleteFeatureCategory');
    Route::post('trait-categories/create', 'FeatureController@postCreateEditFeatureCategory');
    Route::post('trait-categories/edit/{id?}', 'FeatureController@postCreateEditFeatureCategory');
    Route::post('trait-categories/delete/{id}', 'FeatureController@postDeleteFeatureCategory');
    Route::post('trait-categories/sort', 'FeatureController@postSortFeatureCategory');

    Route::get('traits', 'FeatureController@getFeatureIndex');
    Route::get('traits/create', 'FeatureController@getCreateFeature');
    Route::get('traits/edit/{id}', 'FeatureController@getEditFeature');
    Route::get('traits/delete/{id}', 'FeatureController@getDeleteFeature');
    Route::get('traits/check-subtype', 'FeatureController@getCreateEditFeatureSubtype');
    Route::post('traits/create', 'FeatureController@postCreateEditFeature');
    Route::post('traits/edit/{id?}', 'FeatureController@postCreateEditFeature');
    Route::post('traits/delete/{id}', 'FeatureController@postDeleteFeature');

    // TRAIT EXAMPLES
    Route::get('traits/examples/{feature_id}', 'FeatureController@getFeatureExamples');
    Route::get('traits/examples/{feature_id}/create', 'FeatureController@getCreateEditFeatureExample');
    Route::get('traits/examples/{feature_id}/edit/{id}', 'FeatureController@getCreateEditFeatureExample');
    Route::post('traits/examples/{feature_id}/create', 'FeatureController@postCreateEditExample');
    Route::post('traits/examples/{feature_id}/edit/{id}', 'FeatureController@postCreateEditExample');
    Route::get('traits/examples/delete/{id}', 'FeatureController@getDeleteFeatureExample');
    Route::post('traits/examples/delete/{id}', 'FeatureController@postDeleteFeatureExample');
    Route::post('traits/examples/{feature_id}/sort', 'FeatureController@postSortFeatureExamples');

    // CHARACTER CATEGORIES
    Route::get('character-categories', 'CharacterCategoryController@getIndex');
    Route::get('character-categories/create', 'CharacterCategoryController@getCreateCharacterCategory');
    Route::get('character-categories/edit/{id}', 'CharacterCategoryController@getEditCharacterCategory');
    Route::get('character-categories/delete/{id}', 'CharacterCategoryController@getDeleteCharacterCategory');
    Route::post('character-categories/create', 'CharacterCategoryController@postCreateEditCharacterCategory');
    Route::post('character-categories/edit/{id?}', 'CharacterCategoryController@postCreateEditCharacterCategory');
    Route::post('character-categories/delete/{id}', 'CharacterCategoryController@postDeleteCharacterCategory');
    Route::post('character-categories/sort', 'CharacterCategoryController@postSortCharacterCategory');

    // SUB MASTERLISTS
    Route::get('sublists', 'SublistController@getIndex');
    Route::get('sublists/create', 'SublistController@getCreateSublist');
    Route::get('sublists/edit/{id}', 'SublistController@getEditSublist');
    Route::get('sublists/delete/{id}', 'SublistController@getDeleteSublist');
    Route::post('sublists/create', 'SublistController@postCreateEditSublist');
    Route::post('sublists/edit/{id?}', 'SublistController@postCreateEditSublist');
    Route::post('sublists/delete/{id}', 'SublistController@postDeleteSublist');
    Route::post('sublists/sort', 'SublistController@postSortSublist');

    // LOOT TABLES
    Route::get('loot-tables', 'LootTableController@getIndex');
    Route::get('loot-tables/create', 'LootTableController@getCreateLootTable');
    Route::get('loot-tables/edit/{id}', 'LootTableController@getEditLootTable');
    Route::get('loot-tables/delete/{id}', 'LootTableController@getDeleteLootTable');
    Route::get('loot-tables/roll/{id}', 'LootTableController@getRollLootTable');
    Route::post('loot-tables/create', 'LootTableController@postCreateEditLootTable');
    Route::post('loot-tables/edit/{id?}', 'LootTableController@postCreateEditLootTable');
    Route::post('loot-tables/delete/{id}', 'LootTableController@postDeleteLootTable');

    // FORAGING
    Route::get('forages', 'ForageController@getIndex');
    Route::get('forages/create', 'ForageController@getCreateForage');
    Route::get('forages/edit/{id}', 'ForageController@getEditForage');
    Route::get('forages/delete/{id}', 'ForageController@getDeleteForage');
    Route::get('forages/roll/{id}', 'ForageController@getRollForage');
    Route::post('forages/create', 'ForageController@postCreateEditForage');
    Route::post('forages/edit/{id?}', 'ForageController@postCreateEditForage');
    Route::post('forages/delete/{id}', 'ForageController@postDeleteForage');

    // PROMPTS
    Route::get('prompt-categories', 'PromptController@getIndex');
    Route::get('prompt-categories/create', 'PromptController@getCreatePromptCategory');
    Route::get('prompt-categories/edit/{id}', 'PromptController@getEditPromptCategory');
    Route::get('prompt-categories/delete/{id}', 'PromptController@getDeletePromptCategory');
    Route::post('prompt-categories/create', 'PromptController@postCreateEditPromptCategory');
    Route::post('prompt-categories/edit/{id?}', 'PromptController@postCreateEditPromptCategory');
    Route::post('prompt-categories/delete/{id}', 'PromptController@postDeletePromptCategory');
    Route::post('prompt-categories/sort', 'PromptController@postSortPromptCategory');

    Route::get('prompts', 'PromptController@getPromptIndex');
    Route::get('prompts/create', 'PromptController@getCreatePrompt');
    Route::get('prompts/edit/{id}', 'PromptController@getEditPrompt');
    Route::get('prompts/delete/{id}', 'PromptController@getDeletePrompt');
    Route::post('prompts/create', 'PromptController@postCreateEditPrompt');
    Route::post('prompts/edit/{id?}', 'PromptController@postCreateEditPrompt');
    Route::post('prompts/delete/{id}', 'PromptController@postDeletePrompt');

    // DYNAMIC LIMITS
    Route::get('limits', 'LimitController@getIndex');
    Route::get('limits/create', 'LimitController@getCreateLimit');
    Route::get('limits/edit/{id}', 'LimitController@getEditLimit');
    Route::get('limits/delete/{id}', 'LimitController@getDeleteLimit');
    Route::post('limits/create', 'LimitController@postCreateEditLimit');
    Route::post('limits/edit/{id?}', 'LimitController@postCreateEditLimit');
    Route::post('limits/delete/{id}', 'LimitController@postDeleteLimit');

    // FAQ
    Route::get('faq', 'FaqController@getFaqIndex');
    Route::get('faq/create', 'FaqController@getCreateFaqQuestion');
    Route::get('faq/edit/{id}', 'FaqController@getEditFaqQuestion');
    Route::get('faq/delete/{id}', 'FaqController@getDeleteFaqQuestion');
    Route::post('faq/create', 'FaqController@postCreateEditFaqQuestion');
    Route::post('faq/edit/{id?}', 'FaqController@postCreateEditFaqQuestion');
    Route::post('faq/delete/{id}', 'FaqController@postDeleteFaqQuestion');
    // CAROUSEL
    Route::get('carousel', 'CarouselController@getIndex');
    Route::post('carousel/create', 'CarouselController@postUploadCarousel');
    Route::get('carousel/delete/{id}', 'CarouselController@getDeleteCarousel');
    Route::post('carousel/delete/{id}', 'CarouselController@postDeleteCarousel');
    Route::post('carousel/sort', 'CarouselController@postSortCarousel');
    Route::get('carousel/edit/{id}', 'CarouselController@getEditCarousel');
    Route::post('carousel/edit/{id}', 'CarouselController@postEditCarousel');

    // VOLUMES
    Route::get('volumes', 'VolumeController@getVolumeIndex');
    Route::get('volumes/create', 'VolumeController@getCreateVolume');
    Route::get('volumes/edit/{id}', 'VolumeController@getEditVolume');
    Route::get('volumes/delete/{id}', 'VolumeController@getDeleteVolume');
    Route::post('volumes/create', 'VolumeController@postCreateEditVolume');
    Route::post('volumes/edit/{id?}', 'VolumeController@postCreateEditVolume');
    Route::post('volumes/delete/{id}', 'VolumeController@postDeleteVolume');

    // BOOKS
    Route::get('volumes/books', 'VolumeController@getBookIndex');
    Route::get('volumes/books/create', 'VolumeController@getCreateBook');
    Route::get('volumes/books/edit/{id}', 'VolumeController@getEditBook');
    Route::get('volumes/books/delete/{id}', 'VolumeController@getDeleteBook');
    Route::post('volumes/books/create', 'VolumeController@postCreateEditBook');
    Route::post('volumes/books/edit/{id?}', 'VolumeController@postCreateEditBook');
    Route::post('volumes/books/delete/{id}', 'VolumeController@postDeleteBook');
    Route::post('volumes/books/sort/{id}', 'VolumeController@postSortVolumes');
    Route::post('volumes/books/authors/{id}', 'VolumeController@postEditAuthors');

    Route::get('volumes/bookshelves', 'VolumeController@getBookshelfIndex');
    Route::get('volumes/bookshelves/create', 'VolumeController@getCreateBookshelf');
    Route::get('volumes/bookshelves/edit/{id}', 'VolumeController@getEditBookshelf');
    Route::get('volumes/bookshelves/delete/{id}', 'VolumeController@getDeleteBookshelf');
    Route::post('volumes/bookshelves/create', 'VolumeController@postCreateEditBookshelf');
    Route::post('volumes/bookshelves/edit/{id?}', 'VolumeController@postCreateEditBookshelf');
    Route::post('volumes/bookshelves/delete/{id}', 'VolumeController@postDeleteBookshelf');
    Route::post('volumes/bookshelves/books/{id}', 'VolumeController@postSortBooks');
    Route::post('volumes/bookshelves/sort', 'VolumeController@postSortBookshelves');

    // COLLECTIONS
    Route::get('collections', 'CollectionController@getCollectionIndex');
    Route::get('collections/create', 'CollectionController@getCreateCollection');
    Route::get('collections/edit/{id}', 'CollectionController@getEditCollection');
    Route::get('collections/delete/{id}', 'CollectionController@getDeleteCollection');
    Route::post('collections/create', 'CollectionController@postCreateEditCollection');
    Route::post('collections/edit/{id?}', 'CollectionController@postCreateEditCollection');
    Route::post('collections/delete/{id}', 'CollectionController@postDeleteCollection');

    // COLLECTION CATEGORIES
    Route::get('collections/collection-categories', 'CollectionController@getCollectionCategoryIndex');
    Route::get('collections/collection-categories/create', 'CollectionController@getCreateCollectionCategory');
    Route::get('collections/collection-categories/edit/{id}', 'CollectionController@getEditCollectionCategory');
    Route::get('collections/collection-categories/delete/{id}', 'CollectionController@getDeleteCollectionCategory');
    Route::post('collections/collection-categories/create', 'CollectionController@postCreateEditCollectionCategory');
    Route::post('collections/collection-categories/edit/{id?}', 'CollectionController@postCreateEditCollectionCategory');
    Route::post('collections/collection-categories/delete/{id}', 'CollectionController@postDeleteCollectionCategory');
    Route::post('collections/collection-categories/sort', 'CollectionController@postSortCollectionCategory');

    // DAILIES
    Route::get('dailies', 'DailyController@getIndex');
    Route::get('dailies/create', 'DailyController@getCreateDaily');
    Route::get('dailies/edit/{id}', 'DailyController@getEditDaily');
    Route::get('dailies/delete/{id}', 'DailyController@getDeleteDaily');
    Route::post('dailies/create', 'DailyController@postCreateEditDaily');
    Route::post('dailies/edit/{id?}', 'DailyController@postCreateEditDaily');
    Route::post('dailies/delete/{id}', 'DailyController@postDeleteDaily');
    Route::post('dailies/sort', 'DailyController@postSortDaily');

    // REFERRALS
    Route::get('referrals', 'ReferralController@getIndex');
    Route::get('referrals/create', 'ReferralController@getCreate');
    Route::get('referrals/edit/{id}', 'ReferralController@getEdit');
    Route::get('referrals/delete/{id}', 'ReferralController@getDelete');
    Route::post('referrals/create', 'ReferralController@postCreateEdit');
    Route::post('referrals/edit/{id?}', 'ReferralController@postCreateEdit');
    Route::post('referrals/delete/{id}', 'ReferralController@postDelete');

    // BORDERS
    Route::get('border-categories', 'BorderController@getIndex');
    Route::get('border-categories/create', 'BorderController@getCreateBorderCategory');
    Route::get('border-categories/edit/{id}', 'BorderController@getEditBorderCategory');
    Route::get('border-categories/delete/{id}', 'BorderController@getDeleteBorderCategory');
    Route::post('border-categories/create', 'BorderController@postCreateEditBorderCategory');
    Route::post('border-categories/edit/{id?}', 'BorderController@postCreateEditBorderCategory');
    Route::post('border-categories/delete/{id}', 'BorderController@postDeleteBorderCategory');
    Route::post('border-categories/sort', 'BorderController@postSortBorderCategory');

    Route::get('borders', 'BorderController@getBorderIndex');
    Route::get('borders/create', 'BorderController@getCreateBorder');
    Route::get('borders/edit/{id}', 'BorderController@getEditBorder');
    Route::get('borders/delete/{id}', 'BorderController@getDeleteBorder');
    Route::post('borders/create', 'BorderController@postCreateEditBorder');
    Route::post('borders/edit/{id?}', 'BorderController@postCreateEditBorder');
    Route::post('borders/delete/{id}', 'BorderController@postDeleteBorder');

    Route::get('borders/edit/{border_id}/{type}s/create', 'BorderController@getCreateEditVariant');
    Route::get('borders/edit/{border_id}/{type}s/edit/{id}', 'BorderController@getCreateEditVariant');
    Route::post('borders/edit/{border_id}/{type}s/create', 'BorderController@postCreateEditVariant');
    Route::post('borders/edit/{border_id}/{type}s/edit/{id}', 'BorderController@postCreateEditVariant');

    Route::post('borders/item/{id}', 'BorderController@postCreateItem');

    // PERIODIC REWARDS
    Route::post('periodic-rewards/edit/{model}/{id}', 'PeriodicRewardsController@editPeriodicReward');

    Route::get('periodic-defaults', 'PeriodicRewardsController@getDefaultIndex');
    Route::get('periodic-defaults/create', 'PeriodicRewardsController@getCreateEditPeriodicDefault');
    Route::post('periodic-defaults/create', 'PeriodicRewardsController@postCreateEditPeriodicDefault');
    Route::get('periodic-defaults/edit/{id}', 'PeriodicRewardsController@getCreateEditPeriodicDefault');
    Route::post('periodic-defaults/edit/{id}', 'PeriodicRewardsController@postCreateEditPeriodicDefault');
    Route::get('periodic-defaults/delete/{id}', 'PeriodicRewardsController@getDeletePeriodicDefault');
    Route::post('periodic-defaults/delete/{id}', 'PeriodicRewardsController@postDeletePeriodicDefault');

    // Criteria
    Route::get('criteria', 'CriterionController@getIndex');
    Route::get('criteria/create', 'CriterionController@getCreateEditCriterion');
    Route::post('criteria/create', 'CriterionController@postCreateEditCriterion');
    Route::get('criteria/edit/{id}', 'CriterionController@getCreateEditCriterion');
    Route::post('criteria/edit/{id}', 'CriterionController@postCreateEditCriterion');
    Route::get('criteria/{id}/step', 'CriterionController@getCreateEditCriterionStep');
    Route::get('criteria/{id}/step/{step_id}', 'CriterionController@getCreateEditCriterionStep');
    Route::post('criteria/{id}/step', 'CriterionController@postCreateEditCriterionStep');
    Route::post('criteria/{id}/step/{step_id}', 'CriterionController@postCreateEditCriterionStep');
    Route::get('criteria/delete/{id}', 'CriterionController@getDeleteCriterion');
    Route::post('criteria/delete/{id}', 'CriterionController@postDeleteCriterion');
    Route::get('criteria/step/delete/{step_id}', 'CriterionController@getDeleteCriterionStep');
    Route::post('criteria/step/delete/{id}', 'CriterionController@postDeleteCriterionStep');
    Route::get('criteria/step/{step_id}/option/{id}', 'CriterionController@getCreateEditCriterionOption');
    Route::get('criteria/step/{step_id}/option', 'CriterionController@getCreateEditCriterionOption');
    Route::post('criteria/step/{step_id}/option', 'CriterionController@postCreateEditCriterionOption');
    Route::post('criteria/step/{step_id}/option/{id}', 'CriterionController@postCreateEditCriterionOption');
    Route::get('criteria/option/delete/{id}', 'CriterionController@getDeleteCriterionOption');
    Route::post('criteria/option/delete/{id}', 'CriterionController@postDeleteCriterionOption');

    Route::get('criteria-defaults', 'CriterionController@getDefaultIndex');
    Route::get('criteria-defaults/create', 'CriterionController@getCreateEditCriterionDefault');
    Route::post('criteria-defaults/create', 'CriterionController@postCreateEditCriterionDefault');
    Route::get('criteria-defaults/edit/{id}', 'CriterionController@getCreateEditCriterionDefault');
    Route::post('criteria-defaults/edit/{id}', 'CriterionController@postCreateEditCriterionDefault');
    Route::get('criteria-defaults/delete/{id}', 'CriterionController@getDeleteCriterionDefault');
    Route::post('criteria-defaults/delete/{id}', 'CriterionController@postDeleteCriterionDefault');
    // GAMES
    Route::get('games', 'GameController@getIndex');
    Route::get('games/create', 'GameController@getCreateGame');
    Route::get('games/edit/{id}', 'GameController@getEditGame');
    Route::get('games/delete/{id}', 'GameController@getDeleteGame');
    Route::post('games/create', 'GameController@postCreateEditGame');
    Route::post('games/edit/{id?}', 'GameController@postCreateEditGame');
    Route::post('games/delete/{id}', 'GameController@postDeleteGame');
    Route::post('games/sort', 'GameController@postSortGame');
    Route::post('games/data/add/{id}', 'GameController@postAddGameData');
    Route::post('games/data/edit/{id}', 'GameController@postEditGameData');

    Route::get('game-categories', 'GameController@getCategoryIndex');
    Route::get('game-categories/create', 'GameController@getCreateGameCategory');
    Route::get('game-categories/edit/{id}', 'GameController@getEditGameCategory');
    Route::get('game-categories/delete/{id}', 'GameController@getDeleteGameCategory');
    Route::post('game-categories/create', 'GameController@postCreateEditGameCategory');
    Route::post('game-categories/edit/{id?}', 'GameController@postCreateEditGameCategory');
    Route::post('game-categories/delete/{id}', 'GameController@postDeleteGameCategory');
    Route::post('game-categories/sort', 'GameController@postSortGameCategory');
});

// PAGES
Route::group(['prefix' => 'pages', 'middleware' => 'power:edit_pages'], function () {
    Route::get('/', 'PageController@getIndex');
    Route::get('create', 'PageController@getCreatePage');
    Route::get('edit/{id}', 'PageController@getEditPage');
    Route::get('delete/{id}', 'PageController@getDeletePage');
    Route::get('regen/{id}', 'PageController@getRegenPage');
    Route::post('create', 'PageController@postCreateEditPage');
    Route::post('edit/{id?}', 'PageController@postCreateEditPage');
    Route::post('delete/{id}', 'PageController@postDeletePage');
    Route::post('regen/{id}', 'PageController@postRegenPage');
});

// NEWS
Route::group(['prefix' => 'news', 'middleware' => 'power:manage_news'], function () {
    Route::get('/', 'NewsController@getIndex');
    Route::get('create', 'NewsController@getCreateNews');
    Route::get('edit/{id}', 'NewsController@getEditNews');
    Route::get('delete/{id}', 'NewsController@getDeleteNews');
    Route::get('regen/{id}', 'NewsController@getRegenNews');
    Route::post('create', 'NewsController@postCreateEditNews');
    Route::post('edit/{id?}', 'NewsController@postCreateEditNews');
    Route::post('delete/{id}', 'NewsController@postDeleteNews');
    Route::post('regen/{id}', 'NewsController@postRegenNews');
});

// USER ADS
Route::group(['prefix' => 'user_ads', 'middleware' => 'power:manage_user_ads'], function () {
    Route::get('/', 'UserAdsController@getIndex');
    Route::get('edit/{id}', 'UserAdsController@getEditUserAds');
    Route::get('delete/{id}', 'UserAdsController@getDeleteUserAds');
    Route::post('edit/{id?}', 'UserAdsController@postCreateEditUserAds');
    Route::post('delete/{id}', 'UserAdsController@postDeleteUserAds');
});

// SALES
Route::group(['prefix' => 'sales', 'middleware' => 'power:manage_sales'], function () {
    Route::get('/', 'SalesController@getIndex');
    Route::get('create', 'SalesController@getCreateSales');
    Route::get('edit/{id}', 'SalesController@getEditSales');
    Route::get('delete/{id}', 'SalesController@getDeleteSales');
    Route::post('create', 'SalesController@postCreateEditSales');
    Route::post('edit/{id?}', 'SalesController@postCreateEditSales');
    Route::post('delete/{id}', 'SalesController@postDeleteSales');

    Route::get('character/{slug}', 'SalesController@getCharacterInfo');
});

// SITE SETTINGS
Route::group(['prefix' => 'settings', 'middleware' => 'power:edit_site_settings'], function () {
    Route::get('/', 'SettingsController@getIndex');
    Route::post('{key}', 'SettingsController@postEditSetting');
});

// TEMPLATE TAGS
Route::group(['prefix' => 'templates', 'middleware' => 'power:edit_pages'], function () {
    Route::get('/', 'TemplateController@getIndex');
    Route::get('create', 'TemplateController@getCreateTemplate');
    Route::get('edit/{id}', 'TemplateController@getEditTemplate');
    Route::get('delete/{id}', 'TemplateController@getDeleteTemplate');
    Route::post('create', 'TemplateController@postCreateEditTemplate');
    Route::post('edit/{id?}', 'TemplateController@postCreateEditTemplate');
    Route::post('delete/{id}', 'TemplateController@postDeleteTemplate');
});

// AJAX SEARCH SETTINGS
Route::group(['prefix' => 'ajax-search', 'middleware' => 'power:edit_site_settings'], function () {
    Route::get('/', 'SettingsController@getAjaxSearchSettings');
    Route::post('edit', 'SettingsController@postEditAjaxSearchSettings');
});

// GRANTS
Route::group(['prefix' => 'grants', 'namespace' => 'Users', 'middleware' => 'power:edit_inventories'], function () {
    Route::get('user-currency', 'GrantController@getUserCurrency');
    Route::post('user-currency', 'GrantController@postUserCurrency');

    Route::get('items', 'GrantController@getItems');
    Route::post('items', 'GrantController@postItems');

    Route::get('pets', 'GrantController@getPets');
    Route::post('pets', 'GrantController@postPets');
    Route::get('pets/variants/{id}', 'GrantController@getPetVariants');
    Route::get('pets/evolutions/{id}', 'GrantController@getPetEvolutions');

    Route::get('item-search', 'GrantController@getItemSearch');

    Route::get('loot-tables', 'GrantController@getLootTables');
    Route::post('loot-tables', 'GrantController@postLootTables');

    Route::get('awards', 'GrantController@getAwards');
    Route::post('awards', 'GrantController@postAwards');

    Route::get('borders', 'GrantController@getBorders');
    Route::post('borders', 'GrantController@postBorders');

    Route::get('user-rewards', 'GrantController@getUserRewardGrant');
    Route::get('character-rewards', 'GrantController@getCharacterRewardGrant');
    Route::post('rewards/{type}', 'GrantController@postRewardGrant')->where('type', 'user|character');
});

// PETS
Route::group(['prefix' => 'pets', 'middleware' => 'power:edit_inventories'], function () {
    Route::post('pet/{id}', 'Data\PetController@postEditPetDrop');
});

// EVENT SETTINGS
Route::group(['prefix' => 'event-settings', 'middleware' => 'power:edit_inventories'], function () {
    Route::get('/', 'EventController@getEventSettings');
    Route::get('clear', 'EventController@getClearEventCurrency');
    Route::post('clear', 'EventController@postClearEventCurrency');
    Route::post('teams', 'EventController@postEventTeams');
});

// TRADES
Route::group(['prefix' => 'trades', 'middleware' => 'power:manage_submissions'], function () {
    Route::get('{type}', 'TradeController@getTradeQueue');
    Route::get('{id}', 'TradeController@getTradeInfo');
    Route::get('act/{id}/{action}', 'TradeController@getTradeModal');
    Route::post('{id}', 'TradeController@postTradeQueue');
});

// MASTERLIST
Route::group(['prefix' => 'masterlist', 'namespace' => 'Characters', 'middleware' => 'power:manage_characters'], function () {
    Route::get('create-character', 'CharacterController@getCreateCharacter');
    Route::post('create-character', 'CharacterController@postCreateCharacter');

    Route::get('get-number', 'CharacterController@getPullNumber');

    Route::get('transfers/{type}', 'CharacterController@getTransferQueue');
    Route::get('transfer/{id}', 'CharacterController@getTransferInfo');
    Route::get('transfer/act/{id}/{type}', 'CharacterController@getTransferModal');
    Route::post('transfer/{id}', 'CharacterController@postTransferQueue');

    Route::get('create-myo', 'CharacterController@getCreateMyo');
    Route::post('create-myo', 'CharacterController@postCreateMyo');

    Route::get('check-subtype', 'CharacterController@getCreateCharacterMyoSubtype');
    Route::get('get-warnings', 'CharacterController@getContentWarnings');
});
Route::group(['prefix' => 'character', 'namespace' => 'Characters', 'middleware' => 'power:edit_inventories'], function () {
    Route::post('{slug}/grant', 'GrantController@postCharacterCurrency');
    Route::post('{slug}/grant-items', 'GrantController@postCharacterItems');
    Route::post('{slug}/grant-awards', 'GrantController@postCharacterAwards');
});
Route::group(['prefix' => 'character', 'namespace' => 'Characters', 'middleware' => 'power:manage_characters'], function () {
    // IMAGES
    Route::get('{slug}/image', 'CharacterImageController@getNewImage');
    Route::post('{slug}/image', 'CharacterImageController@postNewImage');
    Route::get('image/subtype', 'CharacterImageController@getNewImageSubtype');

    Route::get('image/{id}/traits', 'CharacterImageController@getEditImageFeatures');
    Route::post('image/{id}/traits', 'CharacterImageController@postEditImageFeatures');
    Route::get('image/traits/subtype', 'CharacterImageController@getEditImageSubtype');

    Route::get('image/{id}/notes', 'CharacterImageController@getEditImageNotes');
    Route::post('image/{id}/notes', 'CharacterImageController@postEditImageNotes');

    Route::get('image/{id}/credits', 'CharacterImageController@getEditImageCredits');
    Route::post('image/{id}/credits', 'CharacterImageController@postEditImageCredits');

    Route::get('image/{id}/reupload', 'CharacterImageController@getImageReupload');
    Route::post('image/{id}/reupload', 'CharacterImageController@postImageReupload');

    Route::post('image/{id}/settings', 'CharacterImageController@postImageSettings');

    Route::get('image/{id}/active', 'CharacterImageController@getImageActive');
    Route::post('image/{id}/active', 'CharacterImageController@postImageActive');

    Route::get('image/{id}/delete', 'CharacterImageController@getImageDelete');
    Route::post('image/{id}/delete', 'CharacterImageController@postImageDelete');

    Route::post('{slug}/images/sort', 'CharacterImageController@postSortImages');

    Route::post('image/{id}/colours', 'CharacterImageController@postImageColours');

    // CHARACTER
    Route::get('{slug}/stats', 'CharacterController@getEditCharacterStats');
    Route::post('{slug}/stats', 'CharacterController@postEditCharacterStats');

    Route::get('{slug}/description', 'CharacterController@getEditCharacterDescription');
    Route::post('{slug}/description', 'CharacterController@postEditCharacterDescription');

    Route::get('{slug}/profile', 'CharacterController@getEditCharacterProfile');
    Route::post('{slug}/profile', 'CharacterController@postEditCharacterProfile');

    Route::get('{slug}/delete', 'CharacterController@getCharacterDelete');
    Route::post('{slug}/delete', 'CharacterController@postCharacterDelete');

    Route::post('{slug}/settings', 'CharacterController@postCharacterSettings');

    Route::post('{slug}/transfer', 'CharacterController@postTransfer');

    // LINEAGE
    Route::get('{slug}/lineage', 'CharacterLineageController@getEditCharacterLineage');
    Route::post('{slug}/lineage', 'CharacterLineageController@postEditCharacterLineage');
});
// Might rewrite these parts eventually so there's less code duplication...
Route::group(['prefix' => 'myo', 'namespace' => 'Characters', 'middleware' => 'power:manage_characters'], function () {
    // CHARACTER
    Route::get('{id}/stats', 'CharacterController@getEditMyoStats');
    Route::post('{id}/stats', 'CharacterController@postEditMyoStats');

    Route::get('{id}/description', 'CharacterController@getEditMyoDescription');
    Route::post('{id}/description', 'CharacterController@postEditMyoDescription');

    Route::get('{id}/profile', 'CharacterController@getEditMyoProfile');
    Route::post('{id}/profile', 'CharacterController@postEditMyoProfile');

    Route::get('{id}/delete', 'CharacterController@getMyoDelete');
    Route::post('{id}/delete', 'CharacterController@postMyoDelete');

    Route::post('{id}/settings', 'CharacterController@postMyoSettings');

    Route::post('{id}/transfer', 'CharacterController@postMyoTransfer');

    // LINEAGE
    Route::get('{id}/lineage', 'CharacterLineageController@getEditMyoLineage');
    Route::post('{id}/lineage', 'CharacterLineageController@postEditMyoLineage');
});

// RAFFLES
Route::group(['prefix' => 'raffles', 'middleware' => 'power:manage_raffles'], function () {
    Route::get('/', 'RaffleController@getRaffleIndex');
    Route::get('edit/group/{id?}', 'RaffleController@getCreateEditRaffleGroup');
    Route::post('edit/group/{id?}', 'RaffleController@postCreateEditRaffleGroup');
    Route::get('edit/raffle/{id?}', 'RaffleController@getCreateEditRaffle');
    Route::post('edit/raffle/{id?}', 'RaffleController@postCreateEditRaffle');
    Route::get('edit/reroll/{id}', 'RaffleController@getRerollTicket');
    Route::post('edit/reroll/{id}', 'RaffleController@rerollTicket');

    Route::get('view/{id}', 'RaffleController@getRaffleTickets');
    Route::post('view/ticket/{id}', 'RaffleController@postCreateRaffleTickets');
    Route::post('view/ticket/delete/{id}', 'RaffleController@postDeleteRaffleTicket');

    Route::get('roll/raffle/{id}', 'RaffleController@getRollRaffle');
    Route::post('roll/raffle/{id}', 'RaffleController@postRollRaffle');
    Route::get('roll/group/{id}', 'RaffleController@getRollRaffleGroup');
    Route::post('roll/group/{id}', 'RaffleController@postRollRaffleGroup');
});

// SUBMISSIONS
Route::group(['prefix' => 'submissions', 'middleware' => 'power:manage_submissions'], function () {
    Route::get('/', 'SubmissionController@getSubmissionIndex');
    Route::get('/{status}', 'SubmissionController@getSubmissionIndex')->where('status', 'pending|approved|rejected');
    Route::get('edit/{id}', 'SubmissionController@getSubmission');
    Route::post('edit/{id}/{action}', 'SubmissionController@postSubmission')->where('action', 'approve|reject|cancel');
});

// CLAIMS
Route::group(['prefix' => 'claims', 'middleware' => 'power:manage_submissions'], function () {
    Route::get('/', 'SubmissionController@getClaimIndex');
    Route::get('/{status}', 'SubmissionController@getClaimIndex')->where('status', 'pending|approved|rejected');
    Route::get('edit/{id}', 'SubmissionController@getClaim');
    Route::post('edit/{id}/{action}', 'SubmissionController@postSubmission')->where('action', 'approve|reject|cancel');
});

// SUBMISSIONS
Route::group(['prefix' => 'gallery', 'middleware' => 'power:manage_submissions'], function () {
    Route::get('/submissions', 'GalleryController@getSubmissionIndex');
    Route::get('/submissions/{status}', 'GalleryController@getSubmissionIndex')->where('status', 'pending|accepted|rejected');
    Route::get('/currency', 'GalleryController@getCurrencyIndex');
    Route::get('/currency/{status}', 'GalleryController@getCurrencyIndex')->where('status', 'pending|valued');
    Route::post('edit/{id}/{action}', 'GalleryController@postEditSubmission')->where('action', 'accept|reject|comment|move|value');
});

// REPORTS
Route::group(['prefix' => 'reports', 'middleware' => 'power:manage_reports'], function () {
    Route::get('/', 'ReportController@getReportIndex');
    Route::get('/{status}', 'ReportController@getReportIndex')->where('status', 'pending|assigned|assigned-to-me|closed');
    Route::get('edit/{id}', 'ReportController@getReport');
    Route::post('edit/{id}/{action}', 'ReportController@postReport')->where('action', 'assign|close');
});

// DESIGN APPROVALS
Route::group(['prefix' => 'designs', 'middleware' => 'power:manage_characters'], function () {
    Route::get('edit/{id}/{action}', 'DesignController@getDesignConfirmation')->where('action', 'cancel|approve|reject');
    Route::post('edit/{id}/{action}', 'DesignController@postDesign')->where('action', 'cancel|approve|reject');
    Route::post('vote/{id}/{action}', 'DesignController@postVote')->where('action', 'approve|reject');
});

Route::get('{type}/{status}', 'DesignController@getDesignIndex')->where('type', 'myo-approvals|design-approvals')->where('status', 'pending|approved|rejected');

// LIMITS
Route::group(['prefix' => 'limits', 'middleware' => 'power:manage_data'], function () {
    Route::post('/', 'LimitController@postCreateEditLimits');
});

// REWARDS
Route::group(['prefix' => 'rewards', 'middleware' => 'power:manage_data'], function () {
    Route::post('/', 'RewardController@postPopulateRewards');
});

// PAIRINGS
Route::group(['prefix' => 'pairings', 'middleware' => 'power:manage_raffles'], function () {
    Route::get('roller', 'PairingController@getRoller');
    Route::post('roller', 'PairingController@postRoll');
});
// MAPS
Route::group(['prefix' => 'maps', 'middleware' => 'power:manage_maps'], function () {
    Route::get('/', 'MapController@getMapIndex');
    Route::get('create', 'MapController@getCreateMap');
    Route::post('create', 'MapController@postCreateEditMap');
    Route::get('edit/{id}', 'MapController@getEditMap');
    Route::post('edit/{id}', 'MapController@postCreateEditMap');
    Route::get('delete/{id}', 'MapController@getDeleteMap');
    Route::post('delete/{id}', 'MapController@postDeleteMap');
    // LOCATIONS
    Route::get('locations/create/{map_id}', 'MapController@getCreateLocation');
    Route::post('locations/create/{map_id}', 'MapController@postCreateEditLocation');
    Route::get('locations/edit/{id}', 'MapController@getEditLocation');
    Route::post('locations/edit/{id}/{map_id}', 'MapController@postCreateEditLocation');
    Route::get('locations/delete/{id}', 'MapController@getDeleteLocation');
    Route::post('locations/delete/{id}', 'MapController@postDeleteLocation');
});

// WEATHER

Route::group(['prefix' => 'weather', 'namespace' => 'Data', 'middleware' => 'power:edit_data'], function () {
    // SEASONS
    Route::get('seasons', 'WeatherController@getIndex');
    Route::get('seasons/create', 'WeatherController@getCreateSeason');
    Route::get('seasons/edit/{id}', 'WeatherController@getEditSeason');
    Route::get('seasons/delete/{id}', 'WeatherController@getDeleteSeason');
    Route::get('seasons/roll/{id}', 'WeatherController@getRollSeason');
    Route::post('seasons/create', 'WeatherController@postCreateEditSeason');
    Route::post('seasons/edit/{id?}', 'WeatherController@postCreateEditSeason');
    Route::post('seasons/delete/{id}', 'WeatherController@postDeleteSeason');

    // WEATHER
    Route::get('weathers', 'WeatherController@getWeatherIndex');
    Route::get('weathers/create', 'WeatherController@getCreateWeather');
    Route::get('weathers/edit/{id}', 'WeatherController@getEditWeather');
    Route::get('weathers/delete/{id}', 'WeatherController@getDeleteWeather');
    Route::post('weathers/create', 'WeatherController@postCreateEditWeather');
    Route::post('weathers/edit/{id?}', 'WeatherController@postCreateEditWeather');
    Route::post('weathers/delete/{id}', 'WeatherController@postDeleteWeather');
});

// WORLD EXPANSION
Route::group(['prefix' => 'world',  'namespace' => 'World', 'middleware' => 'power:manage_world'], function () {
    // LOCATIONS
    Route::get('location-types', 'LocationController@getIndex');
    Route::get('location-types/create', 'LocationController@getCreateLocationType');
    Route::get('location-types/edit/{id}', 'LocationController@getEditLocationType');
    Route::get('location-types/delete/{id}', 'LocationController@getDeleteLocationType');
    Route::post('location-types/create', 'LocationController@postCreateEditLocationType');
    Route::post('location-types/edit/{id?}', 'LocationController@postCreateEditLocationType');
    Route::post('location-types/delete/{id}', 'LocationController@postDeleteLocationType');
    Route::post('location-types/sort', 'LocationController@postSortLocationType');

    Route::get('locations', 'LocationController@getLocationIndex');
    Route::get('locations/create', 'LocationController@getCreateLocation');
    Route::get('locations/edit/{id}', 'LocationController@getEditLocation');
    Route::get('locations/delete/{id}', 'LocationController@getDeleteLocation');
    Route::post('locations/create', 'LocationController@postCreateEditLocation');
    Route::post('locations/edit/{id?}', 'LocationController@postCreateEditLocation');
    Route::post('locations/delete/{id}', 'LocationController@postDeleteLocation');
    Route::post('locations/sort', 'LocationController@postSortLocation');

    // FAUNA
    Route::get('fauna-categories', 'FaunaController@getFaunaCategories');
    Route::get('fauna-categories/create', 'FaunaController@getCreateFaunaCategory');
    Route::get('fauna-categories/edit/{id}', 'FaunaController@getEditFaunaCategory');
    Route::get('fauna-categories/delete/{id}', 'FaunaController@getDeleteFaunaCategory');
    Route::post('fauna-categories/create', 'FaunaController@postCreateEditFaunaCategory');
    Route::post('fauna-categories/edit/{id?}', 'FaunaController@postCreateEditFaunaCategory');
    Route::post('fauna-categories/delete/{id}', 'FaunaController@postDeleteFaunaCategory');
    Route::post('fauna-categories/sort', 'FaunaController@postSortFaunaCategory');

    Route::get('faunas', 'FaunaController@getFaunaIndex');
    Route::get('faunas/create', 'FaunaController@getCreateFauna');
    Route::get('faunas/edit/{id}', 'FaunaController@getEditFauna');
    Route::get('faunas/delete/{id}', 'FaunaController@getDeleteFauna');
    Route::post('faunas/create', 'FaunaController@postCreateEditFauna');
    Route::post('faunas/edit/{id?}', 'FaunaController@postCreateEditFauna');
    Route::post('faunas/delete/{id}', 'FaunaController@postDeleteFauna');
    Route::post('faunas/sort', 'FaunaController@postSortFauna');

    // FLORA
    Route::get('flora-categories', 'FloraController@getFloraCategories');
    Route::get('flora-categories/create', 'FloraController@getCreateFloraCategory');
    Route::get('flora-categories/edit/{id}', 'FloraController@getEditFloraCategory');
    Route::get('flora-categories/delete/{id}', 'FloraController@getDeleteFloraCategory');
    Route::post('flora-categories/create', 'FloraController@postCreateEditFloraCategory');
    Route::post('flora-categories/edit/{id?}', 'FloraController@postCreateEditFloraCategory');
    Route::post('flora-categories/delete/{id}', 'FloraController@postDeleteFloraCategory');
    Route::post('flora-categories/sort', 'FloraController@postSortFloraCategory');

    Route::get('floras', 'FloraController@getFloraIndex');
    Route::get('floras/create', 'FloraController@getCreateFlora');
    Route::get('floras/edit/{id}', 'FloraController@getEditFlora');
    Route::get('floras/delete/{id}', 'FloraController@getDeleteFlora');
    Route::post('floras/create', 'FloraController@postCreateEditFlora');
    Route::post('floras/edit/{id?}', 'FloraController@postCreateEditFlora');
    Route::post('floras/delete/{id}', 'FloraController@postDeleteFlora');
    Route::post('floras/sort', 'FloraController@postSortFlora');

    // HISTORY
    Route::get('event-categories', 'EventController@getEventCategories');
    Route::get('event-categories/create', 'EventController@getCreateEventCategory');
    Route::get('event-categories/edit/{id}', 'EventController@getEditEventCategory');
    Route::get('event-categories/delete/{id}', 'EventController@getDeleteEventCategory');
    Route::post('event-categories/create', 'EventController@postCreateEditEventCategory');
    Route::post('event-categories/edit/{id?}', 'EventController@postCreateEditEventCategory');
    Route::post('event-categories/delete/{id}', 'EventController@postDeleteEventCategory');
    Route::post('event-categories/sort', 'EventController@postSortEventCategory');

    Route::get('events', 'EventController@getEventIndex');
    Route::get('events/create', 'EventController@getCreateEvent');
    Route::get('events/edit/{id}', 'EventController@getEditEvent');
    Route::get('events/delete/{id}', 'EventController@getDeleteEvent');
    Route::post('events/create', 'EventController@postCreateEditEvent');
    Route::post('events/edit/{id?}', 'EventController@postCreateEditEvent');
    Route::post('events/delete/{id}', 'EventController@postDeleteEvent');
    Route::post('events/sort', 'EventController@postSortEvent');

    // HISTORY
    Route::get('figure-categories', 'FigureController@getFigureCategories');
    Route::get('figure-categories/create', 'FigureController@getCreateFigureCategory');
    Route::get('figure-categories/edit/{id}', 'FigureController@getEditFigureCategory');
    Route::get('figure-categories/delete/{id}', 'FigureController@getDeleteFigureCategory');
    Route::post('figure-categories/create', 'FigureController@postCreateEditFigureCategory');
    Route::post('figure-categories/edit/{id?}', 'FigureController@postCreateEditFigureCategory');
    Route::post('figure-categories/delete/{id}', 'FigureController@postDeleteFigureCategory');
    Route::post('figure-categories/sort', 'FigureController@postSortFigureCategory');

    Route::get('figures', 'FigureController@getFigureIndex');
    Route::get('figures/create', 'FigureController@getCreateFigure');
    Route::get('figures/edit/{id}', 'FigureController@getEditFigure');
    Route::get('figures/delete/{id}', 'FigureController@getDeleteFigure');
    Route::post('figures/create', 'FigureController@postCreateEditFigure');
    Route::post('figures/edit/{id?}', 'FigureController@postCreateEditFigure');
    Route::post('figures/delete/{id}', 'FigureController@postDeleteFigure');
    Route::post('figures/sort', 'FigureController@postSortFigure');

    // FACTIONS
    Route::get('faction-types', 'FactionController@getIndex');
    Route::get('faction-types/create', 'FactionController@getCreateFactionType');
    Route::get('faction-types/edit/{id}', 'FactionController@getEditFactionType');
    Route::get('faction-types/delete/{id}', 'FactionController@getDeleteFactionType');
    Route::post('faction-types/create', 'FactionController@postCreateEditFactionType');
    Route::post('faction-types/edit/{id?}', 'FactionController@postCreateEditFactionType');
    Route::post('faction-types/delete/{id}', 'FactionController@postDeleteFactionType');
    Route::post('faction-types/sort', 'FactionController@postSortFactionType');

    Route::get('factions', 'FactionController@getFactionIndex');
    Route::get('factions/create', 'FactionController@getCreateFaction');
    Route::get('factions/edit/{id}', 'FactionController@getEditFaction');
    Route::get('factions/delete/{id}', 'FactionController@getDeleteFaction');
    Route::post('factions/create', 'FactionController@postCreateEditFaction');
    Route::post('factions/edit/{id?}', 'FactionController@postCreateEditFaction');
    Route::post('factions/delete/{id}', 'FactionController@postDeleteFaction');
    Route::post('factions/sort', 'FactionController@postSortFaction');

    // CONCEPTS
    Route::get('concept-categories', 'ConceptController@getConceptCategories');
    Route::get('concept-categories/create', 'ConceptController@getCreateConceptCategory');
    Route::get('concept-categories/edit/{id}', 'ConceptController@getEditConceptCategory');
    Route::get('concept-categories/delete/{id}', 'ConceptController@getDeleteConceptCategory');
    Route::post('concept-categories/create', 'ConceptController@postCreateEditConceptCategory');
    Route::post('concept-categories/edit/{id?}', 'ConceptController@postCreateEditConceptCategory');
    Route::post('concept-categories/delete/{id}', 'ConceptController@postDeleteConceptCategory');
    Route::post('concept-categories/sort', 'ConceptController@postSortConceptCategory');

    Route::get('concepts', 'ConceptController@getConceptIndex');
    Route::get('concepts/create', 'ConceptController@getCreateConcept');
    Route::get('concepts/edit/{id}', 'ConceptController@getEditConcept');
    Route::get('concepts/delete/{id}', 'ConceptController@getDeleteConcept');
    Route::post('concepts/create', 'ConceptController@postCreateEditConcept');
    Route::post('concepts/edit/{id?}', 'ConceptController@postCreateEditConcept');
    Route::post('concepts/delete/{id}', 'ConceptController@postDeleteConcept');
    Route::post('concepts/sort', 'ConceptController@postSortConcept');

    Route::get('glossary', 'GlossaryController@getGlossaryIndex');
    Route::post('glossary/toggle-setting', 'GlossaryController@postToggleSetting');
    Route::get('glossary/create', 'GlossaryController@getCreateEditTerm');
    Route::get('glossary/edit/{id}', 'GlossaryController@getCreateEditTerm');
    Route::post('glossary/create', 'GlossaryController@postCreateEditTerm');
    Route::post('glossary/edit/{id}', 'GlossaryController@postCreateEditTerm');
    Route::get('glossary/delete/{id}', 'GlossaryController@getDeleteTerm');
    Route::post('glossary/delete/{id}', 'GlossaryController@postDeleteTerm');
});

// MOD MAIL
Route::group(['prefix' => 'mail', 'middleware' => 'power:send_mod_mail'], function () {
    Route::get('/', 'ModMailController@getIndex');
    Route::get('view/{id}', 'ModMailController@getMail');
    Route::get('create', 'ModMailController@getCreateMail');
    Route::post('create', 'ModMailController@postCreateMail');
});
// SUPPORTER REWARDS
Route::group(['prefix' => 'supporter', 'middleware' => 'power:manage_patreon'], function () {
    Route::get('rewards', 'SupporterController@getRewardIndex');
    Route::get('rewards/create', 'SupporterController@getCreateReward');
    Route::get('rewards/edit/{id}', 'SupporterController@getEditReward');
    Route::post('rewards/create', 'SupporterController@postCreateReward');
    Route::post('rewards/edit/{id}', 'SupporterController@postEditReward');

    // KO-FI
    // SHOP ORDERS
    Route::get('rewards/ko-fi/shop-order/create', 'SupporterController@getCreateEditKofiShopOrder');
    Route::get('rewards/ko-fi/shop-order/edit/{id}', 'SupporterController@getCreateEditKofiShopOrder');
    Route::post('rewards/ko-fi/shop-order/create', 'SupporterController@postCreateEditKofiShopOrder');
    Route::post('rewards/ko-fi/shop-order/edit/{id}', 'SupporterController@postCreateEditKofiShopOrder');
    Route::post('rewards/ko-fi/shop-order/delete/{id}', 'SupporterController@postDeleteKofiShopOrder');
});
