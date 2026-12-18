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
 * External functions used by the AI Mapping editor.
 *
 * @package    mod_learningmapping
 * @copyright  2026 LMS-Labs
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'mod_learningmapping_get_credits' => [
        'classname' => 'mod_learningmapping\external\get_credits',
        'description' => 'Read the site\'s LMS Labs credit balance before an AI Analyse.',
        'type' => 'read',
        'ajax' => true,
        'capabilities' => 'mod/learningmapping:manage',
    ],
    'mod_learningmapping_analyse_mapping' => [
        'classname' => 'mod_learningmapping\external\analyse_mapping',
        'description' => 'Suggest the mapping with AI.',
        'type' => 'write',
        'ajax' => true,
        'capabilities' => 'mod/learningmapping:manage',
    ],
    'mod_learningmapping_analyse_conditions' => [
        'classname' => 'mod_learningmapping\external\analyse_conditions',
        'description' => 'Analyse assessment conditions against the course activities.',
        'type' => 'write',
        'ajax' => true,
        'capabilities' => 'mod/learningmapping:manage',
    ],
    'mod_learningmapping_start_analysis' => [
        'classname' => 'mod_learningmapping\external\start_analysis',
        'description' => 'Start a background mapping analysis.',
        'type' => 'write',
        'ajax' => true,
        'capabilities' => 'mod/learningmapping:manage',
    ],
    'mod_learningmapping_poll_job' => [
        'classname' => 'mod_learningmapping\external\poll_job',
        'description' => 'Check a background mapping analysis.',
        'type' => 'read',
        'ajax' => true,
        'capabilities' => 'mod/learningmapping:manage',
    ],
    'mod_learningmapping_fetch_unit' => [
        'classname' => 'mod_learningmapping\external\fetch_unit',
        'description' => 'Look up a unit on training.gov.au.',
        'type' => 'read',
        'ajax' => true,
        'capabilities' => 'mod/learningmapping:manage',
    ],
    'mod_learningmapping_clean_paste' => [
        'classname' => 'mod_learningmapping\external\clean_paste',
        'description' => 'Tidy pasted unit text with AI.',
        'type' => 'write',
        'ajax' => true,
        'capabilities' => 'mod/learningmapping:manage',
    ],
    'mod_learningmapping_scan_course' => [
        'classname' => 'mod_learningmapping\external\scan_course',
        'description' => 'Describe the course activities for mapping.',
        'type' => 'read',
        'ajax' => true,
        'capabilities' => 'mod/learningmapping:manage',
    ],
    'mod_learningmapping_save_mapping' => [
        'classname' => 'mod_learningmapping\external\save_mapping',
        'description' => 'Save the mapping table.',
        'type' => 'write',
        'ajax' => true,
        'capabilities' => 'mod/learningmapping:manage',
    ],
];
