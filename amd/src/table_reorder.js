// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Drag-and-drop and keyboard row reordering for Toolkit configuration tables.
 *
 * Rows inside `[data-reorder-table]` are dragged via their left `.ftk-drag-handle` grip
 * (or reordered with ArrowUp / ArrowDown when focused) and persisted silently via fetch().
 *
 * @module     format_toolkit/table_reorder
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Persists the current DOM row order silently to the server.
 *
 * @param {HTMLTableElement} table Reorderable table element.
 */
const persistOrder = (table) => {
    const url = table.dataset.reorderUrl;
    const sesskey = table.dataset.reorderSesskey;
    const action = table.dataset.reorderAction;
    const field = table.dataset.reorderField;
    if (!url || !sesskey || !action || !field) {
        return;
    }

    const formData = new FormData();
    formData.append('sesskey', sesskey);
    formData.append('ajax', '1');
    formData.append(action, '1');

    table.querySelectorAll('tbody tr[data-drag-row]').forEach((row) => {
        const itemId = row.dataset.itemId || '';
        if (itemId !== '') {
            formData.append(field, itemId);
        }
    });

    window.fetch(url, {
        method: 'POST',
        credentials: 'same-origin',
        body: formData,
    }).catch(() => {
        // Ignore transient network errors; regular form Save also persists full order.
    });
};

/**
 * Returns a serialized signature of row item IDs for change detection.
 *
 * @param {HTMLTableSectionElement} tbody Table body element.
 * @returns {string}
 */
const getOrderSignature = (tbody) => Array.from(tbody.querySelectorAll('tr[data-drag-row]'))
    .map((row) => row.dataset.itemId || '')
    .join(',');

/**
 * Binds drag-and-drop and keyboard ArrowUp/ArrowDown reordering on a table.
 *
 * @param {HTMLTableElement} table Target table element.
 */
const bindTable = (table) => {
    if (table.dataset.reorderBound === '1') {
        return;
    }
    const tbody = table.tBodies[0];
    if (!tbody) {
        return;
    }
    table.dataset.reorderBound = '1';

    let draggedRow = null;
    let startSignature = '';

    tbody.addEventListener('mousedown', (event) => {
        const handle = event.target instanceof Element ? event.target.closest('.ftk-drag-handle') : null;
        if (!handle) {
            return;
        }
        const row = handle.closest('tr[data-drag-row]');
        if (!row) {
            return;
        }
        row.draggable = true;
        const releaseDraggable = () => {
            if (draggedRow !== row) {
                row.draggable = false;
            }
            document.removeEventListener('mouseup', releaseDraggable);
        };
        document.addEventListener('mouseup', releaseDraggable);
    });

    tbody.addEventListener('dragstart', (event) => {
        const row = event.target instanceof Element ? event.target.closest('tr[data-drag-row]') : null;
        if (!row || !row.draggable) {
            return;
        }
        draggedRow = row;
        startSignature = getOrderSignature(tbody);
        row.classList.add('ftk-row-dragging');
        table.classList.add('ftk-is-dragging');
        if (event.dataTransfer) {
            event.dataTransfer.effectAllowed = 'move';
            event.dataTransfer.setData('text/plain', row.dataset.itemId || '');
        }
    });

    tbody.addEventListener('dragover', (event) => {
        if (!draggedRow) {
            return;
        }
        event.preventDefault();
        if (event.dataTransfer) {
            event.dataTransfer.dropEffect = 'move';
        }
        const targetRow = event.target instanceof Element ? event.target.closest('tr[data-drag-row]') : null;
        if (!targetRow || targetRow === draggedRow) {
            return;
        }
        const rect = targetRow.getBoundingClientRect();
        const insertAfter = event.clientY > rect.top + (rect.height / 2);
        tbody.insertBefore(draggedRow, insertAfter ? targetRow.nextElementSibling : targetRow);
    });

    tbody.addEventListener('drop', (event) => {
        if (draggedRow) {
            event.preventDefault();
        }
    });

    tbody.addEventListener('dragend', () => {
        if (!draggedRow) {
            return;
        }
        draggedRow.classList.remove('ftk-row-dragging');
        draggedRow.draggable = false;
        draggedRow = null;
        table.classList.remove('ftk-is-dragging');
        if (getOrderSignature(tbody) !== startSignature) {
            persistOrder(table);
        }
    });

    tbody.addEventListener('keydown', (event) => {
        const handle = event.target instanceof Element ? event.target.closest('.ftk-drag-handle') : null;
        if (!handle || (event.key !== 'ArrowUp' && event.key !== 'ArrowDown')) {
            return;
        }
        const row = handle.closest('tr[data-drag-row]');
        if (!row) {
            return;
        }
        const sibling = event.key === 'ArrowUp' ? row.previousElementSibling : row.nextElementSibling;
        if (!sibling || !sibling.matches('tr[data-drag-row]')) {
            return;
        }
        event.preventDefault();
        tbody.insertBefore(row, event.key === 'ArrowUp' ? sibling : sibling.nextElementSibling);
        handle.focus();
        persistOrder(table);
    });
};

/**
 * Initializes row drag-and-drop reordering for all marked tables in `.ftk`.
 */
export const init = () => {
    document.querySelectorAll('.ftk table[data-reorder-table]').forEach(bindTable);
};
