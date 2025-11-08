<script setup>
import { watch, onBeforeUnmount } from 'vue';
import { useEditor, EditorContent } from '@tiptap/vue-3';
import StarterKit from '@tiptap/starter-kit';
import Image from '@tiptap/extension-image';
import { Table, TableRow, TableCell, TableHeader } from '@tiptap/extension-table';
import CodeBlockLowlight from '@tiptap/extension-code-block-lowlight';
import { createLowlight, common } from 'lowlight';
import axios from 'axios';

const props = defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    placeholder: {
        type: String,
        default: 'Tulis konten di sini...',
    },
});

const emit = defineEmits(['update:modelValue']);

// Setup lowlight for code syntax highlighting
// Using common languages that come with lowlight
const lowlight = createLowlight(common);

const editor = useEditor({
    content: props.modelValue,
    extensions: [
        StarterKit.configure({
            codeBlock: false, // Disable default code block
        }),
        Image.configure({
            inline: true,
            allowBase64: true,
        }),
        Table.configure({
            resizable: true,
        }),
        TableRow,
        TableHeader,
        TableCell,
        CodeBlockLowlight.configure({
            lowlight,
        }),
    ],
    editorProps: {
        attributes: {
            class: 'prose prose-sm sm:prose lg:prose-lg xl:prose-2xl mx-auto focus:outline-none min-h-[300px] p-4',
        },
    },
    onUpdate: ({ editor }) => {
        emit('update:modelValue', editor.getHTML());
    },
});

// Watch for external changes
watch(() => props.modelValue, (value) => {
    if (editor.value && editor.value.getHTML() !== value) {
        editor.value.commands.setContent(value || '');
    }
});

// Image upload handler
const handleImageUpload = async (file) => {
    const formData = new FormData();
    formData.append('image', file);
    
    try {
        const response = await axios.post(route('admin.materi.upload-image'), formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        });
        
        if (response.data.url) {
            editor.value.chain().focus().setImage({ src: response.data.url }).run();
        }
    } catch (error) {
        console.error('Error uploading image:', error);
        alert('Gagal mengupload gambar. Silakan coba lagi.');
    }
};

// Add image from URL
const addImageFromUrl = () => {
    const url = window.prompt('Masukkan URL gambar:');
    if (url) {
        editor.value.chain().focus().setImage({ src: url }).run();
    }
};

// Toolbar actions
const toggleBold = () => editor.value.chain().focus().toggleBold().run();
const toggleItalic = () => editor.value.chain().focus().toggleItalic().run();
const toggleHeading = (level) => editor.value.chain().focus().toggleHeading({ level }).run();
const toggleBulletList = () => editor.value.chain().focus().toggleBulletList().run();
const toggleOrderedList = () => editor.value.chain().focus().toggleOrderedList().run();
const toggleCodeBlock = () => editor.value.chain().focus().toggleCodeBlock().run();
const toggleBlockquote = () => editor.value.chain().focus().toggleBlockquote().run();

// Table actions
const insertTable = () => {
    editor.value.chain().focus().insertTable({ rows: 3, cols: 3, withHeaderRow: true }).run();
};
const addColumnBefore = () => editor.value.chain().focus().addColumnBefore().run();
const addColumnAfter = () => editor.value.chain().focus().addColumnAfter().run();
const deleteColumn = () => editor.value.chain().focus().deleteColumn().run();
const addRowBefore = () => editor.value.chain().focus().addRowBefore().run();
const addRowAfter = () => editor.value.chain().focus().addRowAfter().run();
const deleteRow = () => editor.value.chain().focus().deleteRow().run();
const deleteTable = () => editor.value.chain().focus().deleteTable().run();

// Check if active
const isActive = (name, options = {}) => {
    return editor.value.isActive(name, options);
};

// File input handler
const handleFileInput = (event) => {
    const file = event.target.files[0];
    if (file && file.type.startsWith('image/')) {
        handleImageUpload(file);
    }
    event.target.value = ''; // Reset input
};

onBeforeUnmount(() => {
    editor.value?.destroy();
});
</script>

<template>
    <div class="rich-text-editor border-2 border-gray-200 rounded-xl overflow-hidden focus-within:border-purple-500 transition-colors">
        <!-- Toolbar -->
        <div class="flex flex-wrap items-center gap-2 p-3 bg-gray-50 border-b border-gray-200">
            <!-- Text Formatting -->
            <div class="flex items-center gap-1 border-r border-gray-300 pr-2">
                <button
                    @click="toggleBold()"
                    :class="['p-2 rounded hover:bg-gray-200 transition-colors', isActive('bold') ? 'bg-purple-100 text-purple-700' : 'text-gray-700']"
                    type="button"
                    title="Bold"
                >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5 4a1 1 0 011-1h4a1 1 0 011 1v12a1 1 0 01-1 1H6a1 1 0 01-1-1V4zM13 4a1 1 0 011-1h1a3 3 0 010 6h-1v2h1a3 3 0 010 6h-1a1 1 0 01-1-1v-4a1 1 0 011-1h1a1 1 0 100-2h-1V5h1a1 1 0 100-2h-1a1 1 0 01-1-1z"/>
                    </svg>
                </button>
                <button
                    @click="toggleItalic()"
                    :class="['p-2 rounded hover:bg-gray-200 transition-colors', isActive('italic') ? 'bg-purple-100 text-purple-700' : 'text-gray-700']"
                    type="button"
                    title="Italic"
                >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8 2a1 1 0 000 2h2l-2 12H6a1 1 0 000 2h8a1 1 0 100-2h-2l2-12h2a1 1 0 100-2H8z"/>
                    </svg>
                </button>
            </div>

            <!-- Headings -->
            <div class="flex items-center gap-1 border-r border-gray-300 pr-2">
                <button
                    @click="toggleHeading(1)"
                    :class="['p-2 rounded hover:bg-gray-200 transition-colors', isActive('heading', { level: 1 }) ? 'bg-purple-100 text-purple-700' : 'text-gray-700']"
                    type="button"
                    title="Heading 1"
                >
                    H1
                </button>
                <button
                    @click="toggleHeading(2)"
                    :class="['p-2 rounded hover:bg-gray-200 transition-colors', isActive('heading', { level: 2 }) ? 'bg-purple-100 text-purple-700' : 'text-gray-700']"
                    type="button"
                    title="Heading 2"
                >
                    H2
                </button>
                <button
                    @click="toggleHeading(3)"
                    :class="['p-2 rounded hover:bg-gray-200 transition-colors', isActive('heading', { level: 3 }) ? 'bg-purple-100 text-purple-700' : 'text-gray-700']"
                    type="button"
                    title="Heading 3"
                >
                    H3
                </button>
            </div>

            <!-- Lists -->
            <div class="flex items-center gap-1 border-r border-gray-300 pr-2">
                <button
                    @click="toggleBulletList()"
                    :class="['p-2 rounded hover:bg-gray-200 transition-colors', isActive('bulletList') ? 'bg-purple-100 text-purple-700' : 'text-gray-700']"
                    type="button"
                    title="Bullet List"
                >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 4a1 1 0 100 2 1 1 0 000-2zm2 3a1 1 0 011-1h12a1 1 0 110 2H6a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H6a1 1 0 01-1-1zm-2 3a1 1 0 100 2 1 1 0 000-2z"/>
                    </svg>
                </button>
                <button
                    @click="toggleOrderedList()"
                    :class="['p-2 rounded hover:bg-gray-200 transition-colors', isActive('orderedList') ? 'bg-purple-100 text-purple-700' : 'text-gray-700']"
                    type="button"
                    title="Numbered List"
                >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"/>
                    </svg>
                </button>
            </div>

            <!-- Code & Blockquote -->
            <div class="flex items-center gap-1 border-r border-gray-300 pr-2">
                <button
                    @click="toggleCodeBlock()"
                    :class="['p-2 rounded hover:bg-gray-200 transition-colors', isActive('codeBlock') ? 'bg-purple-100 text-purple-700' : 'text-gray-700']"
                    type="button"
                    title="Code Block"
                >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z"/>
                    </svg>
                </button>
                <button
                    @click="toggleBlockquote()"
                    :class="['p-2 rounded hover:bg-gray-200 transition-colors', isActive('blockquote') ? 'bg-purple-100 text-purple-700' : 'text-gray-700']"
                    type="button"
                    title="Blockquote"
                >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5zM15 7v2a4 4 0 01-4 4H9.828l-2 2H9l2-2h2a4 4 0 004-4V7a4 4 0 00-4-4h-2a4 4 0 00-4 4v1h2V7a2 2 0 012-2h2a2 2 0 012 2z"/>
                    </svg>
                </button>
            </div>

            <!-- Image -->
            <div class="flex items-center gap-1 border-r border-gray-300 pr-2">
                <label class="p-2 rounded hover:bg-gray-200 transition-colors cursor-pointer text-gray-700" title="Upload Image">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                    </svg>
                    <input type="file" accept="image/*" @change="handleFileInput" class="hidden" />
                </label>
                <button
                    @click="addImageFromUrl()"
                    class="p-2 rounded hover:bg-gray-200 transition-colors text-gray-700"
                    type="button"
                    title="Insert Image from URL"
                >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M11 3a1 1 0 100 2h2.586l-6.293 6.293a1 1 0 101.414 1.414L15 6.414V9a1 1 0 102 0V4a1 1 0 00-1-1h-5z"/>
                        <path d="M5 5a2 2 0 00-2 2v8a2 2 0 002 2h8a2 2 0 002-2v-3a1 1 0 10-2 0v3H5V7h3a1 1 0 000-2H5z"/>
                    </svg>
                </button>
            </div>

            <!-- Table -->
            <div class="flex items-center gap-1">
                <button
                    @click="insertTable()"
                    class="p-2 rounded hover:bg-gray-200 transition-colors text-gray-700"
                    type="button"
                    title="Insert Table"
                >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                    </svg>
                </button>
                <button
                    v-if="isActive('table')"
                    @click="addColumnBefore()"
                    class="p-2 rounded hover:bg-gray-200 transition-colors text-gray-700 text-xs"
                    type="button"
                    title="Add Column Before"
                >
                    +Col
                </button>
                <button
                    v-if="isActive('table')"
                    @click="addColumnAfter()"
                    class="p-2 rounded hover:bg-gray-200 transition-colors text-gray-700 text-xs"
                    type="button"
                    title="Add Column After"
                >
                    Col+
                </button>
                <button
                    v-if="isActive('table')"
                    @click="deleteColumn()"
                    class="p-2 rounded hover:bg-gray-200 transition-colors text-red-700 text-xs"
                    type="button"
                    title="Delete Column"
                >
                    -Col
                </button>
                <button
                    v-if="isActive('table')"
                    @click="addRowBefore()"
                    class="p-2 rounded hover:bg-gray-200 transition-colors text-gray-700 text-xs"
                    type="button"
                    title="Add Row Before"
                >
                    +Row
                </button>
                <button
                    v-if="isActive('table')"
                    @click="addRowAfter()"
                    class="p-2 rounded hover:bg-gray-200 transition-colors text-gray-700 text-xs"
                    type="button"
                    title="Add Row After"
                >
                    Row+
                </button>
                <button
                    v-if="isActive('table')"
                    @click="deleteRow()"
                    class="p-2 rounded hover:bg-gray-200 transition-colors text-red-700 text-xs"
                    type="button"
                    title="Delete Row"
                >
                    -Row
                </button>
                <button
                    v-if="isActive('table')"
                    @click="deleteTable()"
                    class="p-2 rounded hover:bg-red-200 transition-colors text-red-700 text-xs"
                    type="button"
                    title="Delete Table"
                >
                    Del
                </button>
            </div>
        </div>

        <!-- Editor Content -->
        <EditorContent :editor="editor" class="min-h-[300px] max-h-[600px] overflow-y-auto" />
    </div>
</template>

<style>
/* Tiptap Editor Styles */
.ProseMirror {
    outline: none;
    min-height: 300px;
    padding: 1rem;
}

.ProseMirror p {
    margin: 0.75rem 0;
}

.ProseMirror h1 {
    font-size: 2em;
    font-weight: bold;
    margin: 1rem 0;
}

.ProseMirror h2 {
    font-size: 1.5em;
    font-weight: bold;
    margin: 0.875rem 0;
}

.ProseMirror h3 {
    font-size: 1.25em;
    font-weight: bold;
    margin: 0.75rem 0;
}

.ProseMirror ul,
.ProseMirror ol {
    padding-left: 1.5rem;
    margin: 0.75rem 0;
}

.ProseMirror li {
    margin: 0.25rem 0;
}

.ProseMirror blockquote {
    border-left: 4px solid #a78bfa;
    padding-left: 1rem;
    margin: 1rem 0;
    font-style: italic;
    color: #6b7280;
}

.ProseMirror code {
    background-color: #f3f4f6;
    padding: 0.125rem 0.25rem;
    border-radius: 0.25rem;
    font-family: monospace;
    font-size: 0.875em;
}

.ProseMirror pre {
    background-color: #1f2937;
    color: #f9fafb;
    padding: 1rem;
    border-radius: 0.5rem;
    overflow-x: auto;
    margin: 1rem 0;
}

.ProseMirror pre code {
    background-color: transparent;
    padding: 0;
    color: inherit;
    font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', 'Consolas', 'source-code-pro', monospace;
    font-size: 0.9em;
    line-height: 1.6;
}

.ProseMirror img {
    max-width: 100%;
    height: auto;
    margin: 1rem 0;
    border-radius: 0.5rem;
}

.ProseMirror table {
    border-collapse: collapse;
    margin: 1rem 0;
    table-layout: fixed;
    width: 100%;
}

.ProseMirror table td,
.ProseMirror table th {
    min-width: 1em;
    border: 1px solid #d1d5db;
    padding: 0.5rem;
    vertical-align: top;
    box-sizing: border-box;
    position: relative;
}

.ProseMirror table th {
    font-weight: bold;
    text-align: left;
    background-color: #f3f4f6;
}

.ProseMirror table .selectedCell:after {
    z-index: 2;
    position: absolute;
    content: "";
    left: 0;
    right: 0;
    top: 0;
    bottom: 0;
    background: rgba(200, 200, 255, 0.4);
    pointer-events: none;
}

.ProseMirror table .column-resize-handle {
    position: absolute;
    right: -2px;
    top: 0;
    bottom: -2px;
    width: 4px;
    background-color: #a78bfa;
    pointer-events: none;
}
</style>

