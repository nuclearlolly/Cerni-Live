<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Supporter\KofiLog;
use App\Models\Supporter\SupporterReward;
use App\Services\Supporter\KofiManager;
use App\Services\Supporter\PatreonManager;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Log;
use Patreon\API;
use Patreon\OAuth;

class SupporterController extends Controller {
    /**
     * Setup.
     */
    public function __construct() {
        $this->client_id = config('lorekeeper.supporters.patreon.client_id');
        $this->client_secret = config('lorekeeper.supporters.patreon.client_secret');
        $this->redirect = url('supporter/patreon/link');

        $this->oauth = new OAuth($this->client_id, $this->client_secret);
    }

    /**
     * Gets supporter index page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function getIndex() {
        // update user kofis
        $user = Auth::user();
        $user->updateKofis();
        $user->checkPatreonRewards();

        return view('supporter.index', [
            'user' => $user,
        ]);
    }

    /**************************************************************************************************
     *
     * PATREON
     *
    **************************************************************************************************/

    /**
     * Index page, shows stats and an area to connect patreon.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function getPatreonIndex() {
        if (!config('lorekeeper.supporters.patreon.enabled')) {
            flash('Patreon is not supported.')->error();

            return redirect()->to('supporter');
        }

        $user = Auth::user();
        $user->checkPatreonRewards();

        // any vars we want to send to patreon
        $state = [];
        $state['final_page'] = url('supporter/patreon');

        // making link friendly - do not edit this line
        $state_param = '&state='.urlencode(base64_encode(json_encode($state)));

        // define oAuth redirect
        $href = 'https://www.patreon.com/oauth2/authorize?response_type=code&client_id='.$this->client_id.'&redirect_uri='.urlencode($this->redirect).$state_param;

        $rewards = SupporterReward::where('type', 'Subscription')->where(function ($query) {
            $query->where('month', Carbon::now()->month)
                ->orwhereNull('month');
        })->get();

        return view('supporter.patreon.index', [
            'user'    => Auth::user(),
            'href'    => $href,
            'month'   => Carbon::now()->format('F'),
            'patreon' => Auth::user()->patreon,
            'rewards' => $rewards,
        ]);
    }

    /**
     * Links an account when the user clicks the link button.
     */
    public function link(Request $request, PatreonManager $service) {
        $code = $request->code;
        if (isset($code) && $code != '') {
            $tokens = $this->oauth->get_tokens($code, $this->redirect);

            if (isset($tokens['access_token']) && $tokens['access_token'] != '') {
                // get the user's info using the access token
                $client = new API($tokens['access_token']);
                $patron_info = $client->fetch_user();

                if (is_array($patron_info)) {
                    if ($service->linkPatreon(Auth::user(), $patron_info, $tokens['access_token'], $tokens['refresh_token'])) {
                        flash('Successfully linked!')->success();
                    } else {
                        foreach ($service->errors()->getMessages()['error'] as $error) {
                            flash($error)->error();
                        }
                    }

                    return redirect()->to('supporter/patreon');
                }
            }
        }

        // if we get here, something went wrong
        flash('Something went wrong :(')->error();

        return redirect()->to('supporter/patreon');
    }

    /**
     * Shows refresh modal.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function getRefresh() {
        return view('supporter.patreon._refresh');
    }

    /**
     * Refreshes the user's patreon info.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function postRefresh(PatreonManager $service) {
        if ($service->refresh(Auth::user())) {
            flash('Successfully refreshed!')->success();
        } else {
            foreach ($service->errors()->getMessages()['error'] as $error) {
                flash($error)->error();
            }
        }

        return redirect()->to('supporter/patreon');
    }

    /**************************************************************************************************
     *
     * Ko-Fi
     *
    **************************************************************************************************/

    /**
     * Index page, shows stats. Ko-Fi does not have oAuth so there is no linking.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function getKofiIndex(Request $request) {
        if (!config('lorekeeper.supporters.kofi.enabled')) {
            flash('Ko-Fi is not supported.')->error();

            return redirect()->to('supporter');
        }

        // update user kofis
        $user = Auth::user();
        $user->updateKofis();
        $query = KofiLog::query()->where('user_id', $user->id);

        if ($request->get('type')) {
            $query->where('type', $request->get('type'));
        }

        $query->orderBy('created_at', 'desc');

        $rewards = SupporterReward::where('type', 'Subscription')->where(function ($query) {
            $query->where('month', Carbon::now()->month)
                ->orwhereNull('month');
        })->get();

        return view('supporter.kofi.index', [
            'user'         => $user,
            'kofis'        => $query->paginate(24)->appends($request->query()),
            'month'        => Carbon::now()->format('F'),
            'rewards'      => $rewards,
            'subscription' => $user->kofis()->where('type', 'Subscription')
                ->where('created_at', '>=', Carbon::now()->startOfMonth())
                ->where('created_at', '<=', Carbon::now()->endOfMonth())->first(),
        ]);
    }

    /**
     * Stores a kofi log.
     */
    public function postKofiWebhook(Request $request, KofiManager $service) {
        $data = json_decode($request->only('data')['data'], true);
        if ($service->addKofiLog($data)) {
            return response(200);
        } else {
            foreach ($service->errors()->getMessages()['error'] as $error) {
                Log::error(Carbon::now()->format('Y-m-d H:i:s').' - KOFI ERROR: '.$error);
                Log::error(Carbon::now()->format('Y-m-d H:i:s').' - KOFI DATA: '.json_encode($data));
            }

            return response(500);
        }
    }

    /**************************************************************************************************
     *
     * REWARD CLAIMS
     *
    **************************************************************************************************/

    /**
     * Claims a reward from the user's patreon.
     *
     * Patreon does not have donation / shop options, so we only have subscriptions.
     */
    public function claimPatreonRewards(PatreonManager $service) {
        if ($service->claimPatreonRewards(Auth::user())) {
            flash('Successfully claimed!')->success();
        } else {
            foreach ($service->errors()->getMessages()['error'] as $error) {
                flash($error)->error();
            }
        }

        return redirect()->to('supporter/patreon');
    }

    /**
     * Claims a reward from the user's kofi.
     *
     * This is for subscriptions only.
     */
    public function claimKofiSubRewards(Request $request, KofiManager $service) {
        if ($service->claimKofiSubRewards(Auth::user(), $request->get('type'))) {
            flash('Successfully claimed!')->success();
        } else {
            foreach ($service->errors()->getMessages()['error'] as $error) {
                flash($error)->error();
            }
        }

        return redirect()->to('supporter/ko-fi');
    }

    /**
     * Claims an old reward for ko-fi.
     *
     * @param mixed $id
     */
    public function claimOldKofiRewards(Request $request, KofiManager $service, $id) {
        if ($service->claimOldKofiRewards(Auth::user(), $id)) {
            flash('Successfully claimed!')->success();
        } else {
            foreach ($service->errors()->getMessages()['error'] as $error) {
                flash($error)->error();
            }
        }

        return redirect()->to('supporter/ko-fi');
    }
}
