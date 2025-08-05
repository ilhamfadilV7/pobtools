    <!-- ========== App Menu ========== -->
    <div class="app-menu navbar-menu">
        <!-- LOGO -->
        <div class="navbar-brand-box">
            <a href="index" class="logo logo-dark">
                <span class="logo-sm">
                    <img src="{{ URL::asset('build/images/logo-sm.png') }}" alt="" height="22">
                </span>
                <span class="logo-lg">
                    <img src="{{ URL::asset('build/images/logo-dark.png') }}" alt="" height="22">
                </span>
            </a>
            <a href="index" class="logo logo-light">
                <span class="logo-sm">
                    <img src="{{ URL::asset('build/images/logo-sm.png') }}" alt="" height="22">
                </span>
                <span class="logo-lg">
                    <img src="{{ URL::asset('build/images/logo-light.png') }}" alt="" height="22">
                </span>
            </a>
            <button type="button" class="btn btn-sm p-0 fs-3xl header-item float-end btn-vertical-sm-hover"
                id="vertical-hover">
                <i class="ri-record-circle-line"></i>
            </button>
        </div>
        <div id="scrollbar">
            <div class="container-fluid">

                <div id="two-column-menu">
                </div>
                <ul class="navbar-nav" id="navbar-nav">

                    <li class="menu-title"><span>@lang('translation.menu')</span></li>
                    <li class="nav-item">
                        <a class="nav-link menu-link collapsed" href="#sidebarDashboards" data-bs-toggle="collapse"
                            role="button" aria-expanded="false" aria-controls="sidebarDashboards">
                            <i class="ph-gauge"></i> <span>@lang('translation.dashboards')</span>
                        </a>
                        <div class="collapse menu-dropdown" id="sidebarDashboards">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="dashboard-analytics" class="nav-link" data-key="t-analytics">
                                        @lang('translation.analytics') </a>
                                </li>
                                <li class="nav-item">
                                    <a href="dashboard-crm" class="nav-link" data-key="t-crm"> @lang('translation.crm')</a>
                                </li>
                                <li class="nav-item">
                                    <a href="index" class="nav-link" data-key="t-ecommerce"> @lang('translation.ecommerce')</a>
                                </li>
                                <li class="nav-item">
                                    <a href="dashboard-learning" class="nav-link" data-key="t-learning">
                                        @lang('translation.learning')</a>
                                </li>
                                <li class="nav-item">
                                    <a href="dashboard-real-estate" class="nav-link" data-key="t-real-estate">
                                        @lang('translation.real-estate') </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link collapsed" href="#sidebarLayouts" data-bs-toggle="collapse"
                            role="button" aria-expanded="false" aria-controls="sidebarLayouts">
                            <i class="ph-layout"></i><span>@lang('translation.layouts')</span> <span
                                class="badge badge-pill bg-danger" data-key="t-hot">Hot</span>
                        </a>
                        <div class="collapse menu-dropdown" id="sidebarLayouts">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="layouts-horizontal" target="_blank" class="nav-link"
                                        data-key="t-horizontal">@lang('translation.horizontal')</a>
                                </li>
                                <li class="nav-item">
                                    <a href="layouts-detached" target="_blank" class="nav-link"
                                        data-key="t-detached">@lang('translation.detached')</a>
                                </li>
                                <li class="nav-item">
                                    <a href="layouts-two-column" target="_blank" class="nav-link"
                                        data-key="t-two-column">@lang('translation.two-column')</a>
                                </li>
                                <li class="nav-item">
                                    <a href="layouts-vertical-hovered" target="_blank" class="nav-link"
                                        data-key="t-hovered">@lang('translation.hovered')</a>
                                </li>
                            </ul>
                        </div>
                    </li>


                    <li class="nav-item">
                        <a href="apps-calendar" class="nav-link menu-link"> <i class="ph-calendar"></i> <span
                                data-key="t-calendar">Coming Soon ...</span> </a>
                    </li>

                    <li class="nav-item">
                        <a href="apps-chat" class="nav-link menu-link"> <i class="ph-chats"></i> <span
                                data-key="t-chat">Coming Soon ...</span> </a>
                    </li>

                    <li class="nav-item">
                        <a href="apps-email" class="nav-link menu-link"> <i class="ph-envelope"></i> <span
                                data-key="t-email">Coming Soon ...</span> </a>
                    </li>





































                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#sidebarMultilevel" data-bs-toggle="collapse"
                            role="button" aria-expanded="false" aria-controls="sidebarMultilevel">
                            <i class="ri-share-line"></i> <span>@lang('translation.multi-level')</span>
                        </a>
                        <div class="collapse menu-dropdown" id="sidebarMultilevel">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">@lang('translation.level-1.1')</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#sidebarAccount" class="nav-link" data-bs-toggle="collapse"
                                        role="button" aria-expanded="false"
                                        aria-controls="sidebarAccount">@lang('translation.level-1.2')
                                    </a>
                                    <div class="collapse menu-dropdown" id="sidebarAccount">
                                        <ul class="nav nav-sm flex-column">
                                            <li class="nav-item">
                                                <a href="#" class="nav-link">@lang('translation.level-2.1')</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="#sidebarCrm" class="nav-link" data-bs-toggle="collapse"
                                                    role="button" aria-expanded="false"
                                                    aria-controls="sidebarCrm">@lang('translation.level-2.2')
                                                </a>
                                                <div class="collapse menu-dropdown" id="sidebarCrm">
                                                    <ul class="nav nav-sm flex-column">
                                                        <li class="nav-item">
                                                            <a href="#" class="nav-link">@lang('translation.level-3.1')</a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a href="#" class="nav-link">@lang('translation.level-3.2')</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </li>

                </ul>
            </div>
            <!-- Sidebar -->
        </div>

        <div class="sidebar-background"></div>
    </div>
    <!-- Left Sidebar End -->
    <!-- Vertical Overlay-->
    <div class="vertical-overlay"></div>