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

$string['achievementstandard'] = 'Achievement standard';
$string['aisettings'] = 'AI Analysis Settings';
$string['aisettingsdesc'] = 'Configure the connection to lms-labs.com for AI-powered mapping analysis. If Central Config is installed, these settings are used as fallbacks.';
$string['apikey'] = 'API Key';
$string['apikeydesc'] = 'Your lms-labs.com API Key. Found in your account dashboard.';
$string['byok_failed'] = 'Your AI provider could not run the analysis: {$a}';
$string['byok_notavailable'] = 'Bring your own AI is on, but this site\'s AI is not ready. Check Site administration > Plugins > LMS Labs Central Config > Bring your own AI.';
$string['contentdescriptor'] = 'Content descriptor';
$string['course'] = 'Course';
$string['courselearningoutcome'] = 'Course learning outcome';
$string['creditinfo'] = 'Credit Information';
$string['creditpoints'] = 'Credit points';
$string['customlevellabel'] = 'Custom level {$a} name';
$string['customlevelvalue'] = 'Custom level {$a} value';
$string['framework'] = 'Curriculum framework';
$string['framework_help'] = 'Choose the source framework for the requirements being mapped. VET remains the default and retains the training.gov.au workflow.';
$string['frameworkaucurriculum'] = 'Australian Curriculum';
$string['frameworkcustom'] = 'Custom';
$string['frameworksgmoe'] = 'Singapore MOE';
$string['frameworkuniversity'] = 'University';
$string['frameworkvet'] = 'VET';
$string['frameworkworkplace'] = 'Workplace';
$string['graduateattributes'] = 'Graduate attributes';
$string['invalidmappingdata'] = 'The mapping data is incomplete or invalid.';
$string['learningarea'] = 'Learning area';
$string['learningmapping:addinstance'] = 'Add an AI Mapping';
$string['learningmapping:manage'] = 'Manage AI Mapping';
$string['learningmapping:view'] = 'View AI Mapping';
$string['learningoutcome'] = 'Learning outcome';
$string['level'] = 'Level';
$string['modulename'] = 'AI Mapping';
$string['modulename_help'] = 'The AI Mapping activity creates an interactive mapping table linking training package elements and performance criteria to course learning content and assessments. Supports TGA paste import, course activity scanning, custom rows and columns, CSV and PDF export.';
$string['modulenameplural'] = 'AI Mappings';
$string['name'] = 'Mapping name';
$string['pluginadministration'] = 'AI Mapping administration';
$string['pluginname'] = 'AI Mapping';
$string['policyreference'] = 'Policy reference';
$string['privacy:metadata'] = 'The AI Mapping plugin stores mapping configuration data only.';
$string['privacy:metadata:byok_aiprovider'] = 'When Bring your own AI is on, mapping rows, activity titles, questions and pasted unit text are sent to the AI provider this site has chosen, to suggest the mapping.';
$string['privacy:metadata:byok_aiprovider:content'] = 'The mapping rows, course activity details and pasted unit text.';
$string['privacy:metadata:learningmapping:course'] = 'The course ID.';
$string['privacy:metadata:learningmapping:mappingdata'] = 'The mapping table data stored as JSON.';
$string['privacy:metadata:learningmapping:name'] = 'The mapping name.';
$string['privacy:metadata:lmslabs'] = 'When a teacher fetches a unit or runs AI Analyse, unit and course details are sent to the LMS Labs service (lms-labs.com) to build and suggest the mapping. No learner data is sent.';
$string['privacy:metadata:lmslabs:content'] = 'The unit code or pasted unit text, the mapping rows, and course activity titles, questions and task text.';
$string['program'] = 'Program';
$string['requirement'] = 'Requirement';
$string['role'] = 'Role';
$string['siteid'] = 'Site ID';
$string['siteiddesc'] = 'Your lms-labs.com Site ID. Found in your account dashboard.';
$string['strand'] = 'Strand';
$string['substrand'] = 'Sub-strand';
$string['syllabus'] = 'Syllabus';
$string['syllabuscode'] = 'Syllabus code';
$string['theme'] = 'Theme';
$string['unitcode'] = 'Unit code';
$string['unitcode_help'] = 'Enter the training.gov.au unit code (e.g. BSBCRT511). This will be used to fetch unit details for the mapping table.';
$string['yearlevel'] = 'Year level';
