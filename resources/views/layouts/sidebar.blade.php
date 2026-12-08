<!-- SIDEBAR -->
<aside id="sidebar"
    class="w-60 bg-black text-white transition-all duration-300 min-h-screen flex flex-col justify-between">
    <div>
        <!-- Brand / Header -->
        <div class="p-6 text-xl font-bold border-b border-gray-700">
            Assessment App
        </div>

        <!-- Navigation Menu -->
        <nav class="p-3 space-y-1 text-sm">
            <!-- Main -->
            <p class="px-3 pt-3 pb-1 text-gray-400 font-semibold uppercase tracking-wider text-[10px]">
                Main
            </p>
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 px-3 py-2 rounded transition-colors {{ request()->routeIs('dashboard') ? 'bg-red-600 text-white' : 'hover:bg-gray-800 text-gray-300 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="7" height="9" x="3" y="3" rx="1" />
                    <rect width="7" height="5" x="14" y="3" rx="1" />
                    <rect width="7" height="9" x="14" y="12" rx="1" />
                    <rect width="7" height="5" x="3" y="16" rx="1" />
                </svg>
                <span>Dashboard</span>
            </a>

            <div class="my-3 border-b border-gray-800"></div>

            <!-- Performance Management -->
            <p class="px-3 pt-1 pb-1 text-gray-400 font-semibold uppercase tracking-wider text-[10px]">
                Performance Management
            </p>
            <a href="{{ route('performance.periods') }}"
                class="flex items-center gap-3 px-3 py-2 rounded transition-colors {{ request()->routeIs('performance.*') || request()->routeIs('admin.performance.*') || request()->routeIs('summary') || request()->routeIs('summary.*') ? 'bg-red-600 text-white' : 'hover:bg-gray-800 text-gray-300 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path
                        d="M12.659 22H18a2 2 0 0 0 2-2V8a2.4 2.4 0 0 0-.706-1.706l-3.588-3.588A2.4 2.4 0 0 0 14 2H6a2 2 0 0 0-2 2v9.34" />
                    <path d="M14 2v5a1 1 0 0 0 1 1h5" />
                    <path
                        d="M10.378 12.622a1 1 0 0 1 3 3.003L8.36 20.637a2 2 0 0 1-.854.506l-2.867.837a.5.5 0 0 1-.62-.62l.836-2.869a2 2 0 0 1 .506-.853z" />
                </svg>
                <span>Assessments</span>
            </a>
            <a href="{{ route('assessment.monitoring') }}"
                class="flex items-center gap-3 px-3 py-2 rounded transition-colors {{ request()->routeIs('assessment.monitoring') ? 'bg-red-600 text-white' : 'hover:bg-gray-800 text-gray-300 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M13 5h8" />
                    <path d="M13 12h8" />
                    <path d="M13 19h8" />
                    <path d="m3 17 2 2 4-4" />
                    <path d="m3 7 2 2 4-4" />
                </svg>
                <span>Monitoring</span>
            </a>

            <div class="my-3 border-b border-gray-800"></div>

            <!-- KPI Management -->
            <p class="px-3 pt-1 pb-1 text-gray-400 font-semibold uppercase tracking-wider text-[10px]">
                KPI Management
            </p>
            <a href="{{ route('kpi.index') }}"
                class="flex items-center gap-3 px-3 py-2 rounded transition-colors {{ request()->routeIs('kpi.*') ? 'bg-red-600 text-white' : 'hover:bg-gray-800 text-gray-300 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 21v-6" />
                    <path d="M12 21V3" />
                    <path d="M19 21V9" />
                </svg>
                <span>KPI</span>
            </a>
            <a href="{{ route('kpi-kualitatif.periods') }}"
                class="flex items-center gap-3 px-3 py-2 rounded transition-colors {{ request()->routeIs('kpi-kualitatif.*') ? 'bg-red-600 text-white' : 'hover:bg-gray-800 text-gray-300 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 21v-6" />
                    <path d="M12 21V3" />
                    <path d="M19 21V9" />
                </svg>
                <span>Qualitatif KPI</span>
            </a>

            <div class="my-3 border-b border-gray-800"></div>

            <!-- Employee Data -->
            <p class="px-3 pt-1 pb-1 text-gray-400 font-semibold uppercase tracking-wider text-[10px]">
                Employee Data
            </p>
            <a href="{{ route('employee-details.index') }}"
                class="flex items-center gap-3 px-3 py-2 rounded transition-colors {{ request()->routeIs('employee-details.*') ? 'bg-red-600 text-white' : 'hover:bg-gray-800 text-gray-300 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="10" cy="8" r="5" />
                    <path d="M2 21a8 8 0 0 1 10.434-7.62" />
                    <circle cx="18" cy="18" r="3" />
                    <path d="m22 22-1.9-1.9" />
                </svg>
                <span>Employee Details</span>
            </a>
            <a href="{{ route('criteria.index') }}"
                class="flex items-center gap-3 px-3 py-2 rounded transition-colors {{ request()->routeIs('criteria.*') ? 'bg-red-600 text-white' : 'hover:bg-gray-800 text-gray-300 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20" />
                    <path d="m9 9.5 2 2 4-4" />
                </svg>
                <span>Master Criteria</span>
            </a>

            <div class="my-3 border-b border-gray-800"></div>

            <!-- System Settings -->
            <p class="px-3 pt-1 pb-1 text-gray-400 font-semibold uppercase tracking-wider text-[10px]">
                System Settings
            </p>
            <a href="{{ route('evaluator-settings.index') }}"
                class="flex items-center gap-3 px-3 py-2 rounded transition-colors {{ request()->routeIs('evaluator-settings.*') ? 'bg-red-600 text-white' : 'hover:bg-gray-800 text-gray-300 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path
                        d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
                <span>Evaluator Settings</span>
            </a>
            <a href="{{ route('user-roles.index') }}"
                class="flex items-center gap-3 px-3 py-2 rounded transition-colors {{ request()->routeIs('user-roles.*') ? 'bg-red-600 text-white' : 'hover:bg-gray-800 text-gray-300 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path
                        d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
                <span>Role Settings</span>
            </a>

            <p class="px-3 mb-1 text-gray-400 font-semibold uppercase tracking-wider text-[10px]">
                Account
            </p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();"
                    class="flex items-center gap-3 px-3 py-2 rounded transition-colors text-gray-300 hover:bg-gray-800 hover:text-white cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 17l5-5-5-5" />
                        <path d="M21 12H9" />
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    </svg>
                    <span>Log Out</span>
                </a>
            </form>
        </nav>
    </div>

</aside>
