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
 * Custom styled dropdown menu for single selects inside Didactika Toolkit screens.
 *
 * Replaces the native browser popup list on eligible single-select controls inside
 * `.ftk` with a `[data-region="select-menu"]` listbox matching the Didactika design
 * system while keeping the underlying `<select>` value and change events intact.
 *
 * @module     format_toolkit/select_menu
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const SELECTOR = '.ftk select.form-select, .ftk select.custom-select';

let current = null;
let initialized = false;

/**
 * Checks whether a select element should open the styled menu.
 *
 * @param {HTMLSelectElement} select Candidate select element.
 * @returns {boolean}
 */
const isEligible = (select) => !select.multiple && select.size <= 1 && !select.disabled;

/**
 * Closes any currently open select menu.
 *
 * @param {boolean} restoreFocus Whether focus should return to the select control.
 */
const close = (restoreFocus = false) => {
    if (!current) {
        return;
    }
    const {select, menu} = current;
    menu.remove();
    select.removeAttribute('aria-expanded');
    current = null;
    if (restoreFocus) {
        select.focus();
    }
};

/**
 * Chooses an option from the open menu and syncs the underlying select.
 *
 * @param {number} index Entry index in the open menu.
 */
const choose = (index) => {
    if (!current) {
        return;
    }
    const {select, entries} = current;
    const entry = entries[index];
    if (!entry || entry.option.disabled) {
        return;
    }
    const changed = select.selectedIndex !== entry.option.index;
    select.selectedIndex = entry.option.index;
    if (changed) {
        select.dispatchEvent(new Event('input', {bubbles: true}));
        select.dispatchEvent(new Event('change', {bubbles: true}));
    }
    close(true);
};

/**
 * Moves active focus within the open listbox menu to the next enabled entry.
 *
 * @param {number} index Target entry index (supports wrapping).
 */
const activate = (index) => {
    if (!current) {
        return;
    }
    const {entries, menu} = current;
    const count = entries.length;
    const stepDir = index >= 0 ? 1 : -1;
    for (let step = 0; step < count; step += 1) {
        const at = (index + (step * stepDir) + (count * 2)) % count;
        const entry = entries[at];
        if (entry && !entry.option.disabled) {
            entries.forEach((item) => {
                item.button.classList.toggle('is-active', item === entry);
            });
            entry.button.focus();
            entry.button.scrollIntoView({block: 'nearest'});
            return;
        }
    }
    menu.focus();
};

/**
 * Populates a menu element from a select's options and optgroups.
 *
 * @param {HTMLSelectElement} select Source select control.
 * @param {HTMLElement} menu Destination menu container.
 * @returns {Array<{option: HTMLOptionElement, button: HTMLButtonElement}>}
 */
const buildEntries = (select, menu) => {
    const entries = [];
    const addOption = (option) => {
        if (option.hidden) {
            return;
        }
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'dropdown-item';
        button.setAttribute('role', 'option');
        button.setAttribute('aria-selected', String(option.selected));
        if (option.disabled) {
            button.classList.add('disabled');
            button.setAttribute('aria-disabled', 'true');
            button.tabIndex = -1;
        }
        button.textContent = option.textContent;
        menu.appendChild(button);
        entries.push({option, button});
    };

    Array.from(select.children).forEach((child) => {
        if (child.tagName === 'OPTGROUP') {
            const header = document.createElement('h6');
            header.className = 'dropdown-header';
            header.textContent = child.label;
            menu.appendChild(header);
            Array.from(child.children).forEach((opt) => {
                if (opt.tagName === 'OPTION') {
                    addOption(opt);
                }
            });
        } else if (child.tagName === 'OPTION') {
            addOption(child);
        }
    });

    return entries;
};

/**
 * Handles keyboard navigation inside the open menu.
 *
 * @param {KeyboardEvent} event Keydown event on menu.
 * @param {Array<{option: HTMLOptionElement, button: HTMLButtonElement}>} entries Menu items.
 */
const handleMenuKeydown = (event, entries) => {
    const at = entries.findIndex((entry) => entry.button === document.activeElement);
    if (event.key === 'ArrowDown') {
        event.preventDefault();
        activate(at + 1);
    } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        activate(at <= 0 ? -1 : at - 1);
    } else if (event.key === 'Home') {
        event.preventDefault();
        activate(0);
    } else if (event.key === 'End') {
        event.preventDefault();
        activate(-1);
    } else if (event.key === 'Escape') {
        event.preventDefault();
        event.stopPropagation();
        close(true);
    } else if (event.key === 'Tab') {
        close(false);
    } else if (event.key.length === 1 && /\S/.test(event.key)) {
        const letter = event.key.toLowerCase();
        const from = at + 1;
        const rotated = [...entries.slice(from), ...entries.slice(0, from)];
        const found = rotated.find((entry) => {
            if (entry.option.disabled) {
                return false;
            }
            const label = (entry.option.textContent || '').trim().toLowerCase();
            return label.startsWith(letter);
        });
        if (found) {
            activate(entries.indexOf(found));
        }
    }
};

/**
 * Opens the custom styled dropdown menu anchored to the given select element.
 *
 * @param {HTMLSelectElement} select Target select element.
 */
const open = (select) => {
    const container = select.closest('.ftk');
    if (!container) {
        return;
    }
    close(false);

    const menu = document.createElement('div');
    menu.className = 'dropdown-menu show';
    menu.dataset.region = 'select-menu';
    menu.setAttribute('role', 'listbox');
    menu.tabIndex = -1;

    const entries = buildEntries(select, menu);
    container.appendChild(menu);

    const fRect = container.getBoundingClientRect();
    const sRect = select.getBoundingClientRect();
    menu.style.minWidth = `${sRect.width}px`;

    const height = menu.offsetHeight;
    const below = window.innerHeight - sRect.bottom;
    const placeAbove = below < height + 12 && sRect.top > height + 12;
    const top = placeAbove ? (sRect.top - fRect.top - height - 2) : (sRect.bottom - fRect.top + 2);
    const maxLeft = Math.max(0, fRect.width - menu.offsetWidth);
    const left = Math.max(0, Math.min(sRect.left - fRect.left, maxLeft));

    menu.style.left = `${left}px`;
    menu.style.top = `${top}px`;

    select.setAttribute('aria-expanded', 'true');
    current = {select, menu, entries, container};

    menu.addEventListener('click', (event) => {
        const button = event.target.closest('button.dropdown-item');
        const at = entries.findIndex((entry) => entry.button === button);
        if (at >= 0) {
            choose(at);
        }
    });

    menu.addEventListener('keydown', (event) => handleMenuKeydown(event, entries));

    const selectedIndex = entries.findIndex((entry) => entry.option.selected);
    activate(selectedIndex >= 0 ? selectedIndex : 0);
};

/**
 * Initializes global delegated listeners for `.ftk` single-select menus.
 */
export const init = () => {
    if (initialized) {
        return;
    }
    initialized = true;

    document.addEventListener('mousedown', (event) => {
        const target = event.target instanceof Element ? event.target : null;
        if (!target) {
            return;
        }
        if (current && !current.menu.contains(target)) {
            const sameSelect = target.closest('select') === current.select;
            close(false);
            if (sameSelect) {
                event.preventDefault();
                return;
            }
        }
        const select = target.closest(SELECTOR);
        if (!select || !isEligible(select)) {
            return;
        }
        event.preventDefault();
        select.focus();
        open(select);
    });

    document.addEventListener('keydown', (event) => {
        const target = event.target instanceof Element ? event.target : null;
        if (!target || current) {
            return;
        }
        const select = target.closest(SELECTOR);
        if (!select || !isEligible(select)) {
            return;
        }
        if (event.key === 'Enter' || event.key === ' ' || event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            open(select);
        }
    });

    window.addEventListener('resize', () => close(false));
    window.addEventListener('scroll', (event) => {
        if (current && !current.menu.contains(event.target)) {
            close(false);
        }
    }, {capture: true, passive: true});
};
