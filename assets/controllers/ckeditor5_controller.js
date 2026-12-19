import { Controller } from '@hotwired/stimulus';
import EnhancedEditor from '../ckeditor.js';

/* stimulusFetch: 'lazy' */
export default class extends Controller {
    static values = {
        configName: String,
        uploadUrl: String,
    };

    configs = {
        step: [
            'sourceEditing',
            '|',
            'heading',
            '|',
            'link',
            '|',
            'uploadImage',
            'mediaEmbed',
            'insertTable',
            'horizontalLine',
            'specialCharacters',
            '|',
            'showBlocks',
            '|',
            'code',
            'codeBlock',
            '-',
            'bold',
            'italic',
            'underline',
            'strikethrough',
            'subscript',
            'superscript',
            '|',
            'removeFormat',
            '|',
            'bulletedList',
            'numberedList',
            '|',
            'outdent',
            'indent',
            '|',
            'blockQuote',
            '|',
            'alignment',
            '|',
            'undo',
            'redo',
        ],
    };

    connect() {
        if (!(this.configNameValue in this.configs)) {
            console.error(`The "${this.configNameValue}" CKEditor5 config does not exist.`);

            return;
        }

        const config = {
            toolbar: {
                items: this.configs[this.configNameValue],
                shouldNotGroupWhenFull: true,
            },
        };

        if (this.hasUploadUrlValue) {
            config.simpleUpload = { uploadUrl: this.uploadUrlValue };
        }

        EnhancedEditor.create(this.element, config)
            .then(editor => {
                this.editor = editor;
            })
            .catch(error => {
                console.error(error.stack);
            });
    }

    disconnect() {
        this.editor?.destroy();
        this.editor = null;
    }
}
