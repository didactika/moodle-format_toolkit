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
 * Format toolkit mutations.
 *
 * An instance of this class will be used to add custom mutations to the course editor.
 * To make sure the addMutations method find the proper functions, all functions must
 * be declared as class attributes, not a simple methods. The reason is because many
 * plugins can add extra mutations to the course editor.
 *
 * @module     format_toolkit/mutations
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {getCurrentCourseEditor} from 'core_courseformat/courseeditor';
import DefaultMutations from 'core_courseformat/local/courseeditor/mutations';
import CourseActions from 'core_courseformat/local/content/actions';
import Notification from 'core/notification';
import {get_string as getString} from 'core/str';

class ToolkitMutations extends DefaultMutations {

    /**
     * Constructor for the custom mutations.
     *
     * @param {Array} allowedSections List of section IDs where the user has permission.
     */
    constructor(allowedSections) {
        super();
        this.allowedSections = (allowedSections || []).map(id => parseInt(id, 10));
    }

    /**
     * Highlight sections.
     *
     * It is important to note this mutation method is declared as a class attribute,
     * See the class jsdoc for more details on why.
     *
     * @param {StateManager} stateManager the current state manager
     * @param {array} sectionIds the list of section ids
     */
    sectionHighlight = async function(stateManager, sectionIds) {
        const logEntry = this._getLoggerEntry(
            stateManager,
            'section_highlight',
            sectionIds,
            {component: 'format_toolkit'}
        );
        const course = stateManager.get('course');
        this.sectionLock(stateManager, sectionIds, true);
        const updates = await this._callEditWebservice('section_highlight', course.id, sectionIds);
        stateManager.processUpdates(updates);
        this.sectionLock(stateManager, sectionIds, false);
        stateManager.addLoggerEntry(await logEntry);

    };

    /**
     * Unhighlight sections.
     *
     * It is important to note this mutation method is declared as a class attribute,
     * See the class jsdoc for more details on why.
     *
     * @param {StateManager} stateManager the current state manager
     * @param {array} sectionIds the list of section ids
     */
    sectionUnhighlight = async function(stateManager, sectionIds) {
        const logEntry = this._getLoggerEntry(
            stateManager,
            'section_unhighlight',
            sectionIds,
            {component: 'format_toolkit'}
        );
        const course = stateManager.get('course');
        this.sectionLock(stateManager, sectionIds, true);
        const updates = await this._callEditWebservice('section_unhighlight', course.id, sectionIds);
        stateManager.processUpdates(updates);
        this.sectionLock(stateManager, sectionIds, false);
        stateManager.addLoggerEntry(await logEntry);
    };

    /**
     * Override cmMove (Move activity).
     *
     * @param {Object} stateManager The current state manager
     * @param {Array} cmids The list of cm ids to move
     * @param {Number} targetSectionId The target section id
     * @param {Number} targetCmId The target cm id
     */
    async cmMove(stateManager, cmids, targetSectionId, targetCmId) {
        const state = stateManager.state;

        let finalDestId = targetSectionId;

        if (finalDestId === null || finalDestId === undefined) {
            if (targetCmId) {
                const targetCm = state.cm.get(targetCmId);
                if (targetCm) {
                    finalDestId = targetCm.sectionid;
                }
            }
        }

        finalDestId = parseInt(finalDestId, 10);

        if (isNaN(finalDestId)) {
            return;
        }

        for (const cmid of cmids) {
            const cm = state.cm.get(cmid);
            if (!cm) {
                continue;
            }

            const sourceSectionId = parseInt(cm.sectionid, 10);

            if (!this.allowedSections.includes(sourceSectionId)) {

                Notification.alert(
                    getString('error', 'core'),
                    getString('movecm_error_permission_source', 'format_toolkit'),
                    getString('movecm_error_btn_ok', 'format_toolkit')
                );

                return;
            }

            if (sourceSectionId !== finalDestId) {

                if (!this.allowedSections.includes(finalDestId)) {

                    Notification.alert(
                        getString('error', 'core'),
                        getString('movecm_error_permission_target', 'format_toolkit'),
                        getString('movecm_error_btn_ok', 'format_toolkit')
                    );

                    return;
                }
            }
        }

        return super.cmMove(stateManager, cmids, targetSectionId, targetCmId);
    }
}

/**
 * Init function to register the mutations.
 *
 * @param {Array} allowedSections List of section IDs allowed from PHP.
 */
export const init = (allowedSections) => {
    const courseEditor = getCurrentCourseEditor();
    // Some plugin (activity or block) may have their own mutations already registered.
    // This is why we use addMutations instead of setMutations here.
    courseEditor.setMutations(new ToolkitMutations(allowedSections));
    // Add direct mutation content actions.
    CourseActions.addActions({
        sectionHighlight: 'sectionHighlight',
        sectionUnhighlight: 'sectionUnhighlight',
    });
};
