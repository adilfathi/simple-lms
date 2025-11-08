<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const page = usePage();

const props = defineProps({
    materi: {
        type: Object,
        required: true,
    },
    progres: {
        type: Object,
        default: null,
    },
});

const Layout = computed(() => {
    return page.props.auth?.user ? AuthenticatedLayout : GuestLayout;
});

const isCompleted = computed(() => {
    return props.progres?.is_completed ?? false;
});

const isPeserta = computed(() => {
    return page.props.auth?.user?.is_peserta ?? false;
});

const form = useForm({});

const markAsCompleted = () => {
    form.post(route('progres.completed', props.materi.slug), {
        preserveScroll: true,
    });
};

const markAsIncomplete = () => {
    form.post(route('progres.incomplete', props.materi.slug), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="materi.title" />

    <component :is="Layout">
        <template #header v-if="page.props.auth?.user">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                    {{ materi.title }}
                </h2>
                <Link
                    v-if="page.props.auth?.user?.is_admin"
                    :href="route('admin.materi.edit', materi.id)"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white text-purple-600 border-2 border-purple-600 rounded-lg font-semibold text-sm hover:bg-purple-50 transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit Materi
                </Link>
            </div>
        </template>

        <div class="py-8 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 min-h-screen">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <!-- Header Card -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-6">
                    <div class="h-2 bg-gradient-to-r from-purple-500 via-pink-500 to-orange-500"></div>
                    <!-- Image -->
                    <div v-if="materi.image" class="w-full h-64 overflow-hidden">
                        <img 
                            :src="`/storage/${materi.image}`" 
                            :alt="materi.title"
                            class="w-full h-full object-cover"
                        />
                    </div>
                    <div class="p-8">
                        <div class="flex items-center justify-between mb-4">
                            <h1 class="text-4xl font-bold text-gray-900">
                                {{ materi.title }}
                            </h1>
                            <div class="px-4 py-2 bg-gradient-to-r from-green-400 to-emerald-500 text-white rounded-full text-sm font-semibold">
                                📚 Published
                            </div>
                        </div>

                        <!-- Tags -->
                        <div v-if="materi.tags && materi.tags.length > 0" class="flex flex-wrap gap-2 mb-4">
                            <span
                                v-for="tag in materi.tags"
                                :key="tag.id"
                                class="px-3 py-1 text-sm font-semibold rounded-full bg-gradient-to-r from-purple-100 to-pink-100 text-purple-800"
                            >
                                #{{ tag.name }}
                            </span>
                        </div>

                        <div class="flex items-center gap-4 text-sm text-gray-600">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span>
                                    {{ new Date(materi.created_at).toLocaleDateString('id-ID', {
                                        year: 'numeric',
                                        month: 'long',
                                        day: 'numeric',
                                    }) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progress Status Card untuk Peserta -->
                <div
                    v-if="isPeserta"
                    class="mb-6 rounded-2xl shadow-lg overflow-hidden"
                    :class="isCompleted ? 'bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200' : 'bg-gradient-to-r from-blue-50 to-purple-50 border-2 border-blue-200'"
                >
                    <div class="p-6">
                        <div
                            v-if="isCompleted"
                            class="flex items-center justify-between"
                        >
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-br from-green-400 to-emerald-500">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-lg font-bold text-green-800">
                                        🎉 Materi Selesai!
                                    </p>
                                    <p class="text-sm text-green-600">
                                        Selamat, Anda telah menyelesaikan materi ini
                                    </p>
                                </div>
                            </div>
                            <button
                                @click="markAsIncomplete"
                                :disabled="form.processing"
                                class="px-4 py-2 bg-white text-gray-700 border-2 border-gray-300 rounded-lg font-semibold text-sm hover:bg-gray-50 transition-colors disabled:opacity-50"
                            >
                                Reset
                            </button>
                        </div>
                        <div v-else class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-br from-blue-400 to-purple-500">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-lg font-bold text-blue-800">
                                        Belum Selesai
                                    </p>
                                    <p class="text-sm text-blue-600">
                                        Tandai materi ini sebagai selesai setelah membaca
                                    </p>
                                </div>
                            </div>
                            <button
                                @click="markAsCompleted"
                                :disabled="form.processing"
                                class="px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg font-bold text-sm hover:from-green-600 hover:to-emerald-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 disabled:opacity-50"
                            >
                                ✅ Tandai Selesai
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Content Card -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-6">
                    <div class="p-8">
                        <div
                            class="prose prose-lg max-w-none materia-content"
                            v-html="materi.content"
                        ></div>
                    </div>
                </div>

                <!-- Navigation Card -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <Link
                        :href="route('materi.index')"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg font-semibold hover:from-purple-700 hover:to-pink-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali ke Daftar Materi
                    </Link>
                </div>
            </div>
        </div>
    </component>
</template>

<style scoped>
.prose {
    @apply text-gray-700 leading-relaxed;
}

.prose h1,
.prose h2,
.prose h3 {
    @apply font-bold text-gray-900 mt-8 mb-4;
}

.prose h1 {
    @apply text-3xl;
}

.prose h2 {
    @apply text-2xl;
}

.prose h3 {
    @apply text-xl;
}

.prose p {
    @apply mb-4 text-lg;
}

.prose ul,
.prose ol {
    @apply mb-4 ml-6;
}

.prose li {
    @apply mb-2;
}

.prose strong {
    @apply font-bold text-gray-900;
}

.prose code {
    @apply bg-gray-100 px-2 py-1 rounded text-sm font-mono text-purple-700;
}

.prose pre {
    @apply bg-gray-900 text-gray-100 p-4 rounded-lg overflow-x-auto mb-4;
    position: relative;
    font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', 'Consolas', 'source-code-pro', monospace;
    font-size: 0.9em;
    line-height: 1.6;
}

.prose pre code {
    @apply bg-transparent text-gray-100 p-0;
    background: transparent !important;
    padding: 0;
    font-size: inherit;
    color: inherit;
}

/* Table Styles */
.materia-content :deep(table) {
    @apply w-full border-collapse mb-6 mt-4;
    border: 1px solid #e5e7eb;
    table-layout: auto;
}

.materia-content :deep(table th) {
    @apply bg-gray-50 font-bold text-left p-3 border border-gray-300;
    background-color: #f9fafb;
}

.materia-content :deep(table td) {
    @apply p-3 border border-gray-300;
}

.materia-content :deep(table tr:nth-child(even)) {
    @apply bg-gray-50;
}

.materia-content :deep(table tr:hover) {
    @apply bg-purple-50;
}

/* Image Styles */
.materia-content :deep(img) {
    @apply max-w-full h-auto rounded-lg shadow-md my-6 mx-auto;
    display: block;
}

/* Blockquote Styles */
.materia-content :deep(blockquote) {
    @apply border-l-4 border-purple-500 pl-4 my-6 italic text-gray-600;
    border-left-color: #a78bfa;
}

/* Code Block Styles */
.materia-content :deep(pre) {
    @apply bg-gray-900 text-gray-100 p-4 rounded-lg overflow-x-auto mb-6;
    position: relative;
    font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', 'Consolas', 'source-code-pro', monospace;
    font-size: 0.9em;
    line-height: 1.6;
}

.materia-content :deep(code) {
    @apply bg-gray-100 text-purple-700 px-2 py-1 rounded text-sm font-mono;
}

.materia-content :deep(pre code) {
    @apply bg-transparent text-gray-100;
    background: transparent !important;
    padding: 0;
    font-size: inherit;
    color: inherit;
}
</style>
