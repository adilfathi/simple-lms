<script setup>
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';

const props = defineProps({
    materi: {
        type: Object,
        required: true,
    },
    tags: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({
    title: props.materi.title,
    content: props.materi.content,
    image: null,
    tags: [],
    is_published: props.materi.is_published,
});

const tagInput = ref('');
const selectedTags = ref([]);
const previewImage = ref(props.materi.image ? `/storage/${props.materi.image}` : null);

onMounted(() => {
    if (props.materi.tags) {
        selectedTags.value = props.materi.tags.map(tag => tag.name);
        form.tags = selectedTags.value;
    }
});

const addTag = () => {
    const tag = tagInput.value.trim();
    if (tag && !selectedTags.value.includes(tag)) {
        selectedTags.value.push(tag);
        form.tags = selectedTags.value;
        tagInput.value = '';
    }
};

const removeTag = (tag) => {
    selectedTags.value = selectedTags.value.filter(t => t !== tag);
    form.tags = selectedTags.value;
};

const submit = () => {
    // Use POST method for update when using FormData
    // Route now supports POST with method spoofing
    form.post(route('admin.materi.update', props.materi.id), {
        forceFormData: true,
        preserveScroll: true,
        onError: (errors) => {
            console.log('Errors:', errors);
        },
    });
};

const handleImageChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.image = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImage.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};
</script>

<template>
    <Head title="Edit Materi" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                    ✏️ Edit Materi
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Perbarui informasi materi pembelajaran
                </p>
            </div>
        </template>

        <div class="py-8 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 min-h-screen">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <div class="h-2 bg-gradient-to-r from-purple-500 via-pink-500 to-orange-500"></div>
                    <div class="p-8">
                        <form @submit.prevent="submit" class="space-y-6" enctype="multipart/form-data">
                            <!-- Title -->
                            <div>
                                <label
                                    for="title"
                                    class="block text-sm font-bold text-gray-700 mb-2"
                                >
                                    📝 Judul Materi
                                </label>
                                <input
                                    id="title"
                                    v-model="form.title"
                                    type="text"
                                    placeholder="Masukkan judul materi..."
                                    class="mt-1 block w-full rounded-xl border-2 border-gray-200 px-4 py-3 shadow-sm focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors"
                                    required
                                />
                                <div
                                    v-if="form.errors.title"
                                    class="mt-2 text-sm text-red-600 bg-red-50 p-2 rounded-lg"
                                >
                                    {{ form.errors.title }}
                                </div>
                            </div>

                            <!-- Image Upload -->
                            <div>
                                <label
                                    for="image"
                                    class="block text-sm font-bold text-gray-700 mb-2"
                                >
                                    🖼️ Gambar Materi
                                </label>
                                <div class="mt-1">
                                    <input
                                        id="image"
                                        type="file"
                                        accept="image/*"
                                        @change="handleImageChange"
                                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100"
                                    />
                                    <div v-if="previewImage" class="mt-4">
                                        <img :src="previewImage" alt="Preview" class="max-w-xs rounded-xl shadow-md" />
                                    </div>
                                </div>
                                <div
                                    v-if="form.errors.image"
                                    class="mt-2 text-sm text-red-600 bg-red-50 p-2 rounded-lg"
                                >
                                    {{ form.errors.image }}
                                </div>
                                <p class="mt-2 text-sm text-gray-500">
                                    Format: JPG, PNG, GIF, WEBP (Max: 2MB)
                                </p>
                            </div>

                            <!-- Tags -->
                            <div>
                                <label
                                    class="block text-sm font-bold text-gray-700 mb-2"
                                >
                                    🏷️ Tags
                                </label>
                                <div class="flex gap-2 mb-2">
                                    <input
                                        v-model="tagInput"
                                        type="text"
                                        placeholder="Tambahkan tag (tekan Enter)"
                                        @keydown.enter.prevent="addTag"
                                        class="flex-1 rounded-xl border-2 border-gray-200 px-4 py-2 shadow-sm focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors"
                                    />
                                    <button
                                        type="button"
                                        @click="addTag"
                                        class="px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition-colors"
                                    >
                                        Tambah
                                    </button>
                                </div>
                                <div v-if="selectedTags.length > 0" class="flex flex-wrap gap-2">
                                    <span
                                        v-for="tag in selectedTags"
                                        :key="tag"
                                        class="inline-flex items-center gap-1 px-3 py-1 bg-gradient-to-r from-purple-100 to-pink-100 text-purple-800 rounded-full text-sm font-semibold"
                                    >
                                        {{ tag }}
                                        <button
                                            type="button"
                                            @click="removeTag(tag)"
                                            class="hover:text-red-600"
                                        >
                                            ×
                                        </button>
                                    </span>
                                </div>
                                <p class="mt-2 text-sm text-gray-500">
                                    Tambahkan tag untuk memudahkan pencarian materi
                                </p>
                            </div>

                            <!-- Content -->
                            <div>
                                <label
                                    for="content"
                                    class="block text-sm font-bold text-gray-700 mb-2"
                                >
                                    📄 Konten Materi
                                </label>
                                <RichTextEditor
                                    v-model="form.content"
                                    placeholder="Tulis konten materi di sini..."
                                />
                                <div
                                    v-if="form.errors.content"
                                    class="mt-2 text-sm text-red-600 bg-red-50 p-2 rounded-lg"
                                >
                                    {{ form.errors.content }}
                                </div>
                                <p class="mt-2 text-sm text-gray-500 bg-blue-50 p-3 rounded-lg">
                                    💡 <strong>Tip:</strong> Gunakan toolbar di atas untuk memformat konten. Anda dapat menambahkan gambar, membuat tabel, dan menambahkan code blocks dengan syntax highlighting.
                                </p>
                            </div>

                            <!-- Published -->
                            <div class="flex items-center p-4 bg-purple-50 rounded-xl border-2 border-purple-200">
                                <input
                                    id="is_published"
                                    v-model="form.is_published"
                                    type="checkbox"
                                    class="h-5 w-5 text-purple-600 focus:ring-purple-500 border-gray-300 rounded"
                                />
                                <label
                                    for="is_published"
                                    class="ml-3 block text-sm font-semibold text-gray-900"
                                >
                                    ✅ Publikasikan materi ini sekarang
                                </label>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200">
                                <Link
                                    :href="route('admin.materi.index')"
                                    class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition-colors"
                                >
                                    Batal
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-bold hover:from-purple-700 hover:to-pink-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    <span v-if="form.processing">Memperbarui...</span>
                                    <span v-else>💾 Perbarui Materi</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
