<script setup>
import { ref, onMounted, computed, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';

const page = usePage();
const isCollapsed = ref(false);
const isMobileOpen = ref(false);

// Load state from localStorage on mount
onMounted(() => {
    const savedState = localStorage.getItem('sidebar-collapsed');
    if (savedState !== null) {
        isCollapsed.value = savedState === 'true';
        if (isCollapsed.value) {
            document.documentElement.setAttribute('data-sidebar-collapsed', 'true');
        }
    }
    
    // Close mobile sidebar on large screens
    const handleResize = () => {
        if (window.innerWidth >= 1024) {
            isMobileOpen.value = false;
        }
    };
    
    window.addEventListener('resize', handleResize);
    handleResize();
});

// Save state to localStorage
const toggleSidebar = () => {
    if (window.innerWidth < 1024) {
        // Mobile: toggle overlay
        isMobileOpen.value = !isMobileOpen.value;
    } else {
        // Desktop: toggle collapse
        isCollapsed.value = !isCollapsed.value;
        localStorage.setItem('sidebar-collapsed', isCollapsed.value.toString());
        // Update document attribute for CSS
        if (isCollapsed.value) {
            document.documentElement.setAttribute('data-sidebar-collapsed', 'true');
        } else {
            document.documentElement.removeAttribute('data-sidebar-collapsed');
        }
        // Dispatch custom event
        window.dispatchEvent(new CustomEvent('sidebar-collapsed-changed', {
            detail: { collapsed: isCollapsed.value }
        }));
    }
};

// Expose method to open sidebar from outside (for mobile menu button)
const openMobileSidebar = () => {
    isMobileOpen.value = true;
};

// Define expose
defineExpose({
    openMobileSidebar,
});

const isAdmin = computed(() => {
    return page.props.auth?.user?.is_admin ?? false;
});

const currentRoute = computed(() => {
    return page.url;
});

const isActive = (routePattern) => {
    return currentRoute.value.startsWith(routePattern);
};

// Close mobile sidebar when clicking on links
const closeMobileSidebar = () => {
    if (window.innerWidth < 1024) {
        isMobileOpen.value = false;
    }
};
</script>

<template>
    <!-- Mobile Overlay -->
    <div
        v-if="isMobileOpen"
        class="fixed inset-0 z-40 bg-black/50 lg:hidden"
        @click="isMobileOpen = false"
    />

    <!-- Sidebar -->
    <aside
        :class="[
            'fixed left-0 top-0 z-50 h-screen bg-white border-r border-gray-200 transition-all duration-300 ease-in-out shadow-lg',
            isCollapsed ? 'lg:w-16 w-64' : 'w-64',
            isMobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
        ]"
    >
        <!-- Header -->
        <div class="flex h-16 items-center justify-between border-b border-gray-200 px-4">
            <Link
                v-if="!isCollapsed || isMobileOpen"
                :href="route('dashboard')"
                class="flex items-center gap-2"
                @click="closeMobileSidebar"
            >
                <ApplicationLogo class="h-8 w-8" />
                <span class="text-lg font-semibold text-gray-900">Simple LMS</span>
            </Link>
            <Link
                v-else
                :href="route('dashboard')"
                class="flex items-center justify-center w-full"
            >
                <ApplicationLogo class="h-8 w-8" />
            </Link>
            
            <!-- Toggle Button (Desktop) -->
            <button
                @click="toggleSidebar"
                class="p-2 rounded-md hover:bg-gray-100 transition-colors text-gray-600 hover:text-gray-900 hidden lg:block"
                :title="isCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
            >
                <svg
                    v-if="!isCollapsed"
                    class="h-5 w-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M11 19l-7-7 7-7m8 14l-7-7 7-7"
                    />
                </svg>
                <svg
                    v-else
                    class="h-5 w-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M13 5l7 7-7 7M5 5l7 7-7 7"
                    />
                </svg>
            </button>
            
            <!-- Mobile Close Button -->
            <button
                @click="isMobileOpen = false"
                class="p-2 rounded-md hover:bg-gray-100 transition-colors text-gray-600 hover:text-gray-900 lg:hidden"
                title="Close sidebar"
            >
                <svg
                    class="h-5 w-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"
                    />
                </svg>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-4 px-2">
            <div class="space-y-1">
                <!-- Dashboard -->
                <Link
                    :href="route('dashboard')"
                    :class="[
                        'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                        isActive('/dashboard') || currentRoute === '/'
                            ? 'bg-gray-100 text-gray-900'
                            : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900'
                    ]"
                    @click="closeMobileSidebar"
                >
                    <svg
                        class="h-5 w-5 shrink-0"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                        />
                    </svg>
                    <span v-if="!isCollapsed || isMobileOpen">Dashboard</span>
                </Link>

                <!-- Materi -->
                <Link
                    :href="route('materi.index')"
                    :class="[
                        'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                        isActive('/materi') && !isActive('/admin')
                            ? 'bg-gray-100 text-gray-900'
                            : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900'
                    ]"
                    @click="closeMobileSidebar"
                >
                    <svg
                        class="h-5 w-5 shrink-0"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                        />
                    </svg>
                    <span v-if="!isCollapsed || isMobileOpen">Materi</span>
                </Link>

                <!-- Admin Section -->
                <template v-if="isAdmin">
                    <div v-if="!isCollapsed || isMobileOpen" class="px-3 py-2">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Admin
                        </p>
                    </div>
                    
                    <!-- Kelola Materi -->
                    <Link
                        :href="route('admin.materi.index')"
                        :class="[
                            'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                            isActive('/admin/materi')
                                ? 'bg-gray-100 text-gray-900'
                                : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900'
                        ]"
                        @click="closeMobileSidebar"
                    >
                        <svg
                            class="h-5 w-5 shrink-0"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                            />
                        </svg>
                        <span v-if="!isCollapsed || isMobileOpen">Kelola Materi</span>
                    </Link>

                    <!-- Kelola User -->
                    <Link
                        :href="route('admin.users.index')"
                        :class="[
                            'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                            isActive('/admin/users')
                                ? 'bg-gray-100 text-gray-900'
                                : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900'
                        ]"
                        @click="closeMobileSidebar"
                    >
                        <svg
                            class="h-5 w-5 shrink-0"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                            />
                        </svg>
                        <span v-if="!isCollapsed || isMobileOpen">Kelola User</span>
                    </Link>
                </template>
            </div>
        </nav>

        <!-- User Section -->
        <div class="border-t border-gray-200 p-4">
            <Dropdown align="right" width="48">
                <template #trigger>
                    <button
                        :class="[
                            'flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors hover:bg-gray-50',
                            isCollapsed && !isMobileOpen ? 'justify-center' : 'justify-between'
                        ]"
                    >
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center text-white text-sm font-semibold">
                                {{ page.props.auth?.user?.name?.charAt(0).toUpperCase() || 'U' }}
                            </div>
                            <div v-if="!isCollapsed || isMobileOpen" class="text-left">
                                <p class="text-sm font-medium text-gray-900">
                                    {{ page.props.auth?.user?.name }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ page.props.auth?.user?.email }}
                                </p>
                            </div>
                        </div>
                        <svg
                            v-if="!isCollapsed || isMobileOpen"
                            class="h-4 w-4 text-gray-400"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 9l-7 7-7-7"
                            />
                        </svg>
                    </button>
                </template>

                <template #content>
                    <DropdownLink :href="route('profile.edit')">
                        Profile
                    </DropdownLink>
                    <DropdownLink
                        :href="route('logout')"
                        method="post"
                        as="button"
                    >
                        Log Out
                    </DropdownLink>
                </template>
            </Dropdown>
        </div>
    </aside>
</template>
