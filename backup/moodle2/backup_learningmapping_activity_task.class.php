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

require_once($CFG->dirroot . '/mod/learningmapping/backup/moodle2/backup_learningmapping_stepslib.php');

/**
 * Backup learningmapping activity task.
 *
 * @package    mod_learningmapping
 * @copyright  2026 LMS-Labs
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class backup_learningmapping_activity_task extends backup_activity_task {
    /**
     * Define this task's settings.
     */
    protected function define_my_settings() {
    }

    /**
     * Define this task's steps.
     */
    protected function define_my_steps() {
        $this->add_step(new backup_learningmapping_activity_structure_step('learningmapping_structure', 'learningmapping.xml'));
    }

    /**
     * Encode links to this activity for backup.
     *
     * @param mixed $content
     */
    public static function encode_content_links($content) {
        global $CFG;

        $base = preg_quote($CFG->wwwroot, '/');

        $search = '/(' . $base . '\/mod\/learningmapping\/index\.php\?id\=)([0-9]+)/';
        $content = preg_replace($search, '$@LEARNINGMAPPINGINDEX*$2@$', $content);

        $search = '/(' . $base . '\/mod\/learningmapping\/view\.php\?id\=)([0-9]+)/';
        $content = preg_replace($search, '$@LEARNINGMAPPINGVIEWBYID*$2@$', $content);

        return $content;
    }
}
