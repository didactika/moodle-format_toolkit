/**
 * Module for managing the allowed roles in a VLE section.
 * Allows you to add or remove editing roles and move them between boxes in real time.
 *
 * @module vlefeature_sectionroles/section_management_roles_selection
 */

import Ajax from 'core/ajax';

/**
 * Moves selected options from one <select> to another.
 *
 * @param {HTMLSelectElement} fromSelect
 * @param {HTMLSelectElement} toSelect
 * @param {number[]} selectedValues
 */
const moveOptions = (fromSelect, toSelect, selectedValues) => {
    Array.from(fromSelect.selectedOptions).forEach(option => {
        const value = parseInt(option.value, 10);
        if (selectedValues.includes(value)) {
            fromSelect.removeChild(option);
            toSelect.appendChild(option);
        }
    });
};

/**
 * Initializes the role selector events.
 *
 * @param {number} sectionId
 */
export const init = (sectionId) => {
    const addBtn = document.getElementById('add-role');
    const removeBtn = document.getElementById('remove-role');
    const assignedSelect = document.getElementById('assigned-roles');
    const availableSelect = document.getElementById('available-roles');

    if (!addBtn || !removeBtn || !assignedSelect || !availableSelect) {
        return;
    }

    addBtn.addEventListener('click', () => {
        const selected = Array.from(availableSelect.selectedOptions)
            .map(option => parseInt(option.value, 10));

        if (!selected.length) {
            return;
        }

        Ajax.call([{
            methodname: 'vlefeature_sectionroles_update_section_role',
            args: {
                sectionids: [sectionId],
                roleids: selected,
                action: 'add',
            },
        }])[0]
            .then(() => {
                moveOptions(availableSelect, assignedSelect, selected);
            })
            .catch(() => {
                return Ajax.call([{
                    methodname: 'format_vle_update_section_role',
                    args: {
                        sectionids: [sectionId],
                        roleids: selected,
                        action: 'add',
                    },
                }])[0].then(() => {
                    moveOptions(availableSelect, assignedSelect, selected);
                });
            })
            .catch(error => {
                alert('Error adding roles: ' + error.message);
            });
    });

    removeBtn.addEventListener('click', () => {
        const selected = Array.from(assignedSelect.selectedOptions)
            .map(option => parseInt(option.value, 10));

        if (!selected.length) {
            return;
        }

        Ajax.call([{
            methodname: 'vlefeature_sectionroles_update_section_role',
            args: {
                sectionids: [sectionId],
                roleids: selected,
                action: 'remove',
            },
        }])[0]
            .then(() => {
                moveOptions(assignedSelect, availableSelect, selected);
            })
            .catch(() => {
                return Ajax.call([{
                    methodname: 'format_vle_update_section_role',
                    args: {
                        sectionids: [sectionId],
                        roleids: selected,
                        action: 'remove',
                    },
                }])[0].then(() => {
                    moveOptions(assignedSelect, availableSelect, selected);
                });
            })
            .catch(error => {
                alert('Error removing roles: ' + error.message);
            });
    });
};

export default {
    init,
};
