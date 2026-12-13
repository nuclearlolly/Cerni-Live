<nav class="navbar navbar-expand-md navbar-dark bg-dark" id="headerNav">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img class="img-fluid img-move" style="max-height:30px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/122937104_rA1Tb70L2WlRJOp.png?1783153461">
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Left Side Of Navbar -->
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    @if (Auth::check() && Auth::user()->is_news_unread && Config::get('lorekeeper.extensions.navbar_news_notif'))
                        <a class="nav-link d-flex text-warning" href="{{ url('news') }}"><strong>News </strong><i class="fas fa-bell fa-shakealert-icon"></i></a>
                    @else
                        <a class="nav-link" href="{{ url('news') }}">News</a>
                    @endif
                </li>
                <li class="nav-item">
                    @if (Auth::check() && Auth::user()->is_sales_unread && Config::get('lorekeeper.extensions.navbar_news_notif'))
                        <a class="nav-link d-flex text-warning" href="{{ url('sales') }}"><strong>Sales </strong><i class="fas fa-bell fa-shakealert-icon"></i></a>
                    @else
                        <a class="nav-link" href="{{ url('sales') }}">Sales</a>
                    @endif
                </li>
                <li class="nav-item">
                    @if (Auth::check() && Auth::user()->is_raffles_unread && config('lorekeeper.extensions.navbar_news_notif'))
                        <a class="nav-link d-flex text-warning" href="{{ url('raffles') }}"><strong>Raffles </strong><i class="fas fa-bell fa-shakealert-icon"></i></a>
                    @else
                        <a class="nav-link" href="{{ url('raffles') }}">
                            Raffles
                        </a>
                    @endif
                </li>

                <li class="nav-item dropdown megaminimenu">
                    <a id="loreDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        Resources
                    </a>
                    <div class="dropdown-menu" aria-labelledby="inventoryDropdown">
                        <div class="p-2">
                            <div class="row">
                                <div class="col-sm-6">
                                    <h6 class="font-weight-bold text-uppercase text-center">ARPG Guides</h6>
                                    <div class="dropdown-divider"></div>
                                    <ul class="list-unstyled">
                                        <a class="dropdown-item" href="{{ url('info/Rules') }}"><i class="fas fa-list"></i> Rules</a>
                                        <a class="dropdown-item" href="{{ url('info/Guides') }}"><i class="fas fa-star"></i> Newbie Guides</a>
                                        <a class="dropdown-item" href="{{ url('faq') }}"><i class="fas fa-question"></i> FAQ</a>
                                        <a class="dropdown-item" href="{{ url('world') }}"><i class="fas fa-moon"></i> Encyclopedia</a>
                                    </ul>
                                </div>
                                <div class="col-sm-6">
                                    <h6 class="font-weight-bold text-uppercase text-center">Socials</h6>
                                    <div class="dropdown-divider"></div>
                                    <ul class="list-unstyled">
                                        <a class="dropdown-item" href="https://discord.gg/cs9eZaVVS4"><i class="fab fa-discord"></i> Discord Server</a>
                                        <a class="dropdown-item" href="https://ko-fi.com/cerni"><i class="fas fa-coffee"></i> Ko-fi</a>
                                        <a class="dropdown-item" href="https://acggoods.com/store/lollys-goodies?tab=all-items&category=Cerni+Merch"><i class="fas fa-shopping-cart"></i> Merch</a>
                                        <a class="dropdown-item" href="https://toyhou.se/~world/247045.cerni-arpg"><i class="fas fa-home"></i> Toyhouse</a>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                <li class="nav-item dropdown megamenu">
                    <a id="loreDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        World
                    </a>
                    <div class="dropdown-menu" aria-labelledby="inventoryDropdown">
                        <div class="p-2">
                            <div class="row">
                                <div class="col-sm-3">
                                    <h6 class="font-weight-bold text-uppercase text-center">Locations</h6>
                                    <div class="dropdown-divider"></div>
                                    <ul class="list-unstyled">
                                        <a class="dropdown-item" a href="{{ url('shops') }}"><i class="fas fa-coins"></i> Shops</a>
                                        <a class="dropdown-item" a href="{{ url('world/library') }}"><i class="fas fa-book"></i> Library</a>
                                        <a class="dropdown-item" a href="{{ url('gallery') }}"><i class="fas fa-palette"></i> Gallery</a>
                                        <div class="dropdown wip"> <i class="fas fa-lock"></i> Explore</div>
                                        {{-- ADD LATER <a class="dropdown-item" a href="{{ url('foraging') }}"><i class="fas fa-tree"></i> Explore</a> --}}
                                    </ul>
                                </div>
                                <div class="col-sm-3">
                                    <h6 class="font-weight-bold text-uppercase text-center">Species Guide</h6>
                                    <div class="dropdown-divider"></div>
                                    <ul class="list-unstyled">
                                        <a class="dropdown-item" a href="{{ url('Anatomy') }}"><i class="fas fa-paw"></i> Anatomy</a>
                                        <a class="dropdown-item" a href="https://www.cerniarpg.com/world/species/1/traits"><i class="fas fa-scroll"></i> Traits</a>
                                        <a class="dropdown-item" a href="{{ url('world/info') }}"><i class="fas fa-map"></i> World</a>
                                        <div class="dropdown wip"> <i class="fas fa-lock"></i> Breeding</div>
                                        {{-- ADD LATER <a class="dropdown-item" a href="{{ url('characters/pairings') }}"> <i class="fas fa-palette"></i> Breeding</a> --}}
                                    </ul>
                                </div>
                                <div class="col-sm-3">
                                    <h6 class="font-weight-bold text-uppercase text-center">Activities</h6>
                                    <div class="dropdown-divider"></div>
                                    <ul class="list-unstyled">
                                        <a class="dropdown-item" a href="{{ url('prompts/prompts') }}"><i class="fas fa-pen"></i> Prompts</a>
                                        <a class="dropdown-item" a href="{{ url('games') }}"><i class="fas fa-dice"></i> Arcade</a>
                                        <a class="dropdown-item" a href="{{ url('world/awards') }}"><i class="fas fa-award"></i> Awards</a>
                                        <div class="dropdown wip"> <i class="fas fa-lock"></i> Collections</div>
                                        {{-- ADD LATER <a class="dropdown-item" a href="{{ url('collection') }}"><i class="fas fa-book-open"></i> Collections</a> --}}
                                    </ul>
                                </div>
                                <div class="col-sm-3">
                                    <h6 class="font-weight-bold text-uppercase text-center">Masterlists</h6>
                                    <div class="dropdown-divider"></div>
                                    <ul class="list-unstyled">
                                        <a class="dropdown-item" a href="{{ url('users') }}"><i class="fas fa-users"></i> Users</a>
                                        <a class="dropdown-item" a href="{{ url('masterlist') }}"><i class="fas fa-star"></i> Cerni</a>
                                        <a class="dropdown-item" a href="{{ url('sublist/NPC') }}"><i class="fas fa-star"></i> NPCs</a>
                                        <a class="dropdown-item" a href="{{ url('world/pets') }}"><i class="fas fa-cat"></i> Pets</a>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>

            <!-- Right Side Of Navbar -->
            <ul class="navbar-nav ml-auto">
                @include('layouts._searchindexbar')
                <!-- Authentication Links -->
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                    </li>
                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                        </li>
                    @endif
                @else
                    @if (Auth::user()->isStaff)
                        <li class="nav-item d-flex">
                            <a class="nav-link position-relative display-inline-block" href="{{ url('admin') }}"><i class="fas fa-crown"></i>
                                @if (config('lorekeeper.extensions.admin_notifications') && Auth::user()->hasAdminNotification(Auth::user()))
                                    @if (Auth::user()->settings->admin_notifs_nr_size)
                                        <sup class="badge badge-danger">
                                            {{ Auth::user()->hasAdminNotification(Auth::user()) }}
                                        </sup>
                                    @else
                                        <span class="position-absolute rounded-circle bg-danger text-light" style="top: -2px; right: -5px; padding: 1px 6px 1px 6px; font-weight:bold; font-size: 0.8em; box-shadow: 1px 1px 1px rgba(0,0,0,.25);">
                                            {{ Auth::user()->hasAdminNotification(Auth::user()) }}
                                        </span>
                                    @endif
                                @endif
                            </a>
                        </li>
                    @endif
                    @if (Auth::user()->notifications_unread)
                        <li class="nav-item">
                            <a class="nav-link btn btn-secondary btn-sm" href="{{ url('notifications') }}"><span class="fas fa-envelope"></span> {{ Auth::user()->notifications_unread }}</a>
                        </li>
                    @endif

                    <li class="nav-item dropdown">
                        <a id="browseDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                            Submit
                        </a>

                        <div class="dropdown-menu" aria-labelledby="browseDropdown">
                            <a class="dropdown-item" href="{{ url('submissions/new') }}">
                                Submit Prompt
                            </a>
                            <a class="dropdown-item" href="{{ url('claims/new') }}">
                                Submit Claim
                            </a>
                            <a class="dropdown-item" href="{{ url('reports/new') }}">
                                Submit Report
                            </a>
                        </div>
                    </li>

                    <img src="/images/avatars/{{ Auth::user()->avatar }}" class="rounded text-center align-self-center" height="40" width="40" alt="{{ Auth::user()->name }}'s Avatar" />
                    <li class="nav-item dropdown megamenu">
                        <a id="loreDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre> {{ Auth::user()->name }} <span class="caret"></span></a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="inventoryDropdown">
                            <div class="p-2">
                                <div class="row">
                                    <div class="col-sm-3">
                                        <h6 class="font-weight-bold text-uppercase text-center">My Characters</h6>
                                        <div class="dropdown-divider"></div>
                                        <ul class="list-unstyled">
                                            <a class="dropdown-item" a href="{{ url('characters') }}"><i class="fas fa-star"></i> Characters</a>
                                            <a class="dropdown-item" a href="{{ url('characters/myos') }}"><i class="fas fa-heart"></i> MYO Slots</a>
                                            <a class="dropdown-item" a href="{{ url('pets') }}"> <i class="fas fa-cat"></i> My Pets</a>
                                            <a class="dropdown-item" a href="{{ url('characters/transfers/incoming') }}"><i class="fas fa-arrow-right"></i> Transfers</a>
                                        </ul>
                                    </div>
                                    <div class="col-sm-3">
                                        <h6 class="font-weight-bold text-uppercase text-center">My Stuff</h6>
                                        <div class="dropdown-divider"></div>
                                        <ul class="list-unstyled">
                                            <a class="dropdown-item" a href="{{ url('account/bookmarks') }}"><i class="fas fa-bookmark"></i> Bookmarks</a>
                                            <a class="dropdown-item" a href="{{ Auth::user()->url . '/character-designs' }}"><i class="fas fa-palette"></i> Designs</a>
                                            <a class="dropdown-item" a href="{{ url('inventory') }}"><i class="fas fa-box"></i> Inventory</a>
                                            <a class="dropdown-item" a href="{{ url('bank') }}"><i class="fas fa-piggy-bank"></i> Bank</a>
                                        </ul>
                                    </div>
                                    <div class="col-sm-3">
                                        <h6 class="font-weight-bold text-uppercase text-center">Redeem</h6>
                                        <div class="dropdown-divider"></div>
                                        <ul class="list-unstyled">
                                            <a class="dropdown-item" a href="{{ url('mail') }}"><i class="fas fa-inbox"></i> Mail</a>
                                            <a class="dropdown-item" a href="{{ url('redeem-code') }}"><i class="fas fa-code"></i> Redeem Code</a>
                                            <a class="dropdown-item" a href="{{ url('supporter') }}"><i class="fas fa-gifts"></i> Supporter Status</a>
                                            <a class="dropdown-item" a href="{{ url('trades/open') }}"><i class="fas fa-arrow-right"></i> Trades</a>

                                        </ul>
                                    </div>
                                    <div class="col-sm-3">
                                        <h6 class="font-weight-bold text-uppercase text-center">My Account</h6>
                                        <div class="dropdown-divider"></div>
                                        <ul class="list-unstyled">
                                            <a class="dropdown-item" a href="{{ Auth::user()->url }}"><i class="fas fa-user"></i> Profile</a>
                                            <a class="dropdown-item" a href="{{ url('notifications') }}"><i class="fas fa-bell"></i> Notifications</a>
                                            <a class="dropdown-item" a href="{{ url('account/settings') }}"><i class="fas fa-cog"></i> Settings</a>
                                            <a class="dropdown-item" a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i> {{ __('Logout') }}</a>
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                                @csrf
                                            </form>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                    </li>
                </ul>
            @endguest
            </ul>
        </div>
    </div>
</nav>
