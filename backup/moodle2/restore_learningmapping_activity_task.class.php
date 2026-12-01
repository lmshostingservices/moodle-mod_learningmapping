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

/**
 * mod_learningmapping file.
 *
 * @package    mod_learningmapping
 * @copyright  2026 LMS-Labs
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/learningmapping/backup/moodle2/restore_learningmapping_stepslib.php');

/**
 * Restore learningmapping activity task.
 *
 * @package    mod_learningmapping
 * @copyright  2026 LMS-Labs
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class restore_learningmapping_activity_task extends restore_activity_task {
    /**
     * Define this task's settings.
     */
    protected function define_my_settings() {
    }

    /**
     * Define this task's steps.
     */
    protected function define_my_steps() {
        $this->add_step(new restore_learningmapping_activity_structure_step('learningmapping_structure', 'learningmapping.xml'));
    }

    /**
     * Contents to decode on restore.
     */
    public static function define_decode_contents() {
        $contents = [];
        $contents[] = new restore_decode_content('learningmapping', ['intro'], 'learningmapping');
        return $contents;
    }

    /**
     * Link decoding rules.
     */
    public static function define_decode_rules() {
        $rules = [];
        $rules[] = new restore_decode_rule('LEARNINGMAPPINGVIEWBYID', '/mod/learningmapping/view.php?id=$1', 'course_module');
        $rules[] = new restore_decode_rule('LEARNINGMAPPINGINDEX', '/mod/learningmapping/index.php?id=$1', 'course');
        return $rules;
    }

    /**
     * Log rules for this activity.
     */
    public static function define_restore_log_rules() {
        return [];
    }

    /**
     * Course-level log rules.
     */
    public static function define_restore_log_rules_for_course() {
        return [];
    }
}
