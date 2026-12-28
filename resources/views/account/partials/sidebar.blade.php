<div class="lg:col-span-1">
    <div class="bg-white rounded-2xl p-2 sm:p-4 shadow-sm border border-stone-200/70 flex lg:flex-col gap-1 overflow-x-auto no-scrollbar">
        <a href="{{ route('account.dashboard') }}"
           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-semibold text-sm whitespace-nowrap shrink-0 transition {{ request()->routeIs('account.dashboard') ? 'bg-[#538311] text-white' : 'text-stone-700 hover:bg-[#f6faee] hover:text-[#538311]' }}">
            <i class="fa-solid fa-house text-xs w-4 text-center"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('account.orders') }}"
           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-semibold text-sm whitespace-nowrap shrink-0 transition {{ request()->routeIs('account.orders*') ? 'bg-[#538311] text-white' : 'text-stone-700 hover:bg-[#f6faee] hover:text-[#538311]' }}">
            <i class="fa-solid fa-box text-xs w-4 text-center"></i>
            <span>My Orders</span>
        </a>
        <a href="{{ route('account.addresses') }}"
           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-semibold text-sm whitespace-nowrap shrink-0 transition {{ request()->routeIs('account.addresses*') ? 'bg-[#538311] text-white' : 'text-stone-700 hover:bg-[#f6faee] hover:text-[#538311]' }}">
            <i class="fa-solid fa-location-dot text-xs w-4 text-center"></i>
            <span>Addresses</span>
        </a>
        <a href="{{ route('account.profile') }}"
           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-semibold text-sm whitespace-nowrap shrink-0 transition {{ request()->routeIs('account.profile*') ? 'bg-[#538311] text-white' : 'text-stone-700 hover:bg-[#f6faee] hover:text-[#538311]' }}">
            <i class="fa-solid fa-gear text-xs w-4 text-center"></i>
            <span>Profile Settings</span>
        </a>
    </div>
</div>
