/**
 * Módulo para manejar los roles permitidos de una sección VLE.
 * Permite agregar o quitar roles de edición y moverlos entre las cajas en tiempo real.
 *
 * @module format_vle/section_management_roles_selection
 */
define(['core/ajax'], function(Ajax) {
    return {
        /**
         * Inicializa los eventos de los botones de agregar/quitar roles.
         *
         * @param {number} sectionId - ID de la sección actual
         */
        init: function(sectionId) {
            const addBtn = document.getElementById('add-role');
            const removeBtn = document.getElementById('remove-role');
            const assignedSelect = document.getElementById('assigned-roles');
            const availableSelect = document.getElementById('available-roles');

            /**
             * Mueve opciones seleccionadas de un <select> a otro.
             *
             * @param {HTMLSelectElement} fromSelect - El <select> de donde se mueven las opciones.
             * @param {HTMLSelectElement} toSelect - El <select> al que se agregan las opciones.
             * @param {number[]} selectedValues - Array de valores (IDs) de las opciones a mover.
             */
            function moveOptions(fromSelect, toSelect, selectedValues) {
                Array.from(fromSelect.selectedOptions).forEach(option => {
                    if (selectedValues.includes(parseInt(option.value))) {
                        fromSelect.removeChild(option);
                        toSelect.appendChild(option);
                    }
                });
            }

            addBtn.addEventListener('click', function() {
                const selected = Array.from(availableSelect.selectedOptions)
                    .map(o => parseInt(o.value));
                if (!selected.length) {
                    return;
                }

                Ajax.call([{
                    methodname: 'format_vle_update_section_role',
                    args: { sectionids: [sectionId], roleids: selected, action: 'add' },
                    done: function() {
                        moveOptions(availableSelect, assignedSelect, selected);
                    },
                    fail: function(error) {
                        alert('Error al agregar roles: ' + error.message);
                    }
                }]);
            });

            removeBtn.addEventListener('click', function() {
                const selected = Array.from(assignedSelect.selectedOptions)
                    .map(o => parseInt(o.value));
                if (!selected.length) {
                    return;
                }

                Ajax.call([{
                    methodname: 'format_vle_update_section_role',
                    args: { sectionids: [sectionId], roleids: selected, action: 'remove' },
                    done: function() {
                        moveOptions(assignedSelect, availableSelect, selected);
                    },
                    fail: function(error) {
                        alert('Error al quitar roles: ' + error.message);
                    }
                }]);
            });
        }
    };
});
