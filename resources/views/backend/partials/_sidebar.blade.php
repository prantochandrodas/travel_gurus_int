<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar"
    data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px"
    data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
    <!--begin::Logo-->
    <div class="app-sidebar-logo px-6" id="kt_app_sidebar_logo">
        <!--begin::Logo image-->
        @php
            $company = \App\Models\GeneralSetting::first();
            $companyName = $company ? $company->name : '';
            $companyLogo = $company ? $company->logo : '';
            $branchId = session('branch_id'); // session থেকে branch_id নিলাম
            $branch = \App\Models\Branch::find($branchId);
            $branchName = $branch ? $branch->name : '';

            $user = auth()->user(); // logged-in user
            $userName = $user->name ?? '';
            $userImage = $user->photo;
        @endphp
        <a href="{{ route('admin.dashboard') }}">
            <img alt="Logo" src="{{ asset('uploads/logo/' . $companyLogo) }}"
                class="h-25px app-sidebar-logo-default" />
            <img alt="Logo" src="{{ asset('uploads/logo/' . $companyLogo) }}"
                class="h-20px app-sidebar-logo-minimize" />
        </a>
        <!--end::Logo image-->
        <!--begin::Sidebar toggle-->
        <!--begin::Minimized sidebar setup:
if (isset($_COOKIE["sidebar_minimize_state"]) && $_COOKIE["sidebar_minimize_state"] === "on") {
    1. "src/js/layout/sidebar.js" adds "sidebar_minimize_state" cookie value to save the sidebar minimize state.
    2. Set data-kt-app-sidebar-minimize="on" attribute for body tag.
    3. Set data-kt-toggle-state="active" attribute to the toggle element with "kt_app_sidebar_toggle" id.
    4. Add "active" class to to sidebar toggle element with "kt_app_sidebar_toggle" id.
}
-->
        <div id="kt_app_sidebar_toggle"
            class="app-sidebar-toggle btn btn-icon btn-shadow btn-sm btn-color-muted btn-active-color-primary body-bg h-30px w-30px position-absolute top-50 start-100 translate-middle rotate"
            data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body"
            data-kt-toggle-name="app-sidebar-minimize">
            <i class="ki-duotone ki-double-left fs-2 rotate-180">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </div>
        <!--end::Sidebar toggle-->
    </div>
    <!--end::Logo-->
    <!--begin::sidebar menu-->
    <div class="app-sidebar-menu overflow-hidden flex-column-fluid">
        <!--begin::Menu wrapper-->
        <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y " data-kt-scroll="true"
            data-kt-scroll-activate="true" data-kt-scroll-height="auto"
            data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
            data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">

            <!--begin::Menu-->
            <div class="menu menu-column menu-rounded menu-sub-indention px-3" id="#kt_app_sidebar_menu"
                data-kt-menu="true" data-kt-menu-expand="false">

                <div class="menu-item">
                    <div
                        style="display: flex;
                        flex-direction: column;
                        align-items: center;
                        padding: 15px 10px;
                        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                        border-radius: 10px;
                        margin: 10px 0;">
                        <!-- User Info Section -->
                        <div style="display: flex; align-items: center; width: 100%; margin-bottom: 10px;">
                            @if ($userImage)
                                <img src="{{ asset('uploads/users/' . $userImage) }}" alt="User Image"
                                    style="width: 40px;
                                    height: 40px;
                                    border-radius: 50%;
                                    object-fit: cover;
                                    margin-right: 12px;
                                    flex-shrink: 0;
                                    border: 2px solid rgba(255, 255, 255, 0.3);">
                            @else
                                <img src="{{ asset('uploads/default.png') }}" alt="User Image"
                                    style="width: 40px;
                                    height: 40px;
                                    border-radius: 50%;
                                    object-fit: cover;
                                    margin-right: 12px;
                                    flex-shrink: 0;
                                    border: 2px solid rgba(255, 255, 255, 0.3);">
                            @endif
                            <!-- User Image -->


                            <!-- User Name -->
                            <span class="menu-title text-white"
                                style="font-size: 16px;
                                font-weight: 600;
                                line-height: 1.3;
                                word-break: break-word;">
                                {{ $userName }}
                            </span>
                        </div>

                        <!-- Branch Name -->
                        <span class="menu-title text-white text-center"
                            style="font-size: 18px;
                            font-weight: 700;
                            margin-top: 5px;
                            word-break: break-word;">
                            {{ $branchName }}
                        </span>
                    </div>
                </div>





                <!--begin:Menu item-->
                <div class="menu-item pt-5">
                    <!--begin:Menu content-->
                    <div class="menu-content">
                        <span class="menu-heading fw-bold text-uppercase fs-7">{{ __('messages.settings') }}</span>
                    </div>
                    <!--end:Menu content-->
                </div>

                @if (check_permission(['dashboard']))
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ request()->is('admin') ? ' active' : '' }}"
                            href="{{ route('admin.dashboard') }}">
                            <span class="menu-icon">
                                <i class="ki-duotone ki-element-11 fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                    <span class="path3"></span>
                                    <span class="path4"></span>
                                </i>
                            </span>
                            <span class="menu-title">{{ __('messages.dashboard') }}</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                @endif


                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('destination.*') ? 'active' : '' }}"
                        href="{{ route('destination.index') }}">
                        <span class="menu-icon">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </span>
                        <span class="menu-title">Destination</span>
                    </a>
                    <!--end:Menu link-->
                </div>

                @if (check_permission([
                        'activities.list',
                        'activities.create',
                        'activities.edit',
                        'activities.delete',
                        'activities-attributes.list',
                        'activities-attributes.create',
                        'activities-attributes.edit',
                        'activities-attributes.delete',
                    ]))
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('activities.*') || request()->routeIs('activities-attributes.*') ? ' show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <span class="menu-icon">
                                <i class="fa-solid fa-list-check"></i>
                            </span>
                            <span class="menu-title">Activities </span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            @if (check_permission(['activities.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('activities.*') ? ' active' : '' }}"
                                        href="{{ route('activities.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Activities List</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            @if (check_permission(['activities-attributes.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('activities-attributes.*') ? ' active' : '' }}"
                                        href="{{ route('activities-attributes.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Activities Attributes</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            <!--begin:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                    <!--end:Menu item-->
                @endif

                @if (check_permission([
                        'visa.list',
                        'visa.list',
                        'visa.create',
                        'visa.edit',
                        'visa.delete',
                        'visa-category.list',
                        'visa-category.list',
                        'visa-category.create',
                        'visa-category.edit',
                        'visa-category.delete',
                    ]))


                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('visa-category.*') || request()->routeIs('visa.*') ? ' show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <span class="menu-icon">
                                <i class="fa-solid fa-earth-americas"></i>
                            </span>
                            <span class="menu-title">Visa </span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">

                            @if (check_permission(['visa-category.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('visa-category.*') ? ' active' : '' }}"
                                        href="{{ route('visa-category.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Visa Category</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            @if (check_permission(['visa.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('visa.*') ? ' active' : '' }}"
                                        href="{{ route('visa.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Visa List</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif





                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                    <!--end:Menu item-->
                @endif

                @if (check_permission([
                        'transport.list',
                        'transport.list',
                        'transport.create',
                        'transport.edit',
                        'transport.delete',
                        'transport-attributes.list',
                        'transport-attributes.list',
                        'transport-attributes.create',
                        'transport-attributes.edit',
                        'transport-attributes.delete',
                    ]))


                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('transport-attributes.*') || request()->routeIs('transport.*') ? ' show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <span class="menu-icon">
                                <i class="fa-solid fa-arrow-right-arrow-left"></i>
                            </span>
                            <span class="menu-title">Transport </span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">

                            @if (check_permission(['transport-attributes.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('transport-attributes.*') ? ' active' : '' }}"
                                        href="{{ route('transport-attributes.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Transport Attributes</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            @if (check_permission(['transport.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('transport.*') ? ' active' : '' }}"
                                        href="{{ route('transport.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Transport List</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif





                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                    <!--end:Menu item-->
                @endif

                @if (check_permission([
                        'hotels-attributes.list',
                        'hotels-attributes.list',
                        'hotels-attributes.create',
                        'hotels-attributes.edit',
                        'hotels-attributes.delete',
                        'hotels.list',
                        'hotels.list',
                        'hotels.create',
                        'hotels.edit',
                        'hotels.delete',
                    ]))
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('hotels-attributes.*') || request()->routeIs('hotel.*') ? ' show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <span class="menu-icon">
                                <i class="fa-solid fa-house"></i>
                            </span>
                            <span class="menu-title">Hotel </span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            @if (check_permission(['hotels-attributes.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('hotels-attributes.*') ? ' active' : '' }}"
                                        href="{{ route('hotels-attributes.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Hotel Attributes</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            @if (check_permission(['hotels.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('hotel.*') ? ' active' : '' }}"
                                        href="{{ route('hotel.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Hotel Information</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                    <!--end:Menu item-->
                @endif


                @if (check_permission([
                        'tour-attributes.list',
                        'tour-attributes.list',
                        'tour-attributes.create',
                        'tour-attributes.edit',
                        'tour-attributes.delete',
                        'tour-category.list',
                        'tour-category.list',
                        'tour-category.create',
                        'tour-category.edit',
                        'tour-category.delete',
                        'tour.list',
                        'tour.list',
                        'tour.create',
                        'tour.edit',
                        'tour.delete',
                    ]))


                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('tour-attributes.*') || request()->routeIs('tour-category.*') || request()->routeIs('tour.*') ? ' show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <span class="menu-icon">
                                <i class="fa-solid fa-umbrella"></i>
                            </span>
                            <span class="menu-title">Tour </span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            @if (check_permission(['tour-category.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('tour-category.*') ? ' active' : '' }}"
                                        href="{{ route('tour-category.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Tour Category</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            @if (check_permission(['tour-attributes.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('tour-attributes.*') ? ' active' : '' }}"
                                        href="{{ route('tour-attributes.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Tour Attributes</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            @if (check_permission(['tour.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('tour.*') ? ' active' : '' }}"
                                        href="{{ route('tour.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Tour Information</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                    <!--end:Menu item-->
                @endif

                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('advertisement.*') ? 'active' : '' }}"
                        href="{{ route('advertisement.index') }}">
                        <span class="menu-icon">
                            <i class="fa-solid fa-bullhorn"></i>
                        </span>
                        <span class="menu-title">Advertisement</span>
                    </a>
                    <!--end:Menu link-->
                </div>

                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('customer.*') ? 'active' : '' }}"
                        href="{{ route('customer.index') }}">
                        <span class="menu-icon">
                            <i class="fa-solid fa-users"></i>
                        </span>
                        <span class="menu-title">Customer</span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('staff.*') ? 'active' : '' }}"
                        href="{{ route('staff.index') }}">
                        <span class="menu-icon">
                            <i class="fa-solid fa-user-tie"></i>
                        </span>
                        <span class="menu-title">Staff</span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ request()->routeIs('agent.*') ? 'active' : '' }}"
                        href="{{ route('agent.index') }}">
                        <span class="menu-icon">
                            <i class="fa-solid fa-user-gear"></i>
                        </span>
                        <span class="menu-title">Agents</span>
                    </a>
                    <!--end:Menu link-->
                </div>

                @if (check_permission([
                        'blog.list',
                        'blog.list',
                        'blog.create',
                        'blog.edit',
                        'blog.delete',
                        'blog-category.list',
                        'blog-category.list',
                        'blog-category.create',
                        'blog-category.edit',
                        'blog-category.delete',
                    ]))


                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('blog-category.*') || request()->routeIs('blog.*') ? ' show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <span class="menu-icon">
                                <i class="fa-solid fa-note-sticky"></i>
                            </span>
                            <span class="menu-title">Blog </span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">

                            @if (check_permission(['blog-category.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('blog-category.*') ? ' active' : '' }}"
                                        href="{{ route('blog-category.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Blog Category</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            @if (check_permission(['blog.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('blog.*') ? ' active' : '' }}"
                                        href="{{ route('blog.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Blog List</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif





                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                    <!--end:Menu item-->
                @endif

                @if (check_permission([
                        'user.list',
                        'user.create',
                        'user.edit',
                        'user.delete',
                        'role.list',
                        'role.create',
                        'role.edit',
                        'role.delete',
                        'role.permissions',
                    ]))


                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('admin.user') || request()->routeIs('admin.role') || request()->routeIs('admin.role.create') || request()->routeIs('admin.role.edit') || request()->routeIs('admin.role.permissions') || request()->routeIs('admin.user') || request()->routeIs('admin.user.create') || request()->routeIs('admin.user.edit') ? ' show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <span class="menu-icon">
                                <i class="fa-solid fa-user"></i>
                            </span>
                            <span class="menu-title">{{ __('messages.user_management') }}</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            @if (check_permission(['user.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('admin.user') || request()->routeIs('admin.user.edit') ? ' active' : '' }}"
                                        href="{{ route('admin.user') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">{{ __('messages.user_list') }}</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            @if (check_permission(['user.create']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('admin.user.create') ? ' active' : '' }}"
                                        href="{{ route('admin.user.create') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">{{ __('messages.create_new_user') }}</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif

                            @if (check_permission(['role.list', 'role.create', 'role.edit', 'role.delete']))
                                <!--begin:Menu item-->
                                <div data-kt-menu-trigger="click"
                                    class="menu-item menu-accordion {{ request()->routeIs('admin.role.create') || request()->routeIs('admin.role') || request()->routeIs('admin.role.edit') ? ' show' : '' }}">
                                    <!--begin:Menu link-->
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">{{ __('messages.roles_management') }}</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <!--end:Menu link-->
                                    <!--begin:Menu sub-->
                                    <div class="menu-sub menu-sub-accordion">
                                        <!--begin:Menu item-->
                                        @if (check_permission(['role.list']))
                                            <div class="menu-item">
                                                <!--begin:Menu link-->
                                                <a class="menu-link {{ request()->routeIs('admin.role') || request()->routeIs('admin.role.edit') ? ' active' : '' }}"
                                                    href="{{ route('admin.role') }}">
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">{{ __('messages.roles_list') }}</span>
                                                </a>
                                                <!--end:Menu link-->
                                            </div>
                                        @endif
                                        <!--end:Menu item-->
                                        <!--begin:Menu item-->

                                        @if (check_permission(['role.create']))
                                            <div class="menu-item">
                                                <!--begin:Menu link-->
                                                <a class="menu-link {{ request()->is('admin/roles/create') ? ' active' : '' }}"
                                                    href="{{ route('admin.role.create') }}">
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span
                                                        class="menu-title">{{ __('messages.create_new_role') }}</span>
                                                </a>
                                                <!--end:Menu link-->
                                            </div>
                                        @endif
                                        <!--end:Menu item-->
                                    </div>
                                    <!--end:Menu sub-->
                                </div>
                                <!--end:Menu item-->
                            @endif
                            <!--begin:Menu item-->


                            @if (check_permission(['role.permissions']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->is('admin/roles/permissions') ? ' active' : '' }}"
                                        href="{{ route('admin.role.permissions') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">{{ __('messages.permissions') }}</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                    <!--end:Menu item-->
                @endif

                @if (check_permission([
                        'general.settings',
                        'branch.list',
                        'branch.create',
                        'branch.edit',
                        'branch.delete',
                        'branch.status',
                        'currency.list',
                        'currency.create',
                        'currency.edit',
                        'currency.delete',
                        'currency.status',
                        'country.list',
                        'country.create',
                        'country.edit',
                        'country.delete',
                        'country.status',
                    ]))
                    <!--begin:Menu item-->
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ request()->routeIs('country.index') || request()->routeIs('state.index') || request()->routeIs('city.index') || request()->routeIs('admin.user.profile') || request()->routeIs('admin.user.profile.edit') || request()->is('admin/settings/general', 'admin/settings/slider', 'admin/contact') || request()->routeIs('branch.index') ? ' show' : '' }}">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <span class="menu-icon">
                                <i class="fa-solid fa-gear fa-2x"></i>
                            </span>
                            <span class="menu-title">{{ __('messages.settings') }}</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            @if (check_permission(['country.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('country.index') ? ' active' : '' }}"
                                        href="{{ route('country.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Country</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            @if (check_permission(['state.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('state.index') ? ' active' : '' }}"
                                        href="{{ route('state.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">State</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            @if (check_permission(['city.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('city.index') ? ' active' : '' }}"
                                        href="{{ route('city.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">City</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            @if (check_permission(['branch.list']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('branch.index') ? ' active' : '' }}"
                                        href="{{ route('branch.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">{{ __('messages.branch') }}</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            @if (check_permission(['profile.view']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->routeIs('admin.user.profile') || request()->routeIs('admin.user.profile.edit') ? ' active' : '' }}"
                                        href="{{ route('admin.user.profile') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">{{ __('messages.profile') }}</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif
                            @if (check_permission(['general.settings']))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link {{ request()->is('admin/settings/general') ? ' active' : '' }}"
                                        href="{{ route('admin.setting.general') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">{{ __('messages.general_settings') }}</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                            @endif

                        </div>
                        <!--end:Menu sub-->
                    </div>
                    <!--end:Menu item-->
                @endif


                <!--end:Menu item-->
            </div>
            <!--end::Menu-->
        </div>
        <!--end::Menu wrapper-->
    </div>
    <!--end::sidebar menu-->
    <!--begin::Footer-->
    {{-- <div class="app-sidebar-footer flex-column-auto pt-2 pb-6 px-6" id="kt_app_sidebar_footer">
        <a href="{{ route('admin.dashboard') }}"
            class="btn btn-flex flex-center btn-custom btn-primary overflow-hidden text-nowrap px-0 h-40px w-100"
            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss-="click" title="Dashboard">
            <span class="btn-label">Dashboard</span>
            <i class="ki-duotone ki-document btn-icon fs-2 m-0">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </a>
    </div> --}}
    <!--end::Footer-->
</div>
