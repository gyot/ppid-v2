<template>
    <div class="editor-frame space-y-4">
        <div class="surface-card overflow-hidden">
            <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 px-4 py-3 dark:border-slate-800">
                <button v-for="action in basicActions" :key="action.label" type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" :class="buttonClass(action.active?.())" @click="action.run">
                    {{ action.label }}
                </button>

                <div class="mx-2 hidden h-6 w-px bg-slate-200 dark:bg-slate-700 sm:block"></div>

                <select v-model="headingLevel" class="rounded-xl border-slate-200 bg-slate-50 text-xs dark:border-slate-700 dark:bg-slate-950" @change="setHeading">
                    <option value="">Paragraf</option>
                    <option v-for="level in [1, 2, 3, 4, 5, 6]" :key="level" :value="level">Heading {{ level }}</option>
                </select>

                <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" :class="buttonClass(editor?.isActive('bulletList'))" @click="editor?.chain().focus().toggleBulletList().run()">Bullet</button>
                <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" :class="buttonClass(editor?.isActive('orderedList'))" @click="editor?.chain().focus().toggleOrderedList().run()">Number</button>
                <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" :class="buttonClass(editor?.isActive('taskList'))" @click="editor?.chain().focus().toggleTaskList().run()">Task</button>
                <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" :class="buttonClass(editor?.isActive('blockquote'))" @click="editor?.chain().focus().toggleBlockquote().run()">Quote</button>
                <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" :class="buttonClass(editor?.isActive('codeBlock'))" @click="editor?.chain().focus().toggleCodeBlock().run()">Code</button>
                <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" @click="insertTable">Table</button>
                <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" @click="insertYoutube">YouTube</button>
                <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" @click="openFilePicker">Image</button>
                <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" @click="setLink">Link</button>
                <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" @click="editor?.chain().focus().setHorizontalRule().run()">HR</button>
                <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" @click="toggleEmojiPanel">Emoji</button>
                <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" @click="previewMode = !previewMode">
                    {{ previewMode ? 'Editor' : 'Preview' }}
                </button>
                <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" @click="editor?.chain().focus().undo().run()">Undo</button>
                <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" @click="editor?.chain().focus().redo().run()">Redo</button>
            </div>

            <div v-if="showEmojiPanel" class="border-b border-slate-200 px-4 py-3 dark:border-slate-800">
                <div class="flex flex-wrap gap-2">
                    <button
                        v-for="emoji in emojis"
                        :key="emoji"
                        type="button"
                        class="rounded-xl bg-slate-100 px-3 py-2 text-lg transition hover:bg-brand-blue/10 dark:bg-slate-900"
                        @click="insertEmoji(emoji)"
                    >
                        {{ emoji }}
                    </button>
                </div>
            </div>

            <div v-if="isImageActive" class="border-b border-slate-200 px-4 py-3 dark:border-slate-800">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-blue">Image Layout</span>
                    <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" :class="buttonClass(imageAttrs.align === 'left')" @click="updateImage({ align: 'left', float: 'none' })">Left</button>
                    <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" :class="buttonClass(imageAttrs.align === 'center' && imageAttrs.float === 'none')" @click="updateImage({ align: 'center', float: 'none' })">Center</button>
                    <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" :class="buttonClass(imageAttrs.align === 'right' && imageAttrs.float === 'none')" @click="updateImage({ align: 'right', float: 'none' })">Right</button>
                    <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" :class="buttonClass(imageAttrs.float === 'left')" @click="updateImage({ float: 'left' })">Wrap Left</button>
                    <button type="button" class="rounded-xl px-3 py-2 text-xs font-semibold transition" :class="buttonClass(imageAttrs.float === 'right')" @click="updateImage({ float: 'right' })">Wrap Right</button>
                    <input v-model="imageWidth" type="range" min="25" max="100" step="5" class="w-40 accent-brand-blue" @input="updateImage({ width: `${imageWidth}%` })">
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-300">{{ imageWidth }}%</span>
                </div>
            </div>

            <div class="p-4">
                <div v-if="previewMode" class="surface-card p-5">
                    <h3 class="font-heading text-xl font-semibold">{{ previewTitle || 'Preview Artikel' }}</h3>
                    <p v-if="previewDescription" class="mt-2 text-sm text-slate-500 dark:text-slate-300">{{ previewDescription }}</p>
                    <div class="prose-ppid mt-6" v-html="sanitizedPreview"></div>
                </div>
                <EditorContent v-else :editor="editor" />
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 text-xs text-slate-500 dark:text-slate-300">
            <p>Mention aktif dengan prefix `@`, dan drag & drop atau paste gambar juga didukung.</p>
            <p>{{ characterCount }} karakter</p>
        </div>

        <input ref="hiddenImageInput" type="file" accept="image/*" class="hidden" @change="handleManualUpload">
    </div>
</template>

<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import DOMPurify from 'dompurify';
import CharacterCount from '@tiptap/extension-character-count';
import CodeBlockLowlight from '@tiptap/extension-code-block-lowlight';
import Highlight from '@tiptap/extension-highlight';
import HorizontalRule from '@tiptap/extension-horizontal-rule';
import Link from '@tiptap/extension-link';
import Mention from '@tiptap/extension-mention';
import Placeholder from '@tiptap/extension-placeholder';
import Table from '@tiptap/extension-table';
import TableCell from '@tiptap/extension-table-cell';
import TableHeader from '@tiptap/extension-table-header';
import TableRow from '@tiptap/extension-table-row';
import TaskItem from '@tiptap/extension-task-item';
import TaskList from '@tiptap/extension-task-list';
import TextAlign from '@tiptap/extension-text-align';
import Typography from '@tiptap/extension-typography';
import Underline from '@tiptap/extension-underline';
import Youtube from '@tiptap/extension-youtube';
import StarterKit from '@tiptap/starter-kit';
import { Editor, EditorContent } from '@tiptap/vue-3';
import { common, createLowlight } from 'lowlight';
import { api } from '@/utils/api';
import CustomImage from '@/extensions/CustomImage';

const props = defineProps({
    modelValue: { type: String, default: '' },
    jsonValue: { type: [Array, Object], default: () => ({}) },
    previewTitle: { type: String, default: '' },
    previewDescription: { type: String, default: '' },
});

const emit = defineEmits(['update:modelValue', 'update:jsonValue']);

const lowlight = createLowlight(common);
const showEmojiPanel = ref(false);
const previewMode = ref(false);
const headingLevel = ref('');
const hiddenImageInput = ref(null);
const imageWidth = ref(100);

const emojis = ['😀', '🎯', '📘', '📄', '📌', '✨', '✅', '📝', '📣', '🏛️', '📊', '🚀'];

let popup;
let component;

const mentionSuggestion = {
    items: async ({ query }) => {
        const { data } = await api.get('/admin/mentions', {
            params: { search: query },
        });

        return data.data || [];
    },
    render: () => {
        let selectedIndex = 0;

        return {
            onStart: (props) => {
                component = document.createElement('div');
                component.className = 'surface-card min-w-[14rem] overflow-hidden p-2 shadow-soft';

                popup = document.createElement('div');
                popup.className = 'fixed z-[60]';
                popup.appendChild(component);
                document.body.appendChild(popup);

                updateList(props);
            },
            onUpdate(props) {
                updateList(props);
            },
            onKeyDown(props) {
                if (props.event.key === 'ArrowUp') {
                    selectedIndex = ((selectedIndex + props.items.length) - 1) % props.items.length;
                    updateList(props);
                    return true;
                }

                if (props.event.key === 'ArrowDown') {
                    selectedIndex = (selectedIndex + 1) % props.items.length;
                    updateList(props);
                    return true;
                }

                if (props.event.key === 'Enter') {
                    props.command(props.items[selectedIndex]);
                    return true;
                }

                return false;
            },
            onExit() {
                popup?.remove();
            },
        };

        function updateList(props) {
            if (!component || !popup) {
                return;
            }

            const items = props.items || [];
            const rect = props.clientRect?.();

            if (rect) {
                popup.style.left = `${rect.left}px`;
                popup.style.top = `${rect.bottom + 8}px`;
            }

            selectedIndex = Math.min(selectedIndex, Math.max(items.length - 1, 0));
            component.innerHTML = items.length
                ? items
                      .map(
                          (item, index) => `
                            <button
                                data-index="${index}"
                                class="flex w-full items-center justify-between rounded-2xl px-3 py-2 text-left text-sm ${selectedIndex === index ? 'bg-sky-50 text-brand-blue' : 'text-slate-700'}"
                            >
                                <span>${item.label}</span>
                                <span class="text-xs uppercase tracking-[0.18em] text-slate-400">${item.type}</span>
                            </button>
                        `,
                      )
                      .join('')
                : '<div class="px-3 py-2 text-sm text-slate-500">Tidak ada hasil.</div>';

            [...component.querySelectorAll('button[data-index]')].forEach((button) => {
                button.addEventListener('click', () => {
                    const index = Number(button.dataset.index);
                    props.command(items[index]);
                });
            });
        }
    },
};

const editor = new Editor({
    content: props.modelValue,
    editorProps: {
        attributes: {
            class: 'prose-ppid focus:outline-none max-w-none',
        },
        handlePaste(view, event) {
            const file = event.clipboardData?.files?.[0];

            if (file?.type?.startsWith('image/')) {
                uploadImage(file);
                return true;
            }

            return false;
        },
        handleDrop(view, event) {
            const file = event.dataTransfer?.files?.[0];

            if (file?.type?.startsWith('image/')) {
                uploadImage(file);
                return true;
            }

            return false;
        },
    },
    extensions: [
        StarterKit.configure({
            heading: { levels: [1, 2, 3, 4, 5, 6] },
            codeBlock: false,
        }),
        Underline,
        Highlight,
        HorizontalRule,
        Link.configure({
            openOnClick: false,
            autolink: true,
        }),
        Placeholder.configure({
            placeholder: 'Tulis artikel, tempel gambar, ketik @ untuk mention, atau sematkan YouTube...',
        }),
        Typography,
        TaskList,
        TaskItem.configure({ nested: true }),
        Table.configure({ resizable: true }),
        TableRow,
        TableHeader,
        TableCell,
        CodeBlockLowlight.configure({ lowlight }),
        TextAlign.configure({ types: ['heading', 'paragraph'] }),
        CharacterCount,
        CustomImage.configure({
            allowBase64: true,
        }),
        Youtube.configure({
            controls: false,
            modestBranding: true,
            HTMLAttributes: {
                class: 'w-full aspect-video rounded-2xl',
            },
        }),
        Mention.configure({
            HTMLAttributes: {
                class: 'rounded-full bg-brand-blue/10 px-2 py-1 text-brand-blue',
            },
            suggestion: mentionSuggestion,
            renderText({ node }) {
                return `@${node.attrs.label ?? node.attrs.id}`;
            },
        }),
    ],
    onSelectionUpdate({ editor }) {
        const attrs = editor.getAttributes('image');
        imageWidth.value = parseInt(attrs.width || '100', 10);
        headingLevel.value = editor.isActive('heading') ? String([1, 2, 3, 4, 5, 6].find((level) => editor.isActive('heading', { level })) || '') : '';
    },
    onUpdate({ editor }) {
        emit('update:modelValue', editor.getHTML());
        emit('update:jsonValue', editor.getJSON());
    },
});

const basicActions = computed(() => [
    { label: 'Bold', run: () => editor.chain().focus().toggleBold().run(), active: () => editor.isActive('bold') },
    { label: 'Italic', run: () => editor.chain().focus().toggleItalic().run(), active: () => editor.isActive('italic') },
    { label: 'Underline', run: () => editor.chain().focus().toggleUnderline().run(), active: () => editor.isActive('underline') },
    { label: 'Strike', run: () => editor.chain().focus().toggleStrike().run(), active: () => editor.isActive('strike') },
]);

const isImageActive = computed(() => editor.isActive('image'));
const imageAttrs = computed(() => editor.getAttributes('image'));
const characterCount = computed(() => editor.storage.characterCount.characters());
const sanitizedPreview = computed(() => DOMPurify.sanitize(props.modelValue || ''));

const buttonClass = (active) =>
    active
        ? 'bg-brand-blue text-white'
        : 'bg-slate-100 text-slate-600 hover:bg-brand-blue/10 hover:text-brand-blue dark:bg-slate-900 dark:text-slate-200';

const setHeading = () => {
    if (!headingLevel.value) {
        editor.chain().focus().setParagraph().run();
        return;
    }

    editor.chain().focus().toggleHeading({ level: Number(headingLevel.value) }).run();
};

const insertTable = () => {
    editor.chain().focus().insertTable({ rows: 3, cols: 3, withHeaderRow: true }).run();
};

const setLink = () => {
    const existing = editor.getAttributes('link').href || '';
    const url = window.prompt('Masukkan URL', existing);

    if (url === null) {
        return;
    }

    if (!url) {
        editor.chain().focus().unsetLink().run();
        return;
    }

    editor.chain().focus().extendMarkRange('link').setLink({ href: url, target: '_blank', rel: 'noopener noreferrer' }).run();
};

const insertYoutube = () => {
    const url = window.prompt('Masukkan URL YouTube');

    if (!url) {
        return;
    }

    editor.chain().focus().setYoutubeVideo({ src: url }).run();
};

const toggleEmojiPanel = () => {
    showEmojiPanel.value = !showEmojiPanel.value;
};

const insertEmoji = (emoji) => {
    editor.chain().focus().insertContent(emoji).run();
    showEmojiPanel.value = false;
};

const openFilePicker = () => hiddenImageInput.value?.click();

const handleManualUpload = async (event) => {
    const file = event.target.files?.[0];

    if (!file) {
        return;
    }

    await uploadImage(file);
    event.target.value = '';
};

const updateImage = (attrs) => {
    editor.chain().focus().updateImageAttributes(attrs).run();
};

const uploadImage = async (file) => {
    const formData = new FormData();
    formData.append('files[]', file);

    const { data } = await api.post('/admin/media/editor-upload', formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
    });

    editor
        .chain()
        .focus()
        .setImage({
            src: data.data.url,
            alt: file.name,
            width: '100%',
            align: 'center',
            float: 'none',
        })
        .run();
};

watch(
    () => props.modelValue,
    (value) => {
        if (editor && value !== editor.getHTML()) {
            editor.commands.setContent(value || '', false);
        }
    },
);

onBeforeUnmount(() => editor.destroy());
</script>
