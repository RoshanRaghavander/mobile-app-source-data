<div class="sidebar">
    <div class="sidebar-inner">
        <div class="sidebar-logo">
            <a href="{{ setRoute('admin.dashboard') }}" class="sidebar-main-logo">
                <img src="{{ get_logo($basic_settings) }}" data-white_img="{{ get_logo($basic_settings,'white') }}"
                data-dark_img="{{ get_logo($basic_settings,'dark') }}" alt="logo">
            </a>
            <button class="sidebar-menu-bar">
                <i class="fas fa-exchange-alt"></i>
            </button>
        </div>
        <div class="sidebar-user-area">
            <div class="sidebar-user-thumb">
                <a href="{{ setRoute('admin.profile.index') }}"><img src="{{ get_image(Auth::user()->image,'admin-profile','profile') }}" alt="user"></a>
            </div>
            <div class="sidebar-user-content">
                <h6 class="title">{{ Auth::user()->fullname }}</h6>
                <span class="sub-title">{{ Auth::user()->getRolesString() }}</span>
            </div>
        </div>
        @php
            $current_route = Route::currentRouteName();
        @endphp
        <div class="sidebar-menu-wrapper">
            <ul class="sidebar-menu">

                @include('admin.components.side-nav.link',[
                    'route'     => 'admin.dashboard',
                    'title'     =>  __("Dashboard"),
                    'icon'      => "menu-icon las la-rocket",
                ])



                {{-- Section Default --}}
                @include('admin.components.side-nav.link-group',[
                    'group_title'       => __("Default"),
                    'group_links'       => [

                    'dropdown' => [
                        [
                            'title'     => __("State & City"),
                            'icon'      => "menu-icon las la-building",
                            'links'     => [
                                [
                                    'title'     => __("State"),
                                    'route'     => "admin.state.index",
                                ],
                                [
                                    'title'     => __("City"),
                                    'route'     => "admin.city.index",
                                ],
                                [
                                    'title'     => __("Time Schedule"),
                                    'route'     => "admin.service.schedule.index",
                                ]

                            ],
                        ],
                        [
                            'title'     => __("Service"),
                            'icon'      => "menu-icon las la-shopping-bag",
                            'links'     => [
                                [
                                    'title'     => __("Pending Service"),
                                    'route'     => "admin.service.pending",
                                ],
                                [
                                    'title'     => __("Active Service"),
                                    'route'     => "admin.service.active",
                                ],
                                [
                                    'title'     => __("Canceled Service"),
                                    'route'     => "admin.service.canceled",
                                ],
                                [
                                    'title'     => __("All Service"),
                                    'route'     => "admin.service.index",
                                ]

                            ],
                        ],
                    ],


                        [
                            'title'     => __("Category"),
                            'route'     => "admin.category.index",
                            'icon'      => "menu-icon las la-list",
                        ],
                        [
                            'title'     => __("Coupon Code"),
                            'route'     => "admin.coupon.index",
                            'icon'      => "menu-icon las la-tag",
                        ],
                        [
                            'title'     => __("Setup Currency"),
                            'route'     => "admin.currency.index",
                            'icon'      => "menu-icon las la-coins",
                        ],
                        [
                            'title'     => __("Fees & Charges"),
                            'route'     => "admin.trx.settings.index",
                            'icon'      => "menu-icon las la-wallet",
                        ]
                    ]
                ])


                {{-- Section Transaction & Logs --}}
                @include('admin.components.side-nav.link-group',[
                    'group_title'       => __("Transactions & Logs"),
                    'group_links'       => [
                        'dropdown'      => [
                            [
                                'title'     => __("Money Out Logs"),
                                'icon'      => "menu-icon las la-sign-out-alt",
                                'links'     => [
                                    [
                                        'title'     => __("Pending Logs"),
                                        'route'     => "admin.money.out.pending",
                                    ],
                                    [
                                        'title'     => __("Completed Logs"),
                                        'route'     => "admin.money.out.complete",
                                    ],
                                    [
                                        'title'     => __("Canceled Logs"),
                                        'route'     => "admin.money.out.canceled",
                                    ],
                                    [
                                        'title'     => __("All Logs"),
                                        'route'     => "admin.money.out.index",
                                    ]

                                ],
                            ],
                            [
                                'title'     => __("Pickup Order Logs"),
                                'icon'      => "menu-icon las la-crosshairs",
                                'links'     => [
                                    [
                                        'title'     => __("Processing logs"),
                                        'route'     => "admin.pickup.order.processing",
                                    ],
                                    [
                                        'title'     => __("Pending Logs"),
                                        'route'     => "admin.pickup.order.pending",
                                    ],
                                    [
                                        'title'     => __("Completed Logs"),
                                        'route'     => "admin.pickup.order.complete",
                                    ],
                                    [
                                        'title'     => __("Canceled Logs"),
                                        'route'     => "admin.pickup.order.canceled",
                                    ],
                                    [
                                        'title'     => __("All Logs"),
                                        'route'     => "admin.pickup.order.index",
                                    ]

                                ],
                            ],
                            [
                                'title'             => __("Delivery Order Log"),
                                'icon'              => "menu-icon las la-paper-plane",
                                'links'     => [
                                    [
                                        'title'     => __("Processing logs"),
                                        'route'     => "admin.delivery.order.processing",
                                    ],
                                    [
                                        'title'     => __("Pending Logs"),
                                        'route'     => "admin.delivery.order.pending",
                                    ],
                                    [
                                        'title'     => __("Completed Logs"),
                                        'route'     => "admin.delivery.order.complete",
                                    ],
                                    [
                                        'title'     => __("Canceled Logs"),
                                        'route'     => "admin.delivery.order.canceled",
                                    ],
                                    [
                                        'title'     => __("All Logs"),
                                        'route'     => "admin.delivery.order.index",
                                    ]
                                ],
                            ],
                        ],

                    ]
                ])

                @include('admin.components.side-nav.link',[
                    'route'     => 'admin.service.order.index',
                    'title'     => __("Service Order"),
                    'icon'      => "menu-icon las la-cogs",
                ])


                {{-- Interface Panel --}}
                @include('admin.components.side-nav.link-group',[
                    'group_title'       => __("Interface Panel"),
                    'group_links'       => [
                        'dropdown'      => [
                            [
                                'title'     => __("User Care"),
                                'icon'      => "menu-icon las la-user-edit",
                                'links'     => [
                                    [
                                        'title'     => __("Active Users"),
                                        'route'     => "admin.users.active",
                                    ],
                                    [
                                        'title'     => __("Email Unverified"),
                                        'route'     => "admin.users.email.unverified",
                                    ],

                                    [
                                        'title'     => __("All Users"),
                                        'route'     => "admin.users.index",
                                    ],
                                    [
                                        'title'     => __("Email To Users"),
                                        'route'     => "admin.users.email.users",
                                    ],
                                    [
                                        'title'     => __("Banned Users"),
                                        'route'     => "admin.users.banned",
                                    ],
                                    [
                                        'title'     => "Add User",
                                        'route'     => "admin.users.create",
                                    ]
                                ],
                            ],
                            [
                                'title'     => __("Vendor Care"),
                                'icon'      => "menu-icon las la-user-edit",
                                'links'     => [
                                    [
                                        'title'     => __("Active Vendors"),
                                        'route'     => "admin.vendors.active",
                                    ],
                                    [
                                        'title'     => __("Email Unverified"),
                                        'route'     => "admin.vendors.email.unverified",
                                    ],
                                    [
                                        'title'     => __("KYC Unverified"),
                                        'route'     => "admin.vendors.kyc.unverified",
                                    ],
                                    [
                                        'title'     => __("All Vendors"),
                                        'route'     => "admin.vendors.index",
                                    ],
                                    [
                                        'title'     => __("Email To Vendors"),
                                        'route'     => "admin.vendors.email.vendors",
                                    ],
                                    [
                                        'title'     => __("Banned Vendors"),
                                        'route'     => "admin.vendors.banned",
                                    ],
                                    [
                                        'title'     => __("Add Vendor"),
                                        'route'     => "admin.vendors.create",
                                    ]
                                ],
                            ],
                            [
                                'title'             => __("Admin Care"),
                                'icon'              => "menu-icon las la-user-shield",
                                'links'     => [
                                    [
                                        'title'     => __("All Admin"),
                                        'route'     => "admin.admins.index",
                                    ],
                                    [
                                        'title'     => __("Admin Role"),
                                        'route'     => "admin.admins.role.index",
                                    ],
                                    [
                                        'title'     => __("Role Permission"),
                                        'route'     => "admin.admins.role.permission.index",
                                    ],
                                    [
                                        'title'     => __("Email To Admin"),
                                        'route'     => "admin.admins.email.admins",
                                    ]
                                ],
                            ],
                        ],

                    ]
                ])


                @include('admin.components.side-nav.link',[
                    'route'     => 'admin.subscriber.index',
                    'title'     => __("Subscriber"),
                    'icon'      => "menu-icon las la-user-check",
                ])

                @include('admin.components.side-nav.link',[
                    'route'     => 'admin.contact.messages.index',
                    'title'     => __("Contact Messages"),
                    'icon'      => "menu-icon las la-envelope",
                ])

                {{-- Section Settings --}}
                @include('admin.components.side-nav.link-group',[
                    'group_title'       => __("Settings"),
                    'group_links'       => [
                        'dropdown'      => [
                            [
                                'title'     => __("Web Settings"),
                                'icon'      => "menu-icon lab la-safari",
                                'links'     => [
                                    [
                                        'title'     => __("Basic Settings"),
                                        'route'     => "admin.web.settings.basic.settings",
                                    ],
                                    [
                                        'title'     => __("Storage Settings"),
                                        'route'     => "admin.storage.settings.index",
                                    ],
                                    [
                                        'title'     => __("Image Assets"),
                                        'route'     => "admin.web.settings.image.assets",
                                    ],
                                    [
                                        'title'     => __("Setup SEO"),
                                        'route'     => "admin.web.settings.setup.seo",
                                    ]
                                ],
                            ],
                            [
                                'title'             => __("App Settings"),
                                'icon'              => "menu-icon las la-mobile",
                                'links'     => [
                                    [
                                        'title'     => __("Splash Screen"),
                                        'route'     => "admin.app.settings.splash.screen",
                                    ],
                                    [
                                        'title'     => __("Onboard Screen"),
                                        'route'     => "admin.app.settings.onboard.screens",
                                    ],
                                    [
                                        'title'     => __("App Urls"),
                                        'route'     => "admin.app.settings.urls",
                                    ],
                                ],
                            ],
                        ],
                    ]
                ])

                @include('admin.components.side-nav.link',[
                    'route'     => 'admin.languages.index',
                    'title'     => __("Languages"),
                    'icon'      => "menu-icon las la-language",
                ])
                @include('admin.components.side-nav.link',[
                    'route'     => 'admin.system.maintenance.index',
                    'title'     => __("System Maintenance"),
                    'icon'      => "menu-icon las la-tools",
                ])

                {{-- Verification Center --}}
                @include('admin.components.side-nav.link-group',[
                    'group_title'       => __("Verification Center"),
                    'group_links'       => [
                        'dropdown'      => [
                            [
                                'title'     => __("Setup Email"),
                                'icon'      => "menu-icon las la-envelope-open-text",
                                'links'     => [
                                    [
                                        'title'     => __("Email Method"),
                                        'route'     => "admin.setup.email.config",
                                    ],

                                ],
                            ]
                        ],

                    ]
                ])

                @include('admin.components.side-nav.link',[
                    'route'     => 'admin.setup.kyc.index',
                    'title'     => __("Setup KYC"),
                    'icon'      => "menu-icon las la-clipboard-list",
                ])

                @if (admin_permission_by_name("admin.setup.sections.section"))
                    <li class="sidebar-menu-header"> {{ __("Setup Web Content") }} </li>
                    @php
                        $current_url = URL::current();

                        $setup_section_childs  = [
                            setRoute('admin.setup.sections.section','banner'),
                            setRoute('admin.setup.sections.section','how-to-work'),
                            setRoute('admin.setup.sections.section','faq'),
                            setRoute('admin.setup.sections.section','about'),
                            setRoute('admin.setup.sections.section','contact'),
                            setRoute('admin.setup.sections.section','testimonials'),
                            setRoute('admin.setup.sections.section','team'),
                            setRoute('admin.setup.sections.section','category-type'),
                            setRoute('admin.setup.sections.section','blog'),
                            setRoute('admin.setup.sections.section','vendor'),
                            setRoute('admin.setup.sections.section','vendor-app'),
                            setRoute('admin.setup.sections.section','footer'),
                            setRoute('admin.setup.sections.section','solutions'),
                            setRoute('admin.setup.sections.section','monitoring'),
                            setRoute('admin.setup.sections.section','best-item'),
                            setRoute('admin.setup.sections.section','latest-item'),
                            setRoute('admin.setup.sections.section','glance'),
                            setRoute('admin.setup.sections.section','intro'),
                        ];
                    @endphp

                    <li class="sidebar-menu-item sidebar-dropdown @if (in_array($current_url,$setup_section_childs)) active @endif">
                        <a href="javascript:void(0)">
                            <i class="menu-icon las la-terminal"></i>
                            <span class="menu-title"> {{ __("Setup Section") }} </span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li class="sidebar-menu-item">
                                <a href="{{ setRoute('admin.setup.sections.section','banner') }}" class="nav-link @if ($current_url == setRoute('admin.setup.sections.section','banner')) active @endif">
                                    <i class="menu-icon las la-ellipsis-h"></i>
                                    <span class="menu-title">{{ __("Banner Section") }}</span>
                                </a>
                                <a href="{{ setRoute('admin.setup.sections.section','how-to-work') }}" class="nav-link @if ($current_url == setRoute('admin.setup.sections.section','how-to-work')) active @endif">
                                    <i class="menu-icon las la-ellipsis-h"></i>
                                    <span class="menu-title"> {{ __("How To Work") }} </span>
                                </a>

                                <a href="{{ setRoute('admin.setup.sections.section','faq') }}" class="nav-link @if ($current_url == setRoute('admin.setup.sections.section','faq')) active @endif">
                                    <i class="menu-icon las la-ellipsis-h"></i>
                                    <span class="menu-title"> {{ __("FAQ Section") }} </span>
                                </a>

                                <a href="{{ setRoute('admin.setup.sections.section','about') }}" class="nav-link @if ($current_url == setRoute('admin.setup.sections.section','about')) active @endif">
                                    <i class="menu-icon las la-ellipsis-h"></i>
                                    <span class="menu-title"> {{ __("About Section") }} </span>
                                </a>

                                <a href="{{ setRoute('admin.setup.sections.section','contact') }}" class="nav-link @if ($current_url == setRoute('admin.setup.sections.section','contact')) active @endif">
                                    <i class="menu-icon las la-ellipsis-h"></i>
                                    <span class="menu-title"> {{ __("Contact Section") }} </span>
                                </a>

                                <a href="{{ setRoute('admin.setup.sections.section','testimonials') }}" class="nav-link @if ($current_url == setRoute('admin.setup.sections.section','testimonials')) active @endif">
                                    <i class="menu-icon las la-ellipsis-h"></i>
                                    <span class="menu-title"> {{ __("Testimonials") }}</span>
                                </a>
                                <a href="{{ setRoute('admin.setup.sections.section','team') }}" class="nav-link @if ($current_url == setRoute('admin.setup.sections.section','team')) active @endif">
                                    <i class="menu-icon las la-ellipsis-h"></i>
                                    <span class="menu-title"> {{ __("Team Section") }}</span>
                                </a>
                                <a href="{{ setRoute('admin.setup.sections.section','category-type') }}" class="nav-link @if ($current_url == setRoute('admin.setup.sections.section','category-type')) active @endif">
                                    <i class="menu-icon las la-ellipsis-h"></i>
                                    <span class="menu-title"> {{ __("Category Type") }}</span>
                                </a>
                                <a href="{{ setRoute('admin.setup.sections.section','blog') }}" class="nav-link @if ($current_url == setRoute('admin.setup.sections.section','blog')) active @endif">
                                    <i class="menu-icon las la-ellipsis-h"></i>
                                    <span class="menu-title"> {{ __("Blog Section") }}</span>
                                </a>

                                <a href="{{ setRoute('admin.setup.sections.section','vendor') }}" class="nav-link @if ($current_url == setRoute('admin.setup.sections.section','vendor')) active @endif">
                                    <i class="menu-icon las la-ellipsis-h"></i>
                                    <span class="menu-title"> {{ __("Vendor") }}</span>
                                </a>

                                <a href="{{ setRoute('admin.setup.sections.section','vendor-app') }}" class="nav-link @if ($current_url == setRoute('admin.setup.sections.section','vendor-app')) active @endif">
                                    <i class="menu-icon las la-ellipsis-h"></i>
                                    <span class="menu-title"> {{ __("vendor-app") }}</span>
                                </a>

                                <a href="{{ setRoute('admin.setup.sections.section','footer') }}" class="nav-link @if ($current_url == setRoute('admin.setup.sections.section','footer')) active @endif">
                                    <i class="menu-icon las la-ellipsis-h"></i>
                                    <span class="menu-title"> {{ __("Footer Section") }}</span>
                                </a>

                                <a href="{{ setRoute('admin.setup.sections.section','login-section') }}" class="nav-link @if ($current_url == setRoute('admin.setup.sections.section','login-section')) active @endif">
                                    <i class="menu-icon las la-ellipsis-h"></i>
                                    <span class="menu-title"> {{ __("Login Section") }} </span>
                                </a>
                                <a href="{{ setRoute('admin.setup.sections.section','register-section') }}" class="nav-link @if ($current_url == setRoute('admin.setup.sections.section','register-section')) active @endif">
                                    <i class="menu-icon las la-ellipsis-h"></i>
                                    <span class="menu-title"> {{ __("Register Section") }} </span>
                                </a>


                            </li>
                        </ul>
                    </li>
                @endif

                @include('admin.components.side-nav.link',[
                    'route'     => 'admin.setup.pages.index',
                    'title'     => __("Setup Pages"),
                    'icon'      => "menu-icon las la-file-alt",
                ])

                @include('admin.components.side-nav.link',[
                    'route'     => 'admin.useful.links.index',
                    'title'     => __("Useful Link"),
                    'icon'      => "menu-icon las la-link",
                ])
                @include('admin.components.side-nav.link',[
                    'route'     => 'admin.extensions.index',
                    'title'     => "Extensions",
                    'icon'      => "menu-icon las la-puzzle-piece",
                ])

                @if (admin_permission_by_name("admin.payment.gateway.view"))
                    <li class="sidebar-menu-header">{{ __("Payment Methods") }}</li>
                    @php
                        $payment_add_money_childs  = [
                            setRoute('admin.payment.gateway.view',['add-money','automatic']),
                            setRoute('admin.payment.gateway.view',['add-money','manual']),
                        ]
                    @endphp
                    <li class="sidebar-menu-item sidebar-dropdown @if (in_array($current_url,$payment_add_money_childs)) active @endif">
                        <a href="javascript:void(0)">
                            <i class="menu-icon las la-funnel-dollar"></i>
                            <span class="menu-title">{{ __("Payment Method") }}</span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li class="sidebar-menu-item">
                                <a href="{{ setRoute('admin.payment.gateway.view',['add-money','automatic']) }}" class="nav-link @if ($current_url == setRoute('admin.payment.gateway.view',['add-money','automatic'])) active @endif">
                                    <i class="menu-icon las la-ellipsis-h"></i>
                                    <span class="menu-title">{{ __("Automatic") }}</span>
                                </a>
                                <a href="{{ setRoute('admin.payment.gateway.view',['add-money','manual']) }}" class="nav-link @if ($current_url == setRoute('admin.payment.gateway.view',['add-money','manual'])) active @endif">
                                    <i class="menu-icon las la-ellipsis-h"></i>
                                    <span class="menu-title">{{ __("Manual") }}</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="sidebar-menu-item @if ($current_url == setRoute('admin.payment.gateway.view',['money-out','manual'])) active @endif">
                        <a href="{{ setRoute('admin.payment.gateway.view',['money-out','manual']) }}">
                            <i class="menu-icon las la-print"></i>
                            <span class="menu-title">{{ __("Money Out") }}</span>
                        </a>
                    </li>
                @endif

                {{-- Notifications --}}
                @include('admin.components.side-nav.link-group',[
                    'group_title'       => __("Notification"),
                    'group_links'       => [
                        'dropdown'      => [
                            [
                                'title'     => __("Push Notification"),
                                'icon'      => "menu-icon las la-bell",
                                'links'     => [
                                    [
                                        'title'     => __("Setup Notification"),
                                        'route'     => "admin.push.notification.config",
                                    ],
                                    [
                                        'title'     => "Send Notification",
                                        'route'     => "admin.push.notification.index",
                                    ]
                                ],
                            ]
                        ],

                    ]
                ])

                @php
                    $bonus_routes = [
                        'admin.cookie.index',
                        'admin.server.info.index',
                        'admin.cache.clear',
                    ];
                @endphp

                @if (admin_permission_by_name_array($bonus_routes))
                    <li class="sidebar-menu-header">{{ __("Bonus") }}</li>
                @endif

                @include('admin.components.side-nav.link',[
                    'route'     => 'admin.cookie.index',
                    'title'     => __("GDPR Cookie"),
                    'icon'      => "menu-icon las la-cookie-bite",
                ])

                @include('admin.components.side-nav.link',[
                    'route'     => 'admin.server.info.index',
                    'title'     => __("Server Info"),
                    'icon'      => "menu-icon las la-sitemap",
                ])
                @include('admin.components.side-nav.link',[
                    'route'     => 'admin.error.logs.index',
                    'title'     => __("Error Logs"),
                    'icon'      => "menu-icon las la-bug",
                ])
                @include('admin.components.side-nav.link',[
                    'route'     => 'admin.cache.clear',
                    'title'     => __("Clear Cache"),
                    'icon'      => "menu-icon las la-broom",
                ])
            </ul>
        </div>
    </div>
</div>
