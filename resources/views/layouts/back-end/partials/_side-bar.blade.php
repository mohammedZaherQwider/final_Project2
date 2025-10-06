<!-- Sidebar -->
<style>
    .user-title {
        color: black;
        transition: color 0.3s;
    }

    .user-title:hover {
        color: black !important;
        cursor: pointer;
    }
</style>
<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="menu-title">
                    <span>Main Menu</span>
                </li>
                <li class="{{ Request::is('admin/dashboard') ? 'active' : '' }}" style="margin-left: 18px">
                    <a href="{{ route('index') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>{{ __('Dashboard') }}</span>
                    </a>
                </li>
                <!--Product Management -->
                <li class="menu-title ">
                    <span>{{ __('product_management') }}</span>
                </li>
                <li class="submenu ">
                    <a href="javascript:">
                        <i class="fas fa-box-open"></i>
                        <span>
                            {{ __('User') }}
                            <span class="menu-arrow"></span>
                        </span>
                    </a>
                    <ul style="display:  ">
                        <li class="nav-item ">
                            <a class="nav-link " title="{{ __('Products') }}" href="{{ route('user.index') }}">
                                <span class="tio-circle nav-indicator-icon"></span>
                                <span class="text-truncate user-title" style="">{{ __('User List') }}</span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " title="{{ __('Limited Stock List') }}"
                                href="{{ route('user.create') }}">
                                <span class="tio-circle nav-indicator-icon"></span>
                                <span class="text-truncate user-title">{{ __('Add User') }}</span>
                            </a>
                    </ul>
                </li>
                <li class="submenu ">
                    <a href="javascript:">
                        <i class="fas fa-box-open"></i>
                        <span>
                            {{ __('Supervisor') }}
                            <span class="menu-arrow"></span>
                        </span>
                    </a>
                    <ul style="display:  ">
                        <li class="nav-item ">
                            <a class="nav-link " title="{{ __('Supervisor') }}"
                                href="{{ route('supervisor.index') }}">
                                <span class="tio-circle nav-indicator-icon"></span>
                                <span class="text-truncate user-title"
                                    style="">{{ __('Supervisor List') }}</span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " title="{{ __('Limited Stock List') }}"
                                href="{{ route('supervisor.create') }}">
                                <span class="tio-circle nav-indicator-icon"></span>
                                <span class="text-truncate user-title">{{ __('Add Supervisor') }}</span>
                            </a>
                    </ul>
                </li>
                <li class="submenu ">
                    <a href="javascript:">
                        <i class="fas fa-box-open"></i>
                        <span>
                            {{ __('Student') }}
                            <span class="menu-arrow"></span>
                        </span>
                    </a>
                    <ul style="display:  ">
                        <li class="nav-item ">
                            <a class="nav-link " title="{{ __('Student') }}" href="{{ route('student.index') }}">
                                <span class="tio-circle nav-indicator-icon"></span>
                                <span class="text-truncate user-title" style="">{{ __('Student List') }}</span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " title="{{ __('Limited Stock List') }}"
                                href="{{ route('student.create') }}">
                                <span class="tio-circle nav-indicator-icon"></span>
                                <span class="text-truncate user-title">{{ __('Add Student') }}</span>
                            </a>
                    </ul>
                </li>
                <li class="submenu ">
                    <a href="javascript:">
                        <i class="fas fa-box-open"></i>
                        <span>
                            {{ __('Departments') }}
                            <span class="menu-arrow"></span>
                        </span>
                    </a>
                    <ul style="display:  ">
                        <li class="nav-item ">
                            <a class="nav-link " title="{{ __('Department') }}"
                                href="{{ route('department.index') }}">
                                <span class="tio-circle nav-indicator-icon"></span>
                                <span class="text-truncate user-title"
                                    style="">{{ __('Department List') }}</span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " title="{{ __('Limited Stock List') }}"
                                href="{{ route('department.create') }}">
                                <span class="tio-circle nav-indicator-icon"></span>
                                <span class="text-truncate user-title">{{ __('Add Department') }}</span>
                            </a>
                    </ul>
                </li>
                <li class="submenu ">
                    <a href="javascript:">
                        <i class="fas fa-box-open"></i>
                        <span>
                            {{ __('Group') }}
                            <span class="menu-arrow"></span>
                        </span>
                    </a>
                    <ul style="display:  ">
                        <li class="nav-item ">
                            <a class="nav-link " title="{{ __('Group') }}" href="{{ route('group.index') }}">
                                <span class="tio-circle nav-indicator-icon"></span>
                                <span class="text-truncate user-title" style="">{{ __('Group List') }}</span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " title="{{ __('Limited Stock List') }}"
                                href="{{ route('group.create') }}">
                                <span class="tio-circle nav-indicator-icon"></span>
                                <span class="text-truncate user-title">{{ __('Add Group') }}</span>
                            </a>
                    </ul>
                <li class="submenu ">
                    <a href="javascript:">
                        <i class="fas fa-box-open"></i>
                        <span>
                            {{ __('Projects') }}
                            <span class="menu-arrow"></span>
                        </span>
                    </a>
                    <ul style="display:  ">
                        <li class="nav-item ">
                            <a class="nav-link " title="{{ __('Project') }}" href="{{ route('project.index') }}">
                                <span class="tio-circle nav-indicator-icon"></span>
                                <span class="text-truncate user-title" style="">{{ __('Project List') }}</span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " title="{{ __('Limited Stock List') }}"
                                href="{{ route('project.create') }}">
                                <span class="tio-circle nav-indicator-icon"></span>
                                <span class="text-truncate user-title">{{ __('Add Project') }}</span>
                            </a>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- /Sidebar -->
