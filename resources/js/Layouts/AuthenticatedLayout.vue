<script setup>
import { ref, onMounted, computed } from 'vue';
import Sidebar from '@/Components/Sidebar.vue';

const sidebarRef = ref(null);
const sidebarCollapsed = ref(false);

const openMobileSidebar = () => {
    if (sidebarRef.value && sidebarRef.value.openMobileSidebar) {
        sidebarRef.value.openMobileSidebar();
    }
};

onMounted(() => {
    // Check initial sidebar state
    const savedState = localStorage.getItem('sidebar-collapsed');
    if (savedState === 'true') {
        sidebarCollapsed.value = true;
        document.documentElement.setAttribute('data-sidebar-collapsed', 'true');
    }
    
    // Listen for sidebar state changes
    window.addEventListener('sidebar-collapsed-changed', (e) => {
        sidebarCollapsed.value = e.detail.collapsed;
    });
});

// Computed class for main content margin
const mainContentClass = computed(() => {
    return [
        'main-content-wrapper',
        'transition-all duration-300 ease-in-out',
        sidebarCollapsed.value ? 'lg:ml-16' : 'lg:ml-64'
    ];
});
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Sidebar -->
        <Sidebar ref="sidebarRef" />

        <!-- Main Content -->
        <div :class="mainContentClass">
            <!-- Page Heading -->
            <header
                v-if="$slots.header"
                class="sticky top-0 z-30 bg-white border-b border-gray-200 shadow-sm"
            >
                <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-4">
                        <!-- Mobile Menu Button -->
                        <button
                            @click="openMobileSidebar"
                            class="p-2 rounded-md hover:bg-gray-100 transition-colors text-gray-600 hover:text-gray-900 lg:hidden -ml-2"
                            title="Open menu"
                        >
                            <svg
                                class="h-6 w-6"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                            </svg>
                        </button>
                        <div class="flex-1">
                            <slot name="header" />
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="min-h-[calc(100vh-4rem)]">
                <slot />
            </main>
        </div>
    </div>
</template>
