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
$string['centralconfiginstalled'] = '<strong>LMS Labs Central Config is installed.</strong> The Site ID and API key are managed there. <a href="{$a}">Open Central Config</a>';
$string['centralconfigrecommended'] = '<strong>Recommended: install LMS Labs Central Config</strong> to set the Site ID and API key once for all LMS Labs plugins. <a href="https://lms-labs.com/docs/ai-central-config" target="_blank">How Central Config works</a>';
$string['contentdescriptor'] = 'Content descriptor';
$string['course'] = 'Course';
$string['courselearningoutcome'] = 'Course learning outcome';
$string['creditinfo'] = 'Credit Information';
$string['creditinfodesc'] = 'Each AI Analyse uses 100 LMS Labs credits from the site\'s LMS Labs account. Looking up a unit on training.gov.au uses none. With Bring your own AI on in Central Config, the analysis runs on the site\'s own AI and uses no credits. Teachers see the cost and the balance, and confirm, before any credits are used. The AI only fills empty cells; existing entries are kept.';
$string['creditpoints'] = 'Credit points';
$string['customlevellabel'] = 'Custom level {$a} name';
$string['customlevelvalue'] = 'Custom level {$a} value';
$string['error_apihttp'] = 'The LMS Labs service returned an error (HTTP {$a}).';
$string['error_credits'] = 'The credit balance could not be read (HTTP {$a}).';
$string['error_invalidpayload'] = 'The request could not be read.';
$string['error_jobstatus'] = 'The analysis status could not be read.';
$string['error_notconfigured'] = 'AI Mapping is not set up: the LMS Labs Site ID or API key is missing. Set them in Site administration > Plugins > LMS Labs Central Config.';
$string['error_notext'] = 'No text was given.';
$string['error_nounitcode'] = 'No unit code was given.';
$string['error_startjob'] = 'The analysis could not be started.';
$string['error_tgavetonly'] = 'The training.gov.au lookup is only available for VET mapping.';
$string['error_unknownapi'] = 'The LMS Labs service returned an unknown error.';
$string['fallbacknote'] = '(Used only when Central Config has no value.)';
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
$string['js_accessdenied'] = 'Access denied. You may need to log in again.';
$string['js_acdone'] = 'Assessment conditions analysed. Review them and save.';
$string['js_acfailed'] = 'The AI analysis of the assessment conditions failed.';
$string['js_activitiesfound'] = '{$a} course activities found';
$string['js_addrowsoutcomes'] = 'Add rows first: paste your curriculum outcomes or add rows by hand.';
$string['js_addrowsvet'] = 'Add rows first: paste the training.gov.au unit details or add rows by hand.';
$string['js_aidone'] = 'AI analysis complete: mappings applied';
$string['js_aidonecovered'] = 'AI analysis complete: {$a} fully covered';
$string['js_aifailed'] = 'The AI analysis failed.';
$string['js_analyse'] = 'Analyse';
$string['js_badcredentials'] = 'The LMS Labs Site ID or API key is not valid. Check the plugin settings.';
$string['js_columnadded'] = 'Column "{$a}" added';
$string['js_columnsadded'] = 'Columns added: {$a}';
$string['js_columnsremoved'] = 'Columns removed: {$a}';
$string['js_columnsrenamed'] = 'Column titles updated: {$a}';
$string['js_confirmcredits'] = 'AI Analyse uses 100 LMS Labs credits.

The site\'s balance: {$a} credits';
$string['js_confirmnobalance'] = 'AI Analyse uses 100 LMS Labs credits.

The balance could not be checked ({$a}).

Proceed anyway?';
$string['js_confirmownai'] = 'AI Analyse will run on your own AI. No LMS Labs credits are used.

Only empty cells will be filled. Existing entries are kept.';
$string['js_creditsafter'] = 'After the analysis: {$a} credits';
$string['js_creditsshort'] = 'Not enough credits. The site has {$a} credits and AI Analyse needs 100.';
$string['js_csvexported'] = 'CSV exported';
$string['js_elementsread'] = '{$a} elements read';
$string['js_enterunitcode'] = 'Enter a unit code first, such as BSBTEC201.';
$string['js_fetched'] = 'Fetched {$a->code}: {$a->elements} elements, {$a->pcs} PCs, {$a->ke} KE, {$a->pe} PE, {$a->fs} FS';
$string['js_fetchedac'] = '{$a} AC';
$string['js_fetchfailed'] = 'The unit could not be fetched from training.gov.au.';
$string['js_invalidresponse'] = 'The server sent a reply that could not be read.';
$string['js_lastcolumn'] = 'The last column cannot be removed.';
$string['js_networkerror'] = 'Network error. Check your connection.';
$string['js_noelements'] = 'No elements could be read. Check the format.';
$string['js_nooutcomes'] = 'No curriculum outcomes were found. Put one outcome on each line.';
$string['js_notenoughcredits'] = 'There are not enough LMS Labs credits for the AI analysis.';
$string['js_onlyempty'] = 'Only empty cells will be filled. Existing entries are kept.';
$string['js_outcomerows'] = '{$a} outcome rows created';
$string['js_pasteoutcomesfirst'] = 'Paste the curriculum outcomes first.';
$string['js_pasteunitfirst'] = 'Paste the training.gov.au unit details first.';
$string['js_proceed'] = 'Proceed';
$string['js_remove'] = 'Remove';
$string['js_removecolumn'] = 'Remove column';
$string['js_removecolumnconfirm'] = 'Remove column "{$a}" and all its data?';
$string['js_removerow'] = 'Remove row';
$string['js_removerowconfirm'] = 'Remove this row and all its sub-rows?';
$string['js_replace'] = 'Replace';
$string['js_replacefetched'] = 'This will replace all existing rows with the fetched data.';
$string['js_replaceoutcomes'] = 'This will replace all existing rows with the pasted curriculum outcomes.';
$string['js_replaceparsed'] = 'This will replace all existing rows with the newly read details.';
$string['js_replacerows'] = 'Replace existing rows?';
$string['js_requestfailed'] = 'The request failed.';
$string['js_runanalysis'] = 'Run AI analysis';
$string['js_saved'] = 'Mapping saved';
$string['js_savefailed'] = 'Save failed: {$a}';
$string['js_scanfailed'] = 'The course activities could not be scanned.';
$string['js_scanfailedai'] = 'The course scan failed, so the AI analysis cannot run.';
$string['js_scannodata'] = 'The course scan returned no activities.';
$string['js_unknownerror'] = 'unknown error';
$string['learningarea'] = 'Learning area';
$string['learningmapping:addinstance'] = 'Add an AI Mapping';
$string['learningmapping:manage'] = 'Manage AI Mapping';
$string['learningmapping:view'] = 'View AI Mapping';
$string['learningoutcome'] = 'Learning outcome';
$string['level'] = 'Level';
$string['loadingeditor'] = 'Loading AI Mapping...';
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
