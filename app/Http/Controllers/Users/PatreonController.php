<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\User\PatreonReward;
use App\Models\User\UserPatreon;
use App\Services\Patreon\PatreonManager;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Patreon\API;
use Patreon\OAuth;

class PatreonController extends Controller {
    /**
     * Setup.
     */
    public function __construct() {
        $this->client_id = config('lorekeeper.supporters.patreon.client_id');
        $this->client_secret = config('lorekeeper.supporters.patreon.client_secret');
        $this->access_token = UserPatreon::where('user_id', 0)->first()?->access_token;
        $this->redirect = url('patreon/link');

        $this->api = new API($this->access_token);
        $this->oauth = new OAuth($this->client_id, $this->client_secret);
    }

    /**
     * Index page, shows stats and an area to connect patreon.
     */
    public function getIndex() {
        // any vars we want to send to patreon
        $state = [];
        $state['final_page'] = url('patreon');

        // making link friendly - do not edit this line
        $state_param = '&state='.urlencode(base64_encode(json_encode($state)));

        // define oAuth redirect
        $href = 'https://www.patreon.com/oauth2/authorize?response_type=code&client_id='.$this->client_id.'&redirect_uri='.urlencode($this->redirect).$state_param;

        return view('supporter.patreon.index', [
            'user'    => Auth::user(),
            'href'    => $href,
            'patreon' => Auth::user()->patreon,
            'rewards' => PatreonReward::where('month', Carbon::now()->month)->get(),
            'month'   => Carbon::now()->format('F'),
        ]);
    }

    /**
     * Links an account when the user clicks the link button.
     * 
     * @param Request        $request
     * @param PatreonManager $service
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

                    return redirect()->to('patreon');
                }
            }
        }

        // if we get here, something went wrong
        flash('Something went wrong :(')->error();
        return redirect()->to('patreon');
    }

    /**
     * Shows refresh modal.
     */
    public function getRefresh() {
        return view('supporter.patreon._refresh');
    }

    /**
     * Post refresh.
     */
    public function postRefresh(PatreonManager $service) {
        if ($service->refresh(Auth::user())) {
            flash('Successfully refreshed!')->success();
        } else {
            foreach ($service->errors()->getMessages()['error'] as $error) {
                flash($error)->error();
            }
        }

        return redirect()->to('patreon');
    }

    /**************************************************************************************************
        CLAIMS
    **************************************************************************************************/

    public function claim(PatreonManager $service) {
        if ($service->claim(Auth::user())) {
            flash('Successfully claimed!')->success();
        } else {
            foreach ($service->errors()->getMessages()['error'] as $error) {
                flash($error)->error();
            }
        }

        return redirect()->to('patreon');
    }
}
