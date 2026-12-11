<?php

namespace App\Console\Commands;

use App\Models\Supporter\KofiLog;
use App\Services\Supporter\KofiManager;
use Illuminate\Console\Command;

class FulfilKofiShopOrders extends Command {
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fulfil-kofi-shop-orders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fulfils orders that are not claimed due to having no shop order associated to the record at time of creation.';

    /**
     * Create a new command instance.
     */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle() {
        // get all kofi logs where has_claimed = 0 and type = 'Shop Order'
        $logs = KofiLog::where('has_claimed', 0)->where('type', 'Shop Order')->get();
        $this->info('Found '.count($logs).' unclaimed shop orders.');

        $bar = $this->output->createProgressBar(count($logs));

        $bar->start();
        foreach ($logs as $log) {
            // get the shop order
            (new KofiManager)->claimKofiShopOrder($log);

            $bar->advance();
        }
        $bar->finish();

        $this->info("\nDone!");
    }
}
