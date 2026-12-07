// @ts-check
/*
 * Back-office entry point (EasyAdmin dashboard and login page), served by AssetMapper.
 * The design tokens come first, then EasyAdmin's variables plugged on them.
 */
import './styles/tokens.css';
import './styles/admin.css';

/*
 * Subheadings (h2, h3) in the rich text editor. Trix only has an h1 button, hidden here:
 * the field declares the "heading2" and "heading3" block attributes and their labels
 * (TextEditorField::setTrixEditorConfig()), and their buttons are added to its toolbar.
 * Trix's toolbar handles the clicks of any [data-trix-attribute] button it contains.
 */
const SUBHEADINGS = [
    { attribute: 'heading2', text: 'H2' },
    { attribute: 'heading3', text: 'H3' },
];

/**
 * @param {Element} editorElement a <trix-editor>
 */
function addSubheadingButtons(editorElement) {
    /** @type {any} */
    const trix = /** @type {any} */ (window).Trix;
    /** @type {HTMLElement | null | undefined} */
    const toolbar = /** @type {any} */ (editorElement).toolbarElement;
    const group = toolbar?.querySelector('.trix-button-group--block-tools');
    if (!trix || !group) {
        return;
    }

    /** @type {Element} */
    let previous = group.querySelector('[data-trix-attribute="heading1"]') ?? group.firstElementChild ?? group;
    for (const { attribute, text } of SUBHEADINGS) {
        // Only for an editor that declares the attribute, and only once.
        if (!trix.config.blockAttributes[attribute] || group.querySelector(`[data-trix-attribute="${attribute}"]`)) {
            continue;
        }

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'trix-button trix-button--subheading';
        button.dataset.trixAttribute = attribute;
        button.title = trix.config.lang[attribute] ?? text;
        button.tabIndex = -1;
        button.textContent = text;
        switchHeadingLevelOnClick(button, editorElement, attribute);
        if (previous === group) {
            group.prepend(button);
        } else {
            previous.after(button);
        }
        previous = button;
    }
}

/**
 * Trix refuses a heading on a line that already has one, and disables the button: on an
 * H3 line, H2 could not be chosen without first removing H3. This button is enabled again
 * when the only obstacle is the other subheading, and a click replaces it.
 *
 * @param {HTMLButtonElement} button
 * @param {Element} editorElement
 * @param {string} attribute
 */
function switchHeadingLevelOnClick(button, editorElement, attribute) {
    /** @type {any} */
    const editor = () => /** @type {any} */ (editorElement).editor;
    const others = SUBHEADINGS.map((subheading) => subheading.attribute).filter((other) => other !== attribute);
    const otherIsActive = () => others.some((other) => editor()?.attributeIsActive(other));

    new MutationObserver(() => {
        if (button.disabled && otherIsActive()) {
            button.disabled = false;
        }
    }).observe(button, { attributes: true, attributeFilter: ['disabled'] });

    // Handled here rather than by Trix's toolbar (mousedown, like Trix, to keep the focus).
    button.addEventListener('mousedown', (event) => {
        event.preventDefault();
        event.stopPropagation();
        if (editor().attributeIsActive(attribute)) {
            editor().deactivateAttribute(attribute);

            return;
        }
        others.filter((other) => editor().attributeIsActive(other)).forEach((other) => editor().deactivateAttribute(other));
        editor().activateAttribute(attribute);
    });
}

document.addEventListener('trix-initialize', (event) => {
    if (event.target instanceof Element) {
        addSubheadingButtons(event.target);
    }
});
// Editors initialized before this module ran.
document.querySelectorAll('trix-editor').forEach(addSubheadingButtons);

/*
 * A message under a field comes from the server, after the form was sent. Once the author
 * changes that field, the message no longer describes it: it is removed with its red frame.
 * The server checks the field again at the next sending.
 */
/**
 * @param {Event} event
 */
function clearFieldError(event) {
    if (!(event.target instanceof Element)) {
        return;
    }

    const group = event.target.closest('.form-group.has-error');
    if (!group) {
        return;
    }

    group.classList.remove('has-error');
    group.querySelectorAll('.field-errors, .invalid-feedback').forEach((message) => message.remove());
    group.querySelectorAll('.is-invalid, [aria-invalid]').forEach((field) => {
        field.classList.remove('is-invalid');
        field.removeAttribute('aria-invalid');
        // The messages are gone: the field no longer points to them (form theme, RGAA 11.10).
        const describedBy = (field.getAttribute('aria-describedby') ?? '').split(' ').filter((id) => id !== '' && !id.endsWith('_error'));
        if (describedBy.length > 0) {
            field.setAttribute('aria-describedby', describedBy.join(' '));
        } else {
            field.removeAttribute('aria-describedby');
        }
    });
}

document.addEventListener('input', clearFieldError);
document.addEventListener('change', clearFieldError);
