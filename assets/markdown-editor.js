// Use EasyMDE's self-contained build (it bundles CodeMirror and marked): the
// bare "easymde" ESM entry relies on CommonJS interop for those dependencies,
// which does not work reliably through AssetMapper's importmap. The "min.js"
// build bundles everything and exposes a default export.
import EasyMDE from 'easymde/dist/easymde.min.js';
import 'easymde/dist/easymde.min.css';

/*
 * Self-initializing Markdown editor field for EasyAdmin.
 *
 * It mirrors the behaviour of EasyAdmin's built-in (Trix-based) text editor
 * field, but uses EasyMDE. It does NOT rely on a Stimulus application being
 * booted on the page: it scans the DOM on load and wires everything manually,
 * exactly like EasyAdmin's own "field-text-editor.js".
 *
 * Responsibilities:
 *   - Initialize EasyMDE on every `textarea.ea-markdown-editor-content`.
 *   - Apply the configured number of rows as a min-height (CSP-safe).
 *   - Keep the original <textarea> in sync so the form submits the content and
 *     EasyAdmin's "unsaved changes" (DirtyForm) detection fires.
 *   - Reproduce HTML5 "required" validation on the (now hidden) <textarea>.
 */

const CONTENT_SELECTOR = 'textarea.ea-markdown-editor-content';

// Average line height (in px) used to convert "number of rows" to a min-height.
const LINE_HEIGHT = 21;

class MarkdownEditorField {
    constructor() {
        this.#initializeEditors();
        this.#markInvalidFormFields();
        this.#handleFormSubmission();
    }

    #initializeEditors() {
        document.querySelectorAll(CONTENT_SELECTOR).forEach((textarea) => {
            if ('true' === textarea.dataset.eaMarkdownEditorInitialized) {
                return;
            }
            textarea.dataset.eaMarkdownEditorInitialized = 'true';

            // EasyMDE hides the original <textarea>; a "required" attribute on a
            // hidden field makes browser validation fail silently. We store the
            // required state in a data attribute and handle validation ourselves.
            textarea.dataset.eaMarkdownIsRequired = textarea.required ? 'true' : 'false';
            textarea.required = false;

            const easyMDE = new EasyMDE({
                element: textarea,
                spellChecker: false,
                status: false,
                autoDownloadFontAwesome: false,
                ...MarkdownEditorField.#parseConfig(textarea),
            });

            this.#applyMinHeight(textarea, easyMDE);

            easyMDE.codemirror.on('change', () => {
                // Write the editor content back to the original <textarea> so the
                // form is submitted with the latest value...
                easyMDE.codemirror.save();
                // ...and let EasyAdmin detect the change (validation + DirtyForm).
                textarea.dispatchEvent(new Event('change', { bubbles: true }));
                this.#markInvalidFormFields();
            });
        });
    }

    static #parseConfig(textarea) {
        const rawConfig = textarea.dataset.eaMarkdownEditorConfig;
        if (!rawConfig) {
            return {};
        }

        try {
            return JSON.parse(rawConfig) ?? {};
        } catch {
            return {};
        }
    }

    #applyMinHeight(textarea, easyMDE) {
        const numOfRows = Number.parseInt(textarea.dataset.eaMarkdownEditorNumOfRows ?? '', 10);
        if (Number.isNaN(numOfRows) || numOfRows < 1) {
            return;
        }

        // Apply the min-height through a dedicated <style> element (instead of an
        // inline style) so strict CSPs that disallow inline styles keep working.
        const styleId = `ea-markdown-editor-size-${textarea.id}`;
        const styleElement = document.getElementById(styleId) ?? document.createElement('style');
        styleElement.id = styleId;

        const nonce = document.querySelector('meta[name="csp-nonce"]')?.getAttribute('content');
        if (nonce) {
            styleElement.setAttribute('nonce', nonce);
        }

        const codeMirrorElement = easyMDE.codemirror.getWrapperElement();
        if (!codeMirrorElement.id) {
            codeMirrorElement.id = `ea-markdown-editor-cm-${textarea.id}`;
        }

        styleElement.textContent = `#${codeMirrorElement.id} .CodeMirror-scroll { min-block-size: ${LINE_HEIGHT * numOfRows}px; }`;
        if (!styleElement.isConnected) {
            document.head.appendChild(styleElement);
        }
    }

    #handleFormSubmission() {
        document.addEventListener('ea.form.submit', (formEvent) => {
            const entityForm = formEvent.detail.form;
            entityForm.querySelectorAll(CONTENT_SELECTOR).forEach((textarea) => {
                const isRequired = 'true' === textarea.dataset.eaMarkdownIsRequired;
                const isEmpty = '' === textarea.value.trim();

                if (!isRequired || !isEmpty) {
                    return;
                }

                const formGroup = textarea.closest('div.form-group');
                if (null !== formGroup) {
                    formGroup.classList.add('has-error');
                    formGroup.addEventListener('click', function onFormGroupClick() {
                        formGroup.classList.remove('has-error');
                        formGroup.removeEventListener('click', onFormGroupClick);
                    });
                }

                const errorElement = document.createElement('div');
                errorElement.classList.add('invalid-feedback', 'd-block');
                errorElement.innerHTML = `<span class="form-error-message">${MarkdownEditorField.#getLocalizedErrorMessage()}</span>`;
                textarea.closest('.form-widget')?.append(errorElement);

                formEvent.preventDefault();
            });
        });
    }

    // Set a custom validity message on required-but-empty fields so EasyAdmin
    // adds the error badge to the related tabs and keeps the submit button usable.
    #markInvalidFormFields() {
        ['.ea-new-form', '.ea-edit-form'].forEach((formSelector) => {
            const form = document.querySelector(formSelector);
            if (null === form) {
                return;
            }

            form.querySelectorAll(CONTENT_SELECTOR).forEach((textarea) => {
                const isRequired = 'true' === textarea.dataset.eaMarkdownIsRequired;
                textarea.setCustomValidity(isRequired && '' === textarea.value.trim() ? 'invalid' : '');
            });
        });
    }

    static #getLocalizedErrorMessage() {
        const messages = {
            ca: 'Empleneu aquest camp',
            cs: 'Vyplňte prosím toto pole',
            de: 'Füllen Sie dieses Feld aus',
            en: 'Please fill in this field',
            es: 'Completa este campo',
            eu: 'Bete eremu hau',
            fr: 'Veuillez renseigner ce champ',
            gl: 'Completa este campo',
            it: 'Compila questo campo',
            nl: 'Vul dit veld in',
            pl: 'Wypełnij to pole',
            pt: 'Preencha este campo',
            ru: 'Заполните это поле',
            uk: 'Заповніть це поле',
        };

        const lang = document.querySelector('html')?.getAttribute('lang') ?? 'en';

        return messages[lang] ?? messages.en;
    }
}

const boot = () => new MarkdownEditorField();

if ('loading' === document.readyState) {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
