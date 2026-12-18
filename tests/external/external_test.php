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

namespace mod_learningmapping\external;

use core_external\external_api;

/**
 * Tests for the AI Mapping editor's external functions and the view event.
 *
 * @package    mod_learningmapping
 * @copyright  2026 LMS-Labs
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \mod_learningmapping\external\mapping_api
 * @covers     \mod_learningmapping\external\save_mapping
 * @covers     \mod_learningmapping\external\scan_course
 * @covers     \mod_learningmapping\external\get_credits
 * @covers     \mod_learningmapping\local\service
 * @covers     ::learningmapping_view
 */
final class external_test extends \advanced_testcase {
    /** @var \stdClass */
    protected $course;

    /** @var \stdClass */
    protected $mapping;

    /**
     * Make a course with an AI Mapping and a page.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->course = $this->getDataGenerator()->create_course(['enablecompletion' => 1]);
        $this->mapping = $this->getDataGenerator()->create_module('learningmapping', [
            'course' => $this->course->id,
            'name' => 'Mapping',
        ]);
        $this->getDataGenerator()->create_module('page', ['course' => $this->course->id, 'name' => 'Safety page']);
    }

    /**
     * A teacher can scan the course and save the table.
     */
    public function test_teacher_scan_and_save(): void {
        global $DB;
        $teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');
        $this->setUser($teacher);

        $reply = scan_course::execute($this->mapping->id);
        $reply = external_api::clean_returnvalue(scan_course::execute_returns(), $reply);
        $data = json_decode($reply['json'], true);
        $this->assertTrue($data['success']);
        $names = array_column($data['modules'], 'name');
        $this->assertContains('Safety page', $names);
        $this->assertNotContains('Mapping', $names);

        $table = ['rows' => [['id' => 'r1']], 'columns' => [['id' => 'c1']], 'cells' => ['r1_c1' => 'x']];
        $reply = save_mapping::execute($this->mapping->id, json_encode($table), 'BSBWHS411');
        $reply = external_api::clean_returnvalue(save_mapping::execute_returns(), $reply);
        $this->assertTrue($reply['success']);
        $record = $DB->get_record('learningmapping', ['id' => $this->mapping->id]);
        $this->assertSame('BSBWHS411', $record->unitcode);
        $saved = json_decode(\mod_learningmapping\manifest_storage::decompress($record->mappingdata), true);
        $this->assertSame('x', $saved['cells']['r1_c1']);
    }

    /**
     * Without LMS Labs credentials the credit check says so, and makes no request.
     */
    public function test_credits_not_configured(): void {
        $teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');
        $this->setUser($teacher);
        $reply = get_credits::execute($this->mapping->id);
        $reply = external_api::clean_returnvalue(get_credits::execute_returns(), $reply);
        $this->assertFalse($reply['ok']);
        $this->assertSame(get_string('error_notconfigured', 'learningmapping'), $reply['error']);
    }

    /**
     * A student may not call the editor's functions.
     */
    public function test_student_refused(): void {
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->setUser($student);
        $this->expectException(\required_capability_exception::class);
        save_mapping::execute($this->mapping->id, json_encode(['rows' => [], 'columns' => [], 'cells' => []]), '');
    }

    /**
     * A user outside the course may not call them either.
     */
    public function test_outsider_refused(): void {
        $this->setUser($this->getDataGenerator()->create_user());
        $this->expectException(\require_login_exception::class);
        scan_course::execute($this->mapping->id);
    }

    /**
     * Viewing the activity triggers the course module viewed event.
     */
    public function test_view_event(): void {
        global $CFG;
        require_once($CFG->dirroot . '/mod/learningmapping/lib.php');
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->setUser($student);
        $cm = get_coursemodule_from_instance('learningmapping', $this->mapping->id);
        $context = \context_module::instance($cm->id);
        $sink = $this->redirectEvents();
        learningmapping_view($this->mapping, $this->course, $cm, $context);
        $events = $sink->get_events();
        $sink->close();
        $viewed = array_filter($events, function ($e) {
            return $e instanceof \mod_learningmapping\event\course_module_viewed;
        });
        $this->assertCount(1, $viewed);
        $event = reset($viewed);
        $this->assertEquals($context, $event->get_context());
        $this->assertEquals($this->mapping->id, $event->objectid);
    }
}
