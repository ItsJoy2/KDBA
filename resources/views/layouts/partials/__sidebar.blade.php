
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

    {{-- Brand --}}
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <img
                src="{{ asset('assets/images/KDBA.png') }}"
                alt="KBA"
                class="brand-image opacity-75 shadow"
            >
            <span class="brand-text fw-light">KDBA</span>
        </a>
    </div>

    {{-- Sidebar Menu --}}
    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Main navigation">
            <ul class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                data-accordion="false"
                id="navigation">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- Users --}}
                @if(auth()->user()->hasPermission('users.view'))
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}"
                           class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Users</p>
                        </a>
                    </li>
                @endif

                {{-- Assistants --}}
                @if($hasAssistants)
                    <li class="nav-item">
                        <a href="{{ route('assistants.index') }}"
                           class="nav-link {{ request()->routeIs('assistants.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-person-workspace"></i>
                            <p>Assistants</p>
                        </a>
                    </li>
                @endif

                {{-- Product Management --}}
                @if(
                    auth()->user()->hasPermission('products.view') ||
                    auth()->user()->hasPermission('products.create')
                )
                    <li class="nav-item {{ request()->routeIs('products.*') ? 'menu-open' : '' }}">
                        <a href="#"
                           class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-box-seam-fill"></i>
                            <p>
                                Product Management
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            @if(auth()->user()->hasPermission('products.view'))
                                <li class="nav-item">
                                    <a href="{{ route('products.index') }}"
                                       class="nav-link {{ request()->routeIs('products.index', 'products.show') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>All Products</p>
                                    </a>
                                </li>
                            @endif

                            @if(auth()->user()->hasPermission('products.create'))
                                <li class="nav-item">
                                    <a href="{{ route('products.create') }}"
                                       class="nav-link {{ request()->routeIs('products.create') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Add Product</p>
                                    </a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif

                {{-- Shop --}}
                @unless(auth()->user()->roles()->where('slug', 'super-admin')->exists())
                    <li class="nav-item">
                        <a href="{{ route('shop.index') }}"
                           class="nav-link {{ request()->routeIs('shop.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-shop"></i>
                            <p>Shop</p>
                        </a>
                    </li>
                @endunless

                {{-- Order Management --}}
                @if(
                    auth()->user()->hasPermission('orders.view') ||
                    auth()->user()->hasPermission('products.buy')
                )
                    <li class="nav-item {{ request()->routeIs('orders.*') ? 'menu-open' : '' }}">
                        <a href="#"
                           class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-cart-fill"></i>
                            <p>
                                Order Management
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            @if(auth()->user()->hasPermission('orders.view'))
                                <li class="nav-item">
                                    <a href="{{ route('orders.index') }}"
                                       class="nav-link {{ request()->routeIs('orders.index', 'orders.show') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>All Orders</p>
                                    </a>
                                </li>
                            @endif

                            @if(auth()->user()->hasPermission('products.buy_for_others'))
                                <li class="nav-item">
                                    <a href="{{ route('orders.create') }}"
                                       class="nav-link {{ request()->routeIs('orders.create') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Place Order</p>
                                    </a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif

                {{-- ==================== VAKALATNAMA STICKERS ==================== --}}

                @php
                    $isVakalatnamaOrderPage = request()->routeIs(
                        'admin.vakalatnama.index',
                        'admin.vakalatnama.show',
                        'admin.vakalatnama.create',
                        'admin.vakalatnama.store',
                        'admin.vakalatnama.update',
                        'admin.vakalatnama.destroy',
                        'admin.vakalatnama.print',
                        'admin.vakalatnama.*.print',
                        'admin.vakalatnama.*.history'
                    );
                @endphp

                @if(
                    auth()->user()->hasPermission('vakalatnama.view') ||
                    auth()->user()->hasPermission('vakalatnama.view_all') ||
                    auth()->user()->hasPermission('vakalatnama.create') ||
                    auth()->user()->hasPermission('vakalatnama.print') ||
                    auth()->user()->hasPermission('vakalatnama.reprint') ||
                    auth()->user()->hasPermission('vakalatnama.settings') ||
                    auth()->user()->hasPermission('settings.manage')
                )
                    <li class="nav-item {{ $isVakalatnamaOrderPage ? 'menu-open' : '' }}">
                        <a href="#"
                           class="nav-link {{ $isVakalatnamaOrderPage ? 'active' : '' }}">
                            <i class="nav-icon bi bi-upc-scan"></i>
                            <p>
                                Vakalatnama Stickers
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            {{-- All Sticker Orders --}}
                            @if(
                                auth()->user()->hasPermission('vakalatnama.view') ||
                                auth()->user()->hasPermission('vakalatnama.view_all')
                            )
                                <li class="nav-item">
                                    <a href="{{ route('admin.vakalatnama.index') }}"
                                       class="nav-link {{ request()->routeIs('admin.vakalatnama.index', 'admin.vakalatnama.show') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>All Sticker Orders</p>
                                    </a>
                                </li>
                            @endif

                            {{-- Create Sticker Order --}}
                            @if(auth()->user()->hasPermission('vakalatnama.create'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.vakalatnama.create') }}"
                                       class="nav-link {{ request()->routeIs('admin.vakalatnama.create') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Create Sticker Order</p>
                                    </a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif

                {{-- Member's Own Vakalatnama Sticker Orders --}}
                @if(
                    in_array(auth()->user()->member_status, ['member'], true) &&
                    (
                        auth()->user()->hasPermission('vakalatnama.view') ||
                        auth()->user()->hasPermission('vakalatnama.create_own')
                    )
                )
                    <li class="nav-item">
                        <a href="{{ route('member.vakalatnama.index') }}"
                           class="nav-link {{ request()->routeIs('member.vakalatnama.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-upc-scan"></i>
                            <p>My Vakalatnama Stickers</p>
                        </a>
                    </li>
                @endif

                {{-- Member's Own Invoices --}}
                @if(in_array(auth()->user()->member_status, ['member', 'life_member'], true))
                    <li class="nav-item">
                        <a href="{{ route('member.invoices.index') }}"
                           class="nav-link {{ request()->routeIs('member.invoices.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-receipt"></i>
                            <p>My Invoices</p>
                        </a>
                    </li>
                @endif

                {{-- Member's Own Transactions --}}
                @if(
                    auth()->user()->hasPermission('transactions.view_own') &&
                    in_array(auth()->user()->member_status, ['member', 'life_member'], true)
                )
                    <li class="nav-item">
                        <a href="{{ route('member.transactions.index') }}"
                           class="nav-link {{ request()->routeIs('member.transactions.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-wallet2"></i>
                            <p>My Transactions</p>
                        </a>
                    </li>
                @endif

                {{-- ==================== TRANSACTIONS ==================== --}}

                @if(
                    auth()->user()->hasPermission('transactions.view_all') ||
                    auth()->user()->hasPermission('transactions.create') ||
                    auth()->user()->hasPermission('finance.reports') ||
                    auth()->user()->hasPermission('finance_categories.view')
                )
                    <li class="nav-item {{
                        request()->routeIs(
                            'admin.finance.transactions.*',
                            'admin.transaction-categories.*',
                            'admin.transactions.manual.*'
                        ) ? 'menu-open' : ''
                    }}">

                        <a href="#"
                           class="nav-link {{
                               request()->routeIs(
                                   'admin.finance.transactions.*',
                                   'admin.transaction-categories.*',
                                   'admin.transactions.manual.*'
                               ) ? 'active' : ''
                           }}">

                            <i class="nav-icon bi bi-wallet2"></i>

                            <p>
                                Transactions
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            {{-- All Transactions --}}
                            @if(auth()->user()->hasPermission('transactions.view_all'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.finance.transactions.index') }}"
                                       class="nav-link {{ request()->routeIs('admin.finance.transactions.*') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>All Transactions</p>
                                    </a>
                                </li>
                            @endif

                            {{-- Add Income / Expense --}}
                            @if(auth()->user()->hasPermission('transactions.create'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.transactions.manual.create') }}"
                                       class="nav-link {{ request()->routeIs('admin.transactions.manual.create') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Add Income / Expense</p>
                                    </a>
                                </li>
                            @endif

                            {{-- Transaction Categories --}}
                            @if(auth()->user()->hasPermission('finance_categories.view'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.transaction-categories.index') }}"
                                       class="nav-link {{ request()->routeIs('admin.transaction-categories.*') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Transaction Categories</p>
                                    </a>
                                </li>
                            @endif

                            {{-- Finance Reports --}}
                            @if(auth()->user()->hasPermission('finance.reports'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.finance.reports.index') }}"
                                       class="nav-link {{ request()->routeIs('admin.finance.reports.*') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Finance Reports</p>
                                    </a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif

                {{-- ==================== ALL INVOICES ==================== --}}

                @if(auth()->user()->hasPermission('invoices.view'))
                    <li class="nav-item">
                        <a href="{{ route('admin.invoices.index') }}"
                        class="nav-link {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-receipt"></i>
                            <p>All Invoices</p>
                        </a>
                    </li>
                @endif


                {{-- ==================== PAYMENT VERIFICATION ==================== --}}

                @if(auth()->user()->hasPermission('transactions.view'))
                    <li class="nav-item">
                        <a href="{{ route('admin.payment-transactions.index') }}"
                        class="nav-link {{ request()->routeIs('admin.payment-transactions.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-shield-check"></i>

                            <p>
                                Payment Verification

                                @if(($pendingPaymentRequestsCount ?? 0) > 0)
                                    <span class="badge bg-danger ms-auto">
                                        {{ $pendingPaymentRequestsCount > 99 ? '99+' : $pendingPaymentRequestsCount }}
                                    </span>
                                @endif
                            </p>
                        </a>
                    </li>
                @endif




                {{-- ==================== CMS MANAGEMENT ==================== --}}

                @php
                    $user = auth()->user();

                    $cmsPermissions = [
                        'cms.home.manage',
                        'cms.notices.manage',
                        'cms.gallery.manage',
                        'cms.committee.view',
                        'cms.committee.create',
                        'cms.committee.edit',
                        'cms.committee.delete',
                        'cms.designations.manage',
                        'cms.events.manage',
                        'cms.articles.create',
                        'cms.articles.edit_own',
                        'cms.articles.view_all',
                        'cms.articles.publish',
                        'cms.articles.approve',
                        'cms.articles.reject',
                        'cms.articles.delete',
                    ];

                    $canAccessCms = collect($cmsPermissions)
                        ->contains(fn ($permission) => $user->hasPermission($permission));

                    /*
                    |--------------------------------------------------------------------------
                    | Articles Permissions
                    |--------------------------------------------------------------------------
                    */

                    $canAccessArticles = collect([
                        'cms.articles.create',
                        'cms.articles.edit_own',
                        'cms.articles.view_all',
                        'cms.articles.publish',
                        'cms.articles.approve',
                        'cms.articles.reject',
                        'cms.articles.delete',
                    ])->contains(fn ($permission) => $user->hasPermission($permission));

                    /*
                    |--------------------------------------------------------------------------
                    | Committee Permissions
                    |--------------------------------------------------------------------------
                    */

                    $canAccessCommittee = collect([
                        'cms.committee.view',
                        'cms.committee.create',
                        'cms.committee.edit',
                        'cms.committee.delete',
                        'cms.designations.manage',
                    ])->contains(fn ($permission) => $user->hasPermission($permission));
                @endphp


                {{-- CMS SECTION TITLE --}}
                @if($canAccessCms)
                    <li class="nav-header text-uppercase">
                        CMS Management
                    </li>
                @endif


                {{-- ==================== HERO SLIDES ==================== --}}

                @if(auth()->user()->hasPermission('cms.home.manage'))
                    <li class="nav-item">
                        <a href="{{ route('admin.cms.home.hero-slides.index') }}"
                        class="nav-link {{ request()->routeIs('admin.cms.home.hero-slides.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-images"></i>
                            <p>Hero Slides</p>
                        </a>
                    </li>
                @endif


                {{-- ==================== ABOUT CONTENTS ==================== --}}

                @if($user->hasPermission('cms.home.manage'))
                    <li class="nav-item">
                        <a href="{{ route('admin.cms.about-contents.index') }}"
                        class="nav-link {{ request()->routeIs('admin.cms.about-contents.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-file-earmark-text"></i>
                            <p>About Contents</p>
                        </a>
                    </li>
                @endif


                {{-- ==================== NOTICES ==================== --}}

                @if($user->hasPermission('cms.notices.manage'))
                    <li class="nav-item">
                        <a href="{{ route('admin.cms.notices.index') }}"
                        class="nav-link {{ request()->routeIs('admin.cms.notices.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-megaphone"></i>
                            <p>Notices</p>
                        </a>
                    </li>
                @endif


                {{-- ==================== GALLERY ==================== --}}

                @if($user->hasPermission('cms.gallery.manage'))

                    @php
                        $galleryMenuActive = request()->routeIs(
                            'admin.cms.gallery.items.*',
                            'admin.cms.gallery.categories.*'
                        );
                    @endphp

                    <li class="nav-item {{ $galleryMenuActive ? 'menu-open' : '' }}">

                        <a href="#"
                        class="nav-link {{ $galleryMenuActive ? 'active' : '' }}">

                            <i class="nav-icon bi bi-images"></i>

                            <p>
                                Gallery
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            {{-- Gallery Albums --}}
                            <li class="nav-item">
                                <a href="{{ route('admin.cms.gallery.items.index') }}"
                                class="nav-link {{ request()->routeIs('admin.cms.gallery.items.*') ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Gallery Albums</p>
                                </a>
                            </li>

                            {{-- Gallery Categories --}}
                            <li class="nav-item">
                                <a href="{{ route('admin.cms.gallery.categories.index') }}"
                                class="nav-link {{ request()->routeIs('admin.cms.gallery.categories.*') ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Gallery Categories</p>
                                </a>
                            </li>

                        </ul>
                    </li>
                @endif


                {{-- ==================== EXECUTIVE COMMITTEE ==================== --}}

                @if($canAccessCommittee)
                    <li class="nav-item">
                        <a href="{{ route('admin.cms.committee.index') }}"
                        class="nav-link {{ request()->routeIs('admin.cms.committee.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-people"></i>
                            <p>Executive Committee</p>
                        </a>
                    </li>
                @endif


                {{-- ==================== ARTICLES ==================== --}}

                @if($canAccessArticles)
                    <li class="nav-item">
                        <a href="{{ route('admin.cms.articles.index') }}"
                        class="nav-link {{ request()->routeIs('admin.cms.articles.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-newspaper"></i>
                            <p>Articles</p>
                        </a>
                    </li>
                @endif


                {{-- ==================== EVENTS ==================== --}}

                @if($user->hasPermission('cms.events.manage'))

                    @php
                        $isEventMenuActive = request()->routeIs(
                            'admin.cms.events.*',
                            'admin.cms.event-categories.*'
                        );
                    @endphp

                    <li class="nav-item {{ $isEventMenuActive ? 'menu-open' : '' }}">

                        <a href="#"
                        class="nav-link {{ $isEventMenuActive ? 'active' : '' }}">

                            <i class="nav-icon bi bi-calendar-event"></i>

                            <p>
                                Events
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            {{-- All Events --}}
                            <li class="nav-item">
                                <a href="{{ route('admin.cms.events.index') }}"
                                class="nav-link {{ request()->routeIs('admin.cms.events.*') ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>All Events</p>
                                </a>
                            </li>

                            {{-- Event Categories --}}
                            <li class="nav-item">
                                <a href="{{ route('admin.cms.event-categories.index') }}"
                                class="nav-link {{ request()->routeIs('admin.cms.event-categories.*') ? 'active' : '' }}">

                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Event Categories</p>
                                </a>
                            </li>

                        </ul>
                    </li>
                @endif
                
                {{-- Leadership Messages --}}
                @if (auth()->user()?->hasPermission('cms.home.manage'))
                    <li class="nav-item">
                        <a href="{{ route('admin.cms.leadership-messages.create') }}"
                            class="nav-link {{ request()->routeIs('admin.cms.leadership-messages.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-person-video3"></i>
                            <p>Leadership Message</p>
                        </a>
                    </li>
                @endif

                {{-- ==================== SETTINGS ==================== --}}

                @if(
                    auth()->user()->hasPermission('fees.manage') ||
                    auth()->user()->hasPermission('gateways.manage') ||
                    auth()->user()->hasPermission('vakalatnama.settings') ||
                    auth()->user()->hasPermission('settings.manage') ||
                    auth()->user()->hasPermission('roles.view') ||
                    auth()->user()->hasPermission('cache.clear') ||
                    auth()->user()->roles()->where('slug', 'super-admin')->exists()
                )
                    <li class="nav-item {{
                        request()->routeIs(
                            'admin.membership-fees.*',
                            'admin.payment-gateways.*',
                            'admin.vakalatnama.settings',
                            'admin.vakalatnama.settings.update',
                            'roles.*',
                            'admin.system.cache.*'
                        ) ? 'menu-open' : ''
                    }}">

                        <a href="#"
                           class="nav-link {{
                               request()->routeIs(
                                   'admin.membership-fees.*',
                                   'admin.payment-gateways.*',
                                   'admin.vakalatnama.settings',
                                   'admin.vakalatnama.settings.update',
                                   'roles.*',
                                   'admin.system.cache.*'
                               ) ? 'active' : ''
                           }}">

                            <i class="nav-icon bi bi-gear-fill"></i>

                            <p>
                                Settings
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            {{-- Membership Fee Settings --}}
                            @if(auth()->user()->hasPermission('fees.manage'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.membership-fees.index') }}"
                                       class="nav-link {{ request()->routeIs('admin.membership-fees.*') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Membership Fees</p>
                                    </a>
                                </li>
                            @endif

                            {{-- Payment Gateways --}}
                            @if(auth()->user()->hasPermission('gateways.manage'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.payment-gateways.index') }}"
                                       class="nav-link {{ request()->routeIs('admin.payment-gateways.*') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Payment Gateways</p>
                                    </a>
                                </li>
                            @endif

                            {{-- Vakalatnama Sticker Settings --}}
                            @if(
                                auth()->user()->hasPermission('vakalatnama.settings') ||
                                auth()->user()->hasPermission('settings.manage')
                            )
                                <li class="nav-item">
                                    <a href="{{ route('admin.vakalatnama.settings') }}"
                                       class="nav-link {{ request()->routeIs('admin.vakalatnama.settings', 'admin.vakalatnama.settings.update') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Sticker Settings</p>
                                    </a>
                                </li>
                            @endif

                            {{-- Roles & Permissions --}}
                            @if(auth()->user()->hasPermission('roles.view'))
                                <li class="nav-item">
                                    <a href="{{ route('roles.index') }}"
                                       class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Roles & Permissions</p>
                                    </a>
                                </li>
                            @endif

                            {{-- Cache Management --}}
                            {{-- @if(
                                auth()->user()->hasPermission('cache.clear') ||
                                auth()->user()->roles()->where('slug', 'super-admin')->exists()
                            )
                                <li class="nav-item">
                                    <a href="{{ route('system.cache.index') }}"
                                       class="nav-link {{ request()->routeIs('admin.system.cache.*') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Cache Management</p>
                                    </a>
                                </li>
                            @endif --}}

                        </ul>
                    </li>
                @endif

                {{-- Cache Management --}}
                @if(
                    auth()->user()->hasPermission('cache.clear') ||
                    auth()->user()->roles()->where('slug', 'super-admin')->exists()
                )
                    <li class="nav-item">
                        <a href="{{ route('system.cache.index') }}"
                           class="nav-link {{ request()->routeIs('admin.system.cache.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-arrow-repeat"></i>
                            <p>Cache Management</p>
                        </a>
                    </li>
                @endif

            </ul>
        </nav>
    </div>
</aside>
