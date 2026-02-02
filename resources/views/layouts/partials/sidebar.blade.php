<div class="left-side-bar">
    <div class="brand-logo">
        <a href="{{route('landingPage')}}">
            <img src="" alt="" class="dark-logo">
            <img src="{{  asset('template/vendors/images/deskapp-logo.png') }}" alt="" class="light-logo">
        </a>
        <div class="close-sidebar" data-toggle="left-sidebar-close">
            <i class="ion-close-round"></i>
        </div>
    </div>
    <div class="menu-block customscroll">
        <div class="sidebar-menu">
            <ul id="accordion-menu">
                @can('home')
                <li class="dropdown">
                    <a href="{{ route('dashboard') }}" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-house-1"></span><span class="mtext">Home</span>
                    </a>
                </li>
                @endcan
                <li class="dropdown">
                    <a href="{{ route('business.registeredBusinesses') }}" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-library"></span><span class="mtext">My Businesses</span>
                    </a>

                </li>
                @can('view-allbusinesses')
                <li class="dropdown">
                    <a href="{{ route('admin.allBusinesses') }}" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-list"></span><span class="mtext">All Businesses</span>
                    </a>
                </li>
                @endcan
                @can('are-agents')
                <li class="dropdown">
                    <a href="javascript:;" class="dropdown-toggle">
                        <span class="micon dw dw-user-3"></span><span class="mtext">Agent Activity</span>
                    </a>
                    <ul class="submenu">
                        <li>
                            <a href="{{ route('agents.index') }}">Leads and Businesses</a>
                        </li>
                        <li>
                            <a href="{{ route('agents.createBusiness') }}">Add a Business</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.support.agent.index') }}">Assigned Cases</a>
                        </li>
                        <li>
                            <a href="{{ route('business.googleSheets') }}">Google Sheets</a>
                        </li>
                    </ul>
                </li>
                @endcan
                @can('list-leads')
                <li class="dropdown">
                    <a href="{{ route('agents.lead.index') }}" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-workflow"></span><span class="mtext">Leads</span>

                    </a>
                </li>
                @endcan

                @can('view-staff-management')
                <li class="dropdown">
                    <a href="javascript:;" class="dropdown-toggle">
                        <span class="micon dw dw-group"></span><span class="mtext">Staff Management</span>
                    </a>
                    <ul class="submenu">
                        @can('list-users')
                        <li>
                            <a href="{{ route('admin.users.index') }}">Users</a>
                        </li>
                        @endcan

                        @can('list-roles')
                        <li>
                            <a href="{{ route('admin.role.index') }}">Roles</a>
                        </li>
                        @endcan

                        @can('list-permissions')
                        <li>
                            <a href="{{ route('admin.permission.index') }}">Permissions</a>
                        </li>
                        @endcan


                    </ul>

                </li>
                @endcan
                @can('view-system-management')
                <li class="dropdown">
                    <a href="javascript:;" class="dropdown-toggle">
                        <span class="micon dw dw-edit2"></span><span class="mtext">System Management</span>
                    </a>
                    <ul class="submenu">

                        <li><a href="{{ route('admin.government_services.index') }}">Government Services </a></li>
                        <li><a href="{{ route('admin.notifications.index') }}">Admin Notifications </a></li>

                        @can('list-categories')
                        <li><a href="{{ route('admin.category.index') }}">Categories</a></li>
                        @endcan


                        <li><a href="{{ route('admin.subcategory.index') }}">SubCategories</a></li>

                        @can('list-locations')
                        <li><a href="{{ route('admin.location.index') }}">Locations</a></li>
                        @endcan

                        @can('list-governmentcategories')
                        <li><a href="{{ route('admin.governmentcategory.index') }}">Government Categories</a></li>
                        @endcan

                        <li><a href="{{ route('admin.enquirytype.index') }}">EnquiryType</a></li>



                        @can('list-subscription-packages')
                        <li><a href="{{ route('admin.subscriptionpackages.index')}}">Subscription Packages</a></li>
                        @endcan

                        @can('list-advert-types')
                        <li><a href="{{ route('admin.advertype.index')}}">Advert Type</a></li>
                        @endcan

                        <li><a href="{{ route('uploads.index') }}">Uploads</a></li>

                        <li><a href="{{ route('promotions.index') }}">Promotions</a></li>


                        @can('view-subcribers')
                        <li><a href="{{ route('subscriptions.index') }}">Subcription List</a></li>
                        @endcan
                        @can('list-activity-logs')
                        <li class="dropdown">
                            <a href="{{ route('admin.logs.index') }}" class="dropdown-toggle no-arrow">
                                <span class="micon dw dw-analytics-21"></span><span class="mtext">Application Logs</span>
                            </a>
                            <a href="{{ route('admin.logs.emailLogs') }}">Email Logs</a>
                            <a href="{{ route('admin.smslogs.index') }}">Sms Logs</a>
                            <a href="{{ route('admin.login_logs.index') }}">Login Logs</a>
                            <a href="{{ route('admin.logs.index') }}">System Logs</a>
                        </li>

                        @endcan
                    </ul>
                </li>
                @endcan
                @can('list-kyc-documents')
                <li class="dropdown">
                    <a href="javascript:;" class="dropdown-toggle">
                        <span class="micon dw dw-edit2"></span><span class="mtext">KYC Document</span>
                    </a>
                    <ul class="submenu">
                        <li>
                            <a href="{{ route('business_compliance.index') }}">Business Compliance</a>
                        </li>
                    </ul>
                </li>
                @endcan
                @can('view-support-module')
                <li class="dropdown">
                    <a href="javascript:;" class="dropdown-toggle">
                        <span class="micon dw dw-user-2"></span><span class="mtext">Support Module</span>
                    </a>
                    <ul class="submenu">
                        @can('list-case-color')
                        <li>
                            <a href="{{ route('admin.support.case-color.index') }}">Case Color</a>
                        </li>
                        @endcan

                        <li>
                            @can('list-support-case')
                            <a href=" {{ route('admin.support.support-case.index') }} ">Support Case</a>
                            @endcan
                        </li>
                        <li>
                            @can('list-case-priority')
                            <a href="{{ route('admin.support.case-priority.index') }}">Case Priority</a>
                            @endcan
                        </li>
                        @can('list-case-type')
                        <li>
                            <a href="{{ route('admin.support.case-type.index') }}">Case Type</a>
                        </li>
                        @endcan
                        @can('list-case-status')
                        <li>

                            <a href="{{ route('admin.support.case-status.index') }}">Case status</a>

                        </li>
                        @endcan
                    </ul>
                </li>
                @endcan
                @can('list-transactions')
                <li class="dropdown">
                    <a href="javascript:;" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-piggy-bank"></span><span class="mtext">Transactions</span>
                    </a>
                </li>
                @endcan
                @can('list-enquiries')
                <li class="dropdown">
                    <a href="javascript:;" class="dropdown-toggle">
                        <span class="micon dw dw-support"></span><span class="mtext">Enquiries</span>
                    </a>
                    <ul class="submenu">
                        <li><a href="{{ route('enquiries.index') }}">Enquiries</a></li>
                    </ul>
                </li>
                @endcan
                <!--KYC-->
                <li class="dropdown">
                    <a href="javascript:;" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-library"></span><span class="mtext">KYC Documents</span></a>
                    <ul class="submenu">
                        <li><a href="{{ route('user-kyc.documents') }}">KYC Documents</a></li>
                    </ul>
                </li>
                <!--end of kyc-->

                <li class="dropdown">
                    <a href="javascript:;" class="dropdown-toggle">
                        <span class="micon dw dw-support"></span><span class="mtext">Help Center</span>
                    </a>
                    <ul class="submenu">
                        <li><a href="{{ route('user-support.index') }}">Contact Support</a></li>
                    </ul>
                </li>
                <li>
                    <a href="{{ route('search.index') }}" target="_blank" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-paper-plane1"></span>
                        <span class="mtext">Look for a Businesses <img src="{{ asset('template/vendors/images/deskapp-logo.png') }}" alt="" width="25"></span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>