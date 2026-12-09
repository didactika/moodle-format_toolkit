<?php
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

namespace format_toolkit;

use core_external\external_api;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/course/lib.php');

/**
 * Topics course format related unit tests.
 *
 * @package    format_toolkit
 * @copyright  2015 Marina Glancy
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \format_toolkit
 */
final class format_toolkit_test extends \advanced_testcase {
    /**
     * Tests for format_toolkit::get_section_name method with default section names.
     *
     * @return void
     */
    public function test_get_section_name(): void {
        global $DB;
        $this->resetAfterTest(true);

        // Generate a course with 5 sections.
        $generator = $this->getDataGenerator();
        $numsections = 5;
        $course = $generator->create_course(
            ['numsections' => $numsections, 'format' => 'toolkit'],
            ['createsections' => true]
        );

        // Get section names for course.
        $coursesections = $DB->get_records('course_sections', ['course' => $course->id]);

        // Test get_section_name with default section names.
        $courseformat = course_get_format($course);
        foreach ($coursesections as $section) {
            // Assert that with unmodified section names, get_section_name returns the same result as get_default_section_name.
            $this->assertEquals($courseformat->get_default_section_name($section), $courseformat->get_section_name($section));
        }
    }

    /**
     * Tests for format_toolkit::get_section_name method with modified section names.
     *
     * @return void
     */
    public function test_get_section_name_customised(): void {
        global $DB;
        $this->resetAfterTest(true);

        // Generate a course with 5 sections.
        $generator = $this->getDataGenerator();
        $numsections = 5;
        $course = $generator->create_course(
            ['numsections' => $numsections, 'format' => 'toolkit'],
            ['createsections' => true]
        );

        // Get section names for course.
        $coursesections = $DB->get_records('course_sections', ['course' => $course->id]);

        // Modify section names.
        $customname = 'Custom Section';
        foreach ($coursesections as $section) {
            $section->name = "$customname $section->section";
            $DB->update_record('course_sections', $section);
        }

        // Requery updated section names then test get_section_name.
        $coursesections = $DB->get_records('course_sections', ['course' => $course->id]);
        $courseformat = course_get_format($course);
        foreach ($coursesections as $section) {
            // Assert that with modified section names, get_section_name returns the modified section name.
            $this->assertEquals($section->name, $courseformat->get_section_name($section));
        }
    }

    /**
     * Tests for format_toolkit::get_default_section_name.
     *
     * @return void
     */
    public function test_get_default_section_name(): void {
        global $DB;
        $this->resetAfterTest(true);

        // Generate a course with 5 sections.
        $generator = $this->getDataGenerator();
        $numsections = 5;
        $course = $generator->create_course(
            ['numsections' => $numsections, 'format' => 'toolkit'],
            ['createsections' => true]
        );

        // Get section names for course.
        $coursesections = $DB->get_records('course_sections', ['course' => $course->id]);

        // Test get_default_section_name with default section names.
        $courseformat = course_get_format($course);
        foreach ($coursesections as $section) {
            if ($section->section == 0) {
                $sectionname = get_string('section0name', 'format_toolkit');
                $this->assertEquals($sectionname, $courseformat->get_default_section_name($section));
            } else {
                $sectionname = get_string('newsection', 'format_toolkit');
                $this->assertEquals($sectionname, $courseformat->get_default_section_name($section));
            }
        }
    }

    /**
     * Test web service updating section name.
     *
     * @return void
     */
    public function test_update_inplace_editable(): void {
        global $CFG, $DB, $PAGE;
        require_once($CFG->dirroot . '/lib/external/externallib.php');

        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        $course = $this->getDataGenerator()->create_course(
            ['numsections' => 5, 'format' => 'toolkit'],
            ['createsections' => true]
        );
        $section = $DB->get_record('course_sections', ['course' => $course->id, 'section' => 2]);

        // Call webservice without necessary permissions.
        try {
            \core_external::update_inplace_editable('format_toolkit', 'sectionname', $section->id, 'New section name');
            $this->fail('Exception expected');
        } catch (\moodle_exception $e) {
            $this->assertEquals(
                'Course or activity not accessible. (Not enrolled)',
                $e->getMessage()
            );
        }

        // Change to teacher and make sure that section name can be updated using web service update_inplace_editable().
        $teacherrole = $DB->get_record('role', ['shortname' => 'editingteacher']);
        $this->getDataGenerator()->enrol_user($user->id, $course->id, $teacherrole->id);

        $res = \core_external::update_inplace_editable('format_toolkit', 'sectionname', $section->id, 'New section name');
        $res = external_api::clean_returnvalue(\core_external::update_inplace_editable_returns(), $res);
        $this->assertEquals('New section name', $res['value']);
        $this->assertEquals('New section name', $DB->get_field('course_sections', 'name', ['id' => $section->id]));
    }

    /**
     * Test callback updating section name.
     *
     * @return void
     */
    public function test_inplace_editable(): void {
        global $DB, $PAGE;

        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course(
            ['numsections' => 5, 'format' => 'toolkit'],
            ['createsections' => true]
        );
        $teacherrole = $DB->get_record('role', ['shortname' => 'editingteacher']);
        $this->getDataGenerator()->enrol_user($user->id, $course->id, $teacherrole->id);
        $this->setUser($user);

        $section = $DB->get_record('course_sections', ['course' => $course->id, 'section' => 2]);

        // Call callback format_toolkit_inplace_editable() directly.
        $tmpl = component_callback('format_toolkit', 'inplace_editable', ['sectionname', $section->id, 'Rename me again']);
        $this->assertInstanceOf('core\output\inplace_editable', $tmpl);
        $res = $tmpl->export_for_template($PAGE->get_renderer('core'));
        $this->assertEquals('Rename me again', $res['value']);
        $this->assertEquals('Rename me again', $DB->get_field('course_sections', 'name', ['id' => $section->id]));

        // Try updating using callback from mismatching course format.
        try {
            component_callback('format_weeks', 'inplace_editable', ['sectionname', $section->id, 'New name']);
            $this->fail('Exception expected');
        } catch (\moodle_exception $e) {
            $this->assertEquals(1, preg_match('/^Can\'t find data record in database/', $e->getMessage()));
        }
    }

    /**
     * Test get_default_course_enddate.
     *
     * @return void
     */
    public function test_default_course_enddate(): void {
        global $CFG, $DB;

        $this->resetAfterTest(true);

        require_once($CFG->dirroot . '/course/tests/fixtures/testable_course_edit_form.php');

        $this->setTimezone('UTC');

        $params = ['format' => 'toolkit', 'numsections' => 5, 'startdate' => 1445644800];
        $course = $this->getDataGenerator()->create_course($params);
        $category = $DB->get_record('course_categories', ['id' => $course->category]);

        $args = [
            'course' => $course,
            'category' => $category,
            'editoroptions' => [
                'context' => \context_course::instance($course->id),
                'subdirs' => 0,
            ],
            'returnto' => new \moodle_url('/'),
            'returnurl' => new \moodle_url('/'),
        ];

        $courseform = new \testable_course_edit_form(null, $args);
        $courseform->definition_after_data();

        $enddate = $params['startdate'] + get_config('moodlecourse', 'courseduration');

        $weeksformat = course_get_format($course->id);
        $this->assertEquals($enddate, $weeksformat->get_default_course_enddate($courseform->get_quick_form()));
    }

    /**
     * Test for get_view_url() to ensure that the url is only given for the correct cases.
     *
     * @return void
     */
    public function test_get_view_url(): void {
        $this->resetAfterTest();

        // Generate a course with two sections (0 and 1) and two modules.
        $generator = $this->getDataGenerator();
        $course1 = $generator->create_course(['format' => 'toolkit']);
        course_create_sections_if_missing($course1, [0, 1]);

        $data = (object)['id' => $course1->id];
        $format = course_get_format($course1);
        $format->update_course_format_options($data);

        // In page.
        $this->assertNotEmpty($format->get_view_url(null));
        $this->assertNotEmpty($format->get_view_url(0));
        $this->assertNotEmpty($format->get_view_url(1));

        // Navigation.
        $this->assertStringContainsString('course/view.php', $format->get_view_url(0));
        $this->assertStringContainsString('course/view.php', $format->get_view_url(1));
        $this->assertStringContainsString('course/section.php', $format->get_view_url(0, ['navigation' => 1]));
        $this->assertStringContainsString('course/section.php', $format->get_view_url(1, ['navigation' => 1]));
        // When sr parameter is defined, the section.php page should be returned.
        $this->assertStringContainsString('course/section.php', $format->get_view_url(0, ['sr' => 1]));
        $this->assertStringContainsString('course/section.php', $format->get_view_url(1, ['sr' => 1]));
        $this->assertStringContainsString('course/section.php', $format->get_view_url(0, ['sr' => 0]));
        $this->assertStringContainsString('course/section.php', $format->get_view_url(1, ['sr' => 0]));
    }

    /**
     * Test that the default active view resolves to standard when no subplugin views are configured.
     *
     * @return void
     */
    public function test_default_active_view_is_standard(): void {
        global $DB;

        $this->resetAfterTest();
        \format_toolkit\features\view_manager::reset_cache();

        $generator = $this->getDataGenerator();
        $course = $generator->create_course(['format' => 'toolkit']);
        $student = $generator->create_user();
        $studentrole = $DB->get_record('role', ['shortname' => 'student']);
        $generator->enrol_user($student->id, $course->id, $studentrole->id);

        $this->setUser($student);
        $format = course_get_format($course);
        $this->assertEquals(
            \format_toolkit\features\view_manager::VIEW_STANDARD,
            $format->get_active_view()
        );
        $this->assertNull($format->get_active_view_instance());
    }

    /**
     * Test persisting and resetting role priority and visibility configuration.
     *
     * @return void
     */
    public function test_role_views_settings_persistence(): void {
        $this->resetAfterTest();
        \format_toolkit\features\view_manager::reset_cache();

        $defaultorder = \format_toolkit\features\view_manager::get_role_priority_order();
        $this->assertNotEmpty($defaultorder);

        $reversed = array_reverse($defaultorder);
        $subset = array_slice($reversed, 0, min(2, count($reversed)));
        \format_toolkit\features\view_manager::save_role_settings($reversed, $subset);

        $this->assertEquals($reversed, \format_toolkit\features\view_manager::get_role_priority_order());
        $this->assertEquals($subset, \format_toolkit\features\view_manager::get_visible_role_ids());

        \format_toolkit\features\view_manager::reset_role_settings();
        $this->assertEquals($defaultorder, \format_toolkit\features\view_manager::get_role_priority_order());
        $this->assertEquals($defaultorder, \format_toolkit\features\view_manager::get_visible_role_ids());
    }

    /**
     * Test that layout selection course options are gated by the format/toolkit:selectlayout capability.
     *
     * @return void
     */
    public function test_course_format_options_selectlayout_permission(): void {
        global $DB;

        $this->resetAfterTest();
        \format_toolkit\features\view_manager::reset_cache();

        $generator = $this->getDataGenerator();
        $course = $generator->create_course(['format' => 'toolkit']);
        $student = $generator->create_user();
        $studentrole = $DB->get_record('role', ['shortname' => 'student']);
        $generator->enrol_user($student->id, $course->id, $studentrole->id);

        $this->setUser($student);
        $format = course_get_format($course);
        $studentoptions = $format->course_format_options(true);
        $this->assertArrayNotHasKey('defaultlayout', $studentoptions);

        $this->setAdminUser();
        $adminoptions = $format->course_format_options(true);
        $this->assertArrayHasKey('defaultlayout', $adminoptions);
        $this->assertArrayHasKey('standard', $adminoptions['defaultlayout']['element_attributes'][0]);
    }

    /**
     * Test persisting and resetting site fallback default and per-role site default views.
     *
     * @return void
     */
    public function test_site_and_role_default_views_persistence(): void {
        global $DB;

        $this->resetAfterTest();
        \format_toolkit\features\view_manager::reset_cache();

        $studentrole = $DB->get_record('role', ['shortname' => 'student'], '*', MUST_EXIST);
        $defaultorder = \format_toolkit\features\view_manager::get_role_priority_order();

        \format_toolkit\features\view_manager::save_role_settings(
            $defaultorder,
            $defaultorder,
            [(int)$studentrole->id => \format_toolkit\features\view_manager::VIEW_STANDARD],
            \format_toolkit\features\view_manager::VIEW_STANDARD
        );

        $this->assertEquals(
            \format_toolkit\features\view_manager::VIEW_STANDARD,
            \format_toolkit\features\view_manager::get_site_default_view()
        );
        $roledefaults = \format_toolkit\features\view_manager::get_role_default_views();
        $this->assertSame(
            \format_toolkit\features\view_manager::VIEW_STANDARD,
            $roledefaults[(int)$studentrole->id] ?? null
        );

        \format_toolkit\features\view_manager::reset_role_settings();
        $this->assertEquals(
            \format_toolkit\features\view_manager::VIEW_STANDARD,
            \format_toolkit\features\view_manager::get_site_default_view()
        );
        $this->assertEmpty(\format_toolkit\features\view_manager::get_role_default_views());
    }

    /**
     * Test adding, reordering, deleting, and resolving Scenario A cohort view rules.
     *
     * @return void
     */
    public function test_cohort_rules_crud_and_resolution(): void {
        global $DB;

        $this->resetAfterTest();
        \format_toolkit\features\view_manager::reset_cache();

        $generator = $this->getDataGenerator();
        $parentcat = $generator->create_category();
        $subcat = $generator->create_category(['parent' => $parentcat->id]);
        $othercat = $generator->create_category();

        $subcourse = $generator->create_course(['format' => 'toolkit', 'category' => $subcat->id]);
        $othercourse = $generator->create_course(['format' => 'toolkit', 'category' => $othercat->id]);

        $cohorta = $generator->create_cohort();
        $cohortb = $generator->create_cohort();

        $user = $generator->create_user();
        $studentrole = $DB->get_record('role', ['shortname' => 'student'], '*', MUST_EXIST);
        $generator->enrol_user($user->id, $subcourse->id, $studentrole->id);
        $generator->enrol_user($user->id, $othercourse->id, $studentrole->id);

        cohort_add_member($cohorta->id, $user->id);
        cohort_add_member($cohortb->id, $user->id);

        $views = \format_toolkit\features\view_manager::get_all_views();
        $targetview = !empty($views)
            ? array_key_first($views)
            : \format_toolkit\features\view_manager::VIEW_STANDARD;

        // Invalid input should be rejected cleanly.
        $this->assertFalse(\format_toolkit\features\view_manager::add_cohort_rule(0, 0, 0, $targetview));

        // Add rule scoped to parent category + cohort A, and a global rule for cohort B.
        $this->assertTrue(
            \format_toolkit\features\view_manager::add_cohort_rule(
                (int)$cohorta->id,
                (int)$studentrole->id,
                (int)$parentcat->id,
                $targetview
            )
        );
        $this->assertTrue(
            \format_toolkit\features\view_manager::add_cohort_rule(
                (int)$cohortb->id,
                0,
                0,
                \format_toolkit\features\view_manager::VIEW_STANDARD
            )
        );

        $rules = \format_toolkit\features\view_manager::get_cohort_rules();
        $this->assertCount(2, $rules);
        $firstid = $rules[0]['id'];
        $secondid = $rules[1]['id'];

        // In subcourse, Cohort A (parent category rule) matches first and applies $targetview.
        $subformat = course_get_format($subcourse);
        $this->assertEquals($targetview, $subformat->get_active_view());
        $this->setUser($user);
        $this->assertEquals(
            $targetview,
            \format_toolkit\features\view_manager::resolve_active_view($subformat, (int)$user->id)
        );

        // In othercourse, Cohort A's parent category scope does not match, so Cohort B's standard rule applies.
        $otherformat = course_get_format($othercourse);
        $this->assertEquals(
            \format_toolkit\features\view_manager::VIEW_STANDARD,
            \format_toolkit\features\view_manager::resolve_active_view($otherformat, (int)$user->id)
        );

        // Move second rule above first rule: now Cohort B ('standard') takes precedence even in subcourse.
        \format_toolkit\features\view_manager::move_cohort_rule($secondid, -1);
        $reordered = \format_toolkit\features\view_manager::get_cohort_rules();
        $this->assertSame($secondid, $reordered[0]['id']);
        $this->assertEquals(
            \format_toolkit\features\view_manager::VIEW_STANDARD,
            \format_toolkit\features\view_manager::resolve_active_view($subformat, (int)$user->id)
        );

        // Delete moved rule and verify remaining rule count.
        \format_toolkit\features\view_manager::delete_cohort_rule($secondid);
        $remaining = \format_toolkit\features\view_manager::get_cohort_rules();
        $this->assertCount(1, $remaining);
        $this->assertSame($firstid, $remaining[0]['id']);
    }

    /**
     * Test decoupling between course-form role visibility and runtime resolution/existing overrides.
     *
     * @return void
     */
    public function test_role_visibility_decoupled_from_resolution(): void {
        global $DB;

        $this->resetAfterTest();
        \format_toolkit\features\view_manager::reset_cache();
        $this->setAdminUser();

        $generator = $this->getDataGenerator();
        $studentrole = $DB->get_record('role', ['shortname' => 'student'], '*', MUST_EXIST);
        $rolekey = 'rolelayout_' . (int)$studentrole->id;

        $coursewithoverride = $generator->create_course([
            'format' => 'toolkit',
            $rolekey => \format_toolkit\features\view_manager::VIEW_STANDARD,
        ]);
        $coursewithoutoverride = $generator->create_course(['format' => 'toolkit']);

        // Hide the student role from new course settings dropdowns.
        $order = \format_toolkit\features\view_manager::get_role_priority_order();
        \format_toolkit\features\view_manager::save_role_settings($order, []);

        $formatwith = course_get_format($coursewithoverride);
        $formatwithout = course_get_format($coursewithoutoverride);

        // Runtime options (foreditform=false) must still include rolelayout_{roleid} for all assignable roles.
        $this->assertArrayHasKey($rolekey, $formatwith->course_format_options(false));
        $this->assertArrayHasKey($rolekey, $formatwithout->course_format_options(false));

        // Edit form options (foreditform=true) keep hidden role visible ONLY when an override is already saved.
        $this->assertArrayHasKey($rolekey, $formatwith->course_format_options(true));
        $this->assertArrayNotHasKey($rolekey, $formatwithout->course_format_options(true));
    }
}
