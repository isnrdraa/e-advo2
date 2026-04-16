import Alpine from 'alpinejs';
import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Underline from '@tiptap/extension-underline';
import Link from '@tiptap/extension-link';
import Placeholder from '@tiptap/extension-placeholder';

window.Alpine = Alpine;
Alpine.start();

const toolbarButton = (label, onClick) => {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'wysiwyg-toolbar-button';
    button.textContent = label;
    button.addEventListener('click', onClick);

    return button;
};

const buildToolbar = (editor) => {
    const toolbar = document.createElement('div');
    toolbar.className = 'wysiwyg-toolbar';

    const actions = [
        ['B', () => editor.chain().focus().toggleBold().run()],
        ['I', () => editor.chain().focus().toggleItalic().run()],
        ['U', () => editor.chain().focus().toggleUnderline().run()],
        ['Bullet', () => editor.chain().focus().toggleBulletList().run()],
        ['Number', () => editor.chain().focus().toggleOrderedList().run()],
        ['Quote', () => editor.chain().focus().toggleBlockquote().run()],
        ['Link', () => {
            const previousUrl = editor.getAttributes('link').href ?? '';
            const url = window.prompt('Masukkan URL', previousUrl);

            if (url === null) {
                return;
            }

            if (url === '') {
                editor.chain().focus().unsetLink().run();
                return;
            }

            editor.chain().focus().extendMarkRange('link').setLink({ href: url }).run();
        }],
    ];

    actions.forEach(([label, handler]) => {
        toolbar.appendChild(toolbarButton(label, handler));
    });

    return toolbar;
};

const syncEditor = (editor, htmlInput, jsonInput) => {
    htmlInput.value = editor.getHTML();
    jsonInput.value = JSON.stringify(editor.getJSON());
};

window.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-wysiwyg]').forEach((element) => {
        const htmlInput = document.querySelector(`input[name="${element.dataset.inputHtml}"]`);
        const jsonInput = document.querySelector(`input[name="${element.dataset.inputJson}"]`);
        const initialContent = element.dataset.content || '<p></p>';
        const placeholder = element.dataset.placeholder || '';

        const editorHost = document.createElement('div');
        editorHost.className = 'wysiwyg-content';
        element.appendChild(buildToolbarPlaceholder());
        element.appendChild(editorHost);

        const editor = new Editor({
            element: editorHost,
            content: initialContent,
            extensions: [
                StarterKit,
                Underline,
                Link.configure({
                    openOnClick: false,
                    HTMLAttributes: {
                        class: 'text-emerald-700 underline',
                    },
                }),
                Placeholder.configure({
                    placeholder,
                }),
            ],
            onCreate: ({ editor }) => syncEditor(editor, htmlInput, jsonInput),
            onUpdate: ({ editor }) => syncEditor(editor, htmlInput, jsonInput),
        });

        element.firstChild.replaceWith(buildToolbar(editor));
    });

    bindFilePreviewInputs();
});

function buildToolbarPlaceholder() {
    const toolbar = document.createElement('div');
    toolbar.className = 'wysiwyg-toolbar';

    return toolbar;
}

function bindFilePreviewInputs() {
    document.querySelectorAll('[data-file-preview-input]').forEach((input) => {
        const key = input.dataset.filePreviewInput;
        const list = document.querySelector(`[data-file-preview-list="${key}"]`);

        if (!list) {
            return;
        }

        const render = () => {
            list.innerHTML = '';

            if (input.files.length === 0) {
                const emptyState = document.createElement('div');
                emptyState.className = 'file-preview-empty';
                emptyState.textContent = 'Belum ada file dipilih.';
                list.appendChild(emptyState);

                return;
            }

            Array.from(input.files).forEach((file, index) => {
                const item = document.createElement('div');
                item.className = 'file-preview-item';

                const meta = document.createElement('div');
                meta.className = 'min-w-0';

                const name = document.createElement('div');
                name.className = 'truncate text-sm font-medium text-slate-800';
                name.textContent = file.name;

                const size = document.createElement('div');
                size.className = 'text-xs text-slate-400';
                size.textContent = `${(file.size / 1024).toFixed(1)} KB`;

                meta.appendChild(name);
                meta.appendChild(size);

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'file-preview-remove';
                remove.textContent = 'Hapus';
                remove.addEventListener('click', () => {
                    const transfer = new DataTransfer();

                    Array.from(input.files).forEach((currentFile, currentIndex) => {
                        if (currentIndex !== index) {
                            transfer.items.add(currentFile);
                        }
                    });

                    input.files = transfer.files;
                    render();
                });

                item.appendChild(meta);
                item.appendChild(remove);
                list.appendChild(item);
            });
        };

        input.addEventListener('change', render);
        render();
    });
}
