/**
 * Javascript for live preview of regex rules in format_vle.
 *
 * @module     format_vle/settings/course_modules_filters/rule_edition_preview
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import $ from 'jquery';
import { get_strings } from 'core/str';
import Log from 'core/log';

/**
 * Initialize event listeners and live preview.
 */
export const init = () => {
    $(document).ready(() => {
        const inputPattern = document.querySelector('input[name="match_pattern"]');
        const inputTemplate = document.querySelector(
            'textarea[name="template"], input[name="template"]'
        );
        const inputTest = document.querySelector('input[name="test_input"]');
        const previewBox = document.getElementById('vle_live_preview');

        if (!inputPattern || !inputTemplate || !inputTest || !previewBox) {
            return;
        }

        const stringRequests = [
            { key: 'course_modules_filters:test_waiting', component: 'format_vle' },
            { key: 'course_modules_filters:test_success', component: 'format_vle' },
            { key: 'course_modules_filters:test_nomatch', component: 'format_vle' },
            { key: 'course_modules_filters:test_error', component: 'format_vle' }
        ];

        get_strings(stringRequests)
            .then(([strWaiting, strSuccess, strNomatch, strError]) => {

                const escapeHTML = (str) => str.replace(/[&<>'"]/g,
                    tag => ({
                        '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;'
                    }[tag] || tag)
                );

                const updatePreview = () => {
                    const patternStr = inputPattern.value.trim();
                    const templateStr = inputTemplate.value;
                    const testStr = inputTest.value.trim();

                    if (!patternStr || !testStr) {
                        previewBox.innerHTML = `<span style="color: #6c757d;">${strWaiting}</span>`;
                        return;
                    }

                    try {
                        const jsPattern = patternStr.replace(/\(\?P</g, '(?<');
                        const regex = new RegExp(jsPattern, 'gi');

                        if (regex.test(testStr)) {
                            regex.lastIndex = 0;

                            const finalResult = testStr.replace(regex, (...args) => {
                                let replacement = templateStr;

                                const isObjectLast = typeof args[args.length - 1] === 'object';
                                const groups = isObjectLast ? args[args.length - 1] : {};

                                for (const [key, value] of Object.entries(groups)) {
                                    if (value !== undefined) {
                                        replacement = replacement.split(`{${key}}`).join(value);
                                        const nameRegex = new RegExp(`\\\\$${key}(?![a-zA-Z0-9_])`, 'g');
                                        replacement = replacement.replace(nameRegex, () => value);
                                    }
                                }

                                const numArgsToSlice = args.length - (isObjectLast ? 3 : 2);
                                const captures = args.slice(0, numArgsToSlice);

                                captures.forEach((val, index) => {
                                    if (val !== undefined) {
                                        replacement = replacement.split(`{${index}}`).join(val);
                                        const numRegex = new RegExp(`\\\\$${index}(?![0-9])`, 'g');
                                        replacement = replacement.replace(numRegex, () => val);
                                    }
                                });

                                return replacement;
                            });

                            const successMsg = `<strong style="color: #28a745;">${strSuccess}</strong>`;
                            previewBox.innerHTML = `${successMsg}<br><br>${escapeHTML(finalResult)}`;
                        } else {
                            previewBox.innerHTML = `<span style="color: #dc3545;">${strNomatch}</span>`;
                        }
                    } catch (e) {
                        const errorFormatted = escapeHTML(e.message);
                        previewBox.innerHTML = `<span style="color: #dc3545;">${strError} ${errorFormatted}</span>`;
                    }
                };

                inputPattern.addEventListener('input', updatePreview);
                inputTemplate.addEventListener('input', updatePreview);
                inputTest.addEventListener('input', updatePreview);

                updatePreview();

            }).catch((e) => {
            Log.error(e);
        });
    });
};
