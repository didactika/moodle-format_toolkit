/**
 * Module to manage the role selector in VLE sections.
 * @module vlefeature_sectionroles/course_section_role_selector
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import $ from 'jquery';
import Ajax from 'core/ajax';
import Notification from 'core/notification';

/**
 * Helper function to visually change the icon.
 *
 * @param {jQuery} icon The icon element.
 * @param {boolean} checked Whether it should be checked or not.
 */
const toggleIcon = (icon, checked) => {
    if (checked) {
        icon.removeClass('far fa-square text-muted')
            .addClass('fa fa-check-square text-primary');
    } else {
        icon.removeClass('fa fa-check-square text-primary')
            .addClass('far fa-square text-muted');
    }
};

/**
 * Initializes the role selector for a specific section.
 *
 * @param {string} containerId The ID selector of the HTML container.
 * @param {int} sectionId The ID of the section.
 */
export const init = (containerId, sectionId) => {
    const container = $(containerId);

    container.on('click', '.role-selector-item', (e) => {
        e.preventDefault();
        e.stopPropagation();

        const item = $(e.currentTarget);
        const icon = item.find('.checkbox-icon');
        const roleId = item.data('roleid');

        const isChecked = icon.hasClass('fa-check-square');
        const action = isChecked ? 'remove' : 'add';

        toggleIcon(icon, !isChecked);

        Ajax.call([{
            methodname: 'vlefeature_sectionroles_update_section_role',
            args: {
                sectionids: [sectionId],
                roleids: [roleId],
                action: action
            }
        }])[0].fail((ex) => {
            toggleIcon(icon, isChecked);
            Notification.exception(ex);
        });
    });
};
