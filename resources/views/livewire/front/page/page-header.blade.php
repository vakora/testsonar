<header id="header" class="main-header header header-fixed">
    <!-- Header Lower -->
    <div class="header-lower">
        <div class="themesflat-container w1700">
            <div class="row">
                <div class="col-lg-12">
                    <div class="flex inner-container justify-space align-center">
                        <!-- Logo Box -->
                        <div class="flex logo-box">
                            <div class="logo">
                                <a href="/" wire:navigate>
                                    @if ($siteLogo)
                                        <img src="{{ asset('storage/' . $siteLogo) }}" alt="{{ $siteTitle }}">
                                    @else
                                        <img src="{{ asset('assets/images/logo/logo.svg') }}" alt="Logo">
                                    @endif
                                </a>

                            </div>
                        </div>
                        <div class="flex nav-outer align-center">
                            <!-- Main Menu -->
                            <nav class="main-menu show navbar-expand-md">
                                <div class="clearfix navbar-collapse collapse" id="navbarSupportedContent">

                                    @php
                                        use Biostate\FilamentMenuBuilder\Models\Menu;
                                        use Biostate\FilamentMenuBuilder\Enums\MenuItemType;

                                        // Get the main menu and retrieve items in the proper tree order
                                        $mainMenu = Menu::where('slug', 'main-menu')->first();
                                        if ($mainMenu) {
                                            $menuItems = $mainMenu
                                                ->items()
                                                ->defaultOrder() // Uses the nested set ordering (_lft field)
                                                ->get()
                                                ->toTree(); // Convert to hierarchical structure
                                        } else {
                                            $menuItems = collect();
                                        }
                                    @endphp

                                    <ul class="clearfix navigation">
                                        @if ($menuItems && $menuItems->isNotEmpty())
                                            @foreach ($menuItems as $item)
                                                @php
                                                    // Determine the correct URL based on menu item type
                                                    $url = '#';
                                                    if ($item->type instanceof MenuItemType) {
                                                        if ($item->type->value === 'link') {
                                                            $url = $item->url ?? '#';
                                                        } elseif ($item->type->value === 'route') {
                                                            try {
                                                                // Parse route parameters if they exist
                                                                $params = [];
                                                                if (!empty($item->route_parameters)) {
                                                                    $params =
                                                                        json_decode($item->route_parameters, true) ?:
                                                                        [];
                                                                }
                                                                $url = route($item->route, $params);
                                                            } catch (\Exception $e) {
                                                                $url = '#';
                                                            }
                                                        } elseif ($item->type->value === 'model') {
                                                            $url = $item->model_link ?? '#';
                                                        }
                                                    }

                                                    // Determine if this is the current active item
                                                    $isCurrent =
                                                        request()->url() === $url || request()->fullUrlIs($url . '/*');
                                                @endphp

                                                <li
                                                    class="{{ $item->children->isNotEmpty() ? 'dropdown2' : '' }} {{ $isCurrent ? 'current' : '' }} {{ $item->wrapper_class }}">
                                                    <a href="{{ $url }}" class="{{ $item->link_class }}"
                                                        wire:navigate target="{{ $item->target ?? '_self' }}">
                                                        {{ $item->name }}
                                                    </a>

                                                    @if ($item->children->isNotEmpty())
                                                        <ul>
                                                            @foreach ($item->children as $child)
                                                                @php
                                                                    // Determine the correct URL for child item
                                                                    $childUrl = '#';
                                                                    if ($child->type instanceof MenuItemType) {
                                                                        if ($child->type->value === 'link') {
                                                                            $childUrl = $child->url ?? '#';
                                                                        } elseif ($child->type->value === 'route') {
                                                                            try {
                                                                                // Parse route parameters if they exist
                                                                                $childParams = [];
                                                                                if (!empty($child->route_parameters)) {
                                                                                    $childParams =
                                                                                        json_decode(
                                                                                            $child->route_parameters,
                                                                                            true,
                                                                                        ) ?:
                                                                                        [];
                                                                                }
                                                                                $childUrl = route(
                                                                                    $child->route,
                                                                                    $childParams,
                                                                                );
                                                                            } catch (\Exception $e) {
                                                                                $childUrl = '#';
                                                                            }
                                                                        } elseif ($child->type->value === 'model') {
                                                                            $childUrl = $child->model_link ?? '#';
                                                                        }
                                                                    }

                                                                    // Determine if child is current active item
                                                                    $isChildCurrent =
                                                                        request()->url() === $childUrl ||
                                                                        request()->fullUrlIs($childUrl . '/*');
                                                                @endphp

                                                                <li
                                                                    class="{{ $isChildCurrent ? 'current' : '' }} {{ $child->wrapper_class }}">
                                                                    <a href="{{ $childUrl }}" wire:navigate
                                                                        class="{{ $child->link_class }}"
                                                                        target="{{ $child->target ?? '_self' }}">
                                                                        {{ $child->name }}
                                                                    </a>

                                                                    @if ($child->children->isNotEmpty())
                                                                        <ul>
                                                                            @foreach ($child->children as $grandchild)
                                                                                @php
                                                                                    // Determine the correct URL for grandchild item
                                                                                    $grandchildUrl = '#';
                                                                                    if (
                                                                                        $grandchild->type instanceof
                                                                                        MenuItemType
                                                                                    ) {
                                                                                        if (
                                                                                            $grandchild->type->value ===
                                                                                            'link'
                                                                                        ) {
                                                                                            $grandchildUrl =
                                                                                                $grandchild->url ?? '#';
                                                                                        } elseif (
                                                                                            $grandchild->type->value ===
                                                                                            'route'
                                                                                        ) {
                                                                                            try {
                                                                                                // Parse route parameters if they exist
                                                                                                $grandchildParams = [];
                                                                                                if (
                                                                                                    !empty(
                                                                                                        $grandchild->route_parameters
                                                                                                    )
                                                                                                ) {
                                                                                                    $grandchildParams =
                                                                                                        json_decode(
                                                                                                            $grandchild->route_parameters,
                                                                                                            true,
                                                                                                        ) ?:
                                                                                                        [];
                                                                                                }
                                                                                                $grandchildUrl = route(
                                                                                                    $grandchild->route,
                                                                                                    $grandchildParams,
                                                                                                );
                                                                                            } catch (\Exception $e) {
                                                                                                $grandchildUrl = '#';
                                                                                            }
                                                                                        } elseif (
                                                                                            $grandchild->type->value ===
                                                                                            'model'
                                                                                        ) {
                                                                                            $grandchildUrl =
                                                                                                $grandchild->model_link ??
                                                                                                '#';
                                                                                        }
                                                                                    }

                                                                                    // Determine if grandchild is current active item
                                                                                    $isGrandchildCurrent =
                                                                                        request()->url() ===
                                                                                            $grandchildUrl ||
                                                                                        request()->fullUrlIs(
                                                                                            $grandchildUrl . '/*',
                                                                                        );
                                                                                @endphp

                                                                                <li
                                                                                    class="{{ $isGrandchildCurrent ? 'current' : '' }} {{ $grandchild->wrapper_class }}">
                                                                                    <a href="{{ $grandchildUrl }}"
                                                                                        wire:navigate
                                                                                        class="{{ $grandchild->link_class }}"
                                                                                        target="{{ $grandchild->target ?? '_self' }}">
                                                                                        {{ $grandchild->name }}
                                                                                    </a>
                                                                                </li>
                                                                            @endforeach
                                                                        </ul>
                                                                    @endif
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </li>
                                            @endforeach
                                        @endif
                                    </ul>
                                </div>
                            </nav>
                            <!-- Main Menu End-->
                        </div>
                        <div class="flex header-account align-center register-btn">
                            @auth
                                <div class="register ml--18">
                                    <div class="flex align-center"
                                        style="background: #f1efef;padding: 3px 11px;border-radius: 5px;">
                                        <a href="{{ route('profile.index') }}" role="button"
                                            style="line-height: 40px;"><img style="margin-right:10px;"
                                                src="{{ asset('assets/images/avatar.png') }}"
                                                alt="">{{ auth()->user()->name }}</a>
                                    </div>
                                </div>
                            @endauth
                            @guest
                                <div class="flat-bt-top sc-btn-top ml--20">
                                    <a class="btn-icon-list" href="{{ route('login') }}">
                                        <span>ورود از دولت من</span>
                                        <img src="{{ asset('assets/images/ITOLogo.png') }}" alt="دولت من">
                                    </a>
                                </div>
                            @endguest
                        </div>
                        <div class="mobile-nav-toggler mobile-button">
                            <span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
