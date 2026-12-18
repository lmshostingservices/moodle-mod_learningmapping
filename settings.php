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
 * AI Mapping - Admin settings
 *
 * Note: Site ID and API Key are managed via LMS Labs Central Config (local_aiconfig).
 * These fallback settings are only used if Central Config is not installed.
 *
 * @package    mod_learningmapping
 * @copyright  2025 Essay Grader AI
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $centralconfigurl = new moodle_url('/admin/settings.php', ['section' => 'local_aiconfig']);
    $centralconfiginstalled = file_exists($CFG->dirroot . '/local/aiconfig/version.php');

    if ($centralconfiginstalled) {
        $settings->add(new admin_setting_heading(
            'mod_learningmapping/centralconfig_notice',
            '',
            html_writer::div(
                get_string('centralconfiginstalled', 'learningmapping', $centralconfigurl->out()),
                'alert alert-success'
            )
        ));
    } else {
        $settings->add(new admin_setting_heading(
            'mod_learningmapping/centralconfig_notice',
            '',
            html_writer::div(get_string('centralconfigrecommended', 'learningmapping'), 'alert alert-warning')
        ));
    }

    $settings->add(new admin_setting_heading(
        'mod_learningmapping/aiheading',
        get_string('aisettings', 'learningmapping'),
        get_string('aisettingsdesc', 'learningmapping')
    ));

    $settings->add(new admin_setting_configtext(
        'mod_learningmapping/siteid',
        get_string('siteid', 'learningmapping'),
        get_string('siteiddesc', 'learningmapping') .
            ($centralconfiginstalled ? ' ' . get_string('fallbacknote', 'learningmapping') : ''),
        ''
    ));

    $settings->add(new admin_setting_configpasswordunmask(
        'mod_learningmapping/apikey',
        get_string('apikey', 'learningmapping'),
        get_string('apikeydesc', 'learningmapping') .
            ($centralconfiginstalled ? ' ' . get_string('fallbacknote', 'learningmapping') : ''),
        ''
    ));

    $settings->add(new admin_setting_heading(
        'mod_learningmapping/creditinfo',
        get_string('creditinfo', 'learningmapping'),
        html_writer::div(get_string('creditinfodesc', 'learningmapping'), 'alert alert-info')
    ));
}
