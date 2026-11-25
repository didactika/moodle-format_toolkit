/**
 * Javascript for live preview of regex rules in vlefeature_coursefilters.
 *
 * @module     vlefeature_coursefilters/rule_edition_preview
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
        const inputTemplate = document.querySelector('textarea[name="template"], input[name="template"]');
        const inputTest = document.querySelector('input[name="test_input"]');
        const previewBox = document.getElementById('vle_live_preview');

        if (!inputPattern || !inputTemplate || !inputTest || !previewBox) {
            return;
        }

        const stringRequests = [
            { key: 'course_modules_filters:test_waiting', component: 'vlefeature_coursefilters' },
            { key: 'course_modules_filters:test_success', component: 'vlefeature_coursefilters' },
            { key: 'course_modules_filters:test_nomatch', component: 'vlefeature_coursefilters' },
            { key: 'course_modules_filters:test_error', component: 'vlefeature_coursefilters' }
        ];

        get_strings(stringRequests).then(([strWaiting, strSuccess, strNomatch, strError]) => {

            const escapeHTML = (str) => String(str).replace(/[&<>'"]/g,
                tag => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[tag] || tag)
            );

            const updatePreview = () => {
                const patternStr = inputPattern.value.trim();
                const templateStr = inputTemplate.value;
                const testStr = inputTest.value.trim();

                if (!patternStr || !testStr) {
                    previewBox.innerHTML = `<span style="color: #6c757d;">${escapeHTML(strWaiting)}</span>`;
                    return;
                }

                try {
                    const regex = new RegExp(patternStr, 'iu');
                    const match = testStr.match(regex);

                    if (match) {
                        let resultHTML = templateStr;

                        match.forEach((val, index) => {
                            if (index > 0 && val !== undefined) {
                                resultHTML = resultHTML.split(`{${index}}`).join(val);
                                resultHTML = resultHTML.split(`$${index}`).join(val);
                            }
                        });

                        if (match.groups) {
                            for (const [groupName, groupVal] of Object.entries(match.groups)) {
                                if (groupVal !== undefined) {
                                    resultHTML = resultHTML.split(`{${groupName}}`).join(groupVal);
                                    resultHTML = resultHTML.split(`$${groupName}`).join(groupVal);
                                }
                            }
                        }

                        previewBox.innerHTML = `
                            <div style="font-size: 0.85em; color: #198754; margin-bottom: 8px; font-weight: bold;">
                                <i class="fa fa-check-circle"></i> ${escapeHTML(strSuccess)}
                            </div>
                            <div style="background: #ffffff; padding: 10px; border: 1px dashed #ced4da; border-radius: 4px; overflow-x: auto;">
                                ${resultHTML}
                            </div>
                            <div style="margin-top: 10px; font-size: 0.85em; color: #495057;">
                                <strong>Raw HTML:</strong> <pre style="margin: 0; display: inline;">${escapeHTML(resultHTML)}</pre>
                            </div>
                        `;
                    } else {
                        previewBox.innerHTML = `<span style="color: #dc3545;"><i class="fa fa-times-circle"></i> ${escapeHTML(strNomatch)}</span>`;
                    }
                } catch (e) {
                    previewBox.innerHTML = `<span style="color: #d63384;"><i class="fa fa-exclamation-triangle"></i> ${escapeHTML(strError)} ${escapeHTML(e.message)}</span>`;
                }
            };

            inputPattern.addEventListener('input', updatePreview);
            inputTemplate.addEventListener('input', updatePreview);
            inputTest.addEventListener('input', updatePreview);

            const selectReplaceType = document.querySelector('select[name="url_replace_type"]');
            if (selectReplaceType) {
                selectReplaceType.addEventListener('change', updatePreview);
            }

            updatePreview();

        }).catch(err => {
            Log.error('Failed to load strings for vle live preview', err);
        });
    });
};
