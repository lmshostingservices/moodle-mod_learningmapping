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
$string['js_acanalysetitle'] = 'AI analyses scanned activities and fills the How Addressed and Evidence columns ({$a})';
$string['js_acbadgemet'] = '{$a} Met';
$string['js_acbadgenotmet'] = '{$a} Not Met';
$string['js_acbadgepartial'] = '{$a} Partial';
$string['js_acbadgepending'] = '{$a} Pending';
$string['js_accessdenied'] = 'Access denied. You may need to log in again.';
$string['js_acchecklist'] = 'Assessment Conditions - Compliance Checklist';
$string['js_accondition'] = 'Assessment Condition';
$string['js_acdone'] = 'Assessment conditions analysed. Review them and save.';
$string['js_acevidence'] = 'Evidence / Resources';
$string['js_acfailed'] = 'The AI analysis of the assessment conditions failed.';
$string['js_achowaddressed'] = 'How Addressed';
$string['js_acmet'] = 'Met';
$string['js_acnotassessed'] = 'Not Yet Assessed';
$string['js_acnotmet'] = 'Not Met';
$string['js_acpartial'] = 'Partially Met';
$string['js_acstatus'] = 'Compliance Status';
$string['js_acsubtitle'] = 'System-level compliance requirements that apply to the overall assessment design. These are not mapped to individual activities.';
$string['js_activitiesfound'] = '{$a} course activities found';
$string['js_activitiesheading'] = 'Course Activities Found ({$a})';
$string['js_addcolumn'] = 'Add column';
$string['js_addcondition'] = 'Add Condition';
$string['js_addelementrow'] = 'Add Element Row';
$string['js_addrow'] = 'Add Row';
$string['js_addrowsoutcomes'] = 'Add rows first: paste your curriculum outcomes or add rows by hand.';
$string['js_addrowsvet'] = 'Add rows first: paste the training.gov.au unit details or add rows by hand.';
$string['js_aianalyse'] = 'AI Analyse';
$string['js_aidone'] = 'AI analysis complete: mappings applied';
$string['js_aidonecovered'] = 'AI analysis complete: {$a} fully covered';
$string['js_aifailed'] = 'The AI analysis failed.';
$string['js_ainomappings'] = 'The AI analysis returned no mappings.';
$string['js_airesults'] = 'AI Analysis Results';
$string['js_analyse'] = 'Analyse';
$string['js_analysing'] = 'Analysing...';
$string['js_badcredentials'] = 'The LMS Labs Site ID or API key is not valid. Check the plugin settings.';
$string['js_cancel'] = 'Cancel';
$string['js_cbnote'] = 'This mapping was built by AI Course Builder from the curriculum outcomes and the course activities. You can edit any cell, then save.';
$string['js_checkingcredits'] = 'Checking credits...';
$string['js_colelementsvet'] = 'Elements & Performance Criteria';
$string['js_coloutcomes'] = 'Learning outcomes';
$string['js_columnadded'] = 'Column "{$a}" added';
$string['js_columnsadded'] = 'Columns added: {$a}';
$string['js_columnsremoved'] = 'Columns removed: {$a}';
$string['js_columnsrenamed'] = 'Column titles updated: {$a}';
$string['js_columntitle'] = 'Column title';
$string['js_columntitleexample'] = 'e.g. Workplace Assessment';
$string['js_confhigh'] = 'high';
$string['js_confirm'] = 'Confirm';
$string['js_confirmcredits'] = 'AI Analyse uses 100 LMS Labs credits.

The site\'s balance: {$a} credits';
$string['js_confirmnobalance'] = 'AI Analyse uses 100 LMS Labs credits.

The balance could not be checked ({$a}).

Proceed anyway?';
$string['js_confirmownai'] = 'AI Analyse will run on your own AI. No LMS Labs credits are used.

Only empty cells will be filled. Existing entries are kept.';
$string['js_conflow'] = 'low';
$string['js_confmedium'] = 'medium';
$string['js_countactivities'] = '{$a} activities';
$string['js_countchapters'] = '{$a} chapters';
$string['js_countpages'] = '{$a} pages';
$string['js_countquestions'] = '{$a} questions';
$string['js_counttopics'] = '{$a} topics';
$string['js_credits'] = '{$a} credits';
$string['js_creditsafter'] = 'After the analysis: {$a} credits';
$string['js_creditsremaining'] = 'Remaining: {$a}';
$string['js_creditsshort'] = 'Not enough credits. The site has {$a} credits and AI Analyse needs 100.';
$string['js_creditsused'] = 'Credits used: {$a}';
$string['js_csvexported'] = 'CSV exported';
$string['js_deselectall'] = 'Deselect All';
$string['js_elementsread'] = '{$a} elements read';
$string['js_elementtitle'] = 'Element {$a->number}: {$a->title}';
$string['js_enterunitcode'] = 'Enter a unit code first, such as BSBTEC201.';
$string['js_fetched'] = 'Fetched {$a->code}: {$a->elements} elements, {$a->pcs} PCs, {$a->ke} KE, {$a->pe} PE, {$a->fs} FS';
$string['js_fetchedac'] = '{$a} AC';
$string['js_fetchfailed'] = 'The unit could not be fetched from training.gov.au.';
$string['js_fetching'] = 'Fetching...';
$string['js_fetchtga'] = 'Fetch from TGA';
$string['js_foundationskills'] = 'Foundation Skills';
$string['js_fullycovered'] = 'Fully Covered';
$string['js_gaps'] = 'Identified Gaps';
$string['js_generated'] = 'Generated {$a}';
$string['js_group'] = 'Group';
$string['js_groupassessment'] = 'Assessment';
$string['js_groupcustom'] = 'Custom';
$string['js_grouplearning'] = 'Learning';
$string['js_groupother'] = 'Other';
$string['js_groupunit'] = 'Curriculum outcomes';
$string['js_groupunitvet'] = 'Unit of Competency';
$string['js_includeinai'] = 'Include in AI Analyse';
$string['js_insertrow'] = 'Insert row below';
$string['js_invalidresponse'] = 'The server sent a reply that could not be read.';
$string['js_knowledgeevidence'] = 'Knowledge Evidence';
$string['js_lastcolumn'] = 'The last column cannot be removed.';
$string['js_mod_aiactivities'] = 'Learning Activities';
$string['js_mod_aiknowledgecheck'] = 'Knowledge Check';
$string['js_mod_assign'] = 'Assignment';
$string['js_mod_book'] = 'Book';
$string['js_mod_contentcreator'] = 'Content Creator';
$string['js_mod_essaymaker'] = 'AI Quiz';
$string['js_mod_forum'] = 'Forum';
$string['js_mod_glossary'] = 'Glossary';
$string['js_mod_lesson'] = 'Lesson';
$string['js_mod_lti'] = 'External Tool';
$string['js_mod_practicalassessment'] = 'Practical Assessment';
$string['js_mod_quiz'] = 'Quiz';
$string['js_mod_resource'] = 'Resource';
$string['js_mod_wiki'] = 'Wiki';
$string['js_mod_workshop'] = 'Workshop';
$string['js_networkerror'] = 'Network error. Check your connection.';
$string['js_newcolumn'] = 'New Column';
$string['js_newelement'] = 'New Element';
$string['js_newrow'] = 'New Row';
$string['js_noac'] = 'No assessment conditions loaded.';
$string['js_noachint'] = 'Fetch or paste TGA unit data above to fill them in, or add conditions manually.';
$string['js_noactivities'] = 'No compatible activities found in this course.';
$string['js_noelements'] = 'No elements could be read. Check the format.';
$string['js_nooutcomes'] = 'No curriculum outcomes were found. Put one outcome on each line.';
$string['js_norows'] = 'No mapping rows yet';
$string['js_norowshint'] = 'Paste your curriculum outcomes above or add rows manually';
$string['js_norowshintvet'] = 'Paste TGA unit data above or add rows manually';
$string['js_notcovered'] = 'Not Covered';
$string['js_notenoughcredits'] = 'There are not enough LMS Labs credits for the AI analysis.';
$string['js_notes'] = 'Notes';
$string['js_onlyempty'] = 'Only empty cells will be filled. Existing entries are kept.';
$string['js_outcomerows'] = '{$a} outcome rows created';
$string['js_ownai'] = 'Your own AI';
$string['js_parsebuild'] = 'Build Outcome Rows';
$string['js_parsebuildvet'] = 'Parse & Build Rows';
$string['js_partiallycovered'] = 'Partially Covered';
$string['js_pastemanual'] = 'Paste outcomes or requirements';
$string['js_pastemanualvet'] = 'Or paste text manually';
$string['js_pasteoutcomesfirst'] = 'Paste the curriculum outcomes first.';
$string['js_pasteplaceholder'] = 'Paste one outcome or curriculum requirement per line...';
$string['js_pasteplaceholdervet'] = 'Paste TGA unit elements, performance criteria, foundation skills, KE, PE here...';
$string['js_pasteunitfirst'] = 'Paste the training.gov.au unit details first.';
$string['js_performanceevidence'] = 'Performance Evidence';
$string['js_proceed'] = 'Proceed';
$string['js_rebuild'] = 'Rebuild the mapping';
$string['js_recommendations'] = 'Recommendations';
$string['js_remove'] = 'Remove';
$string['js_removecolumn'] = 'Remove column';
$string['js_removecolumnconfirm'] = 'Remove column "{$a}" and all its data?';
$string['js_removecondition'] = 'Remove condition';
$string['js_removerow'] = 'Remove row';
$string['js_removerowconfirm'] = 'Remove this row and all its sub-rows?';
$string['js_replace'] = 'Replace';
$string['js_replacefetched'] = 'This will replace all existing rows with the fetched data.';
$string['js_replaceoutcomes'] = 'This will replace all existing rows with the pasted curriculum outcomes.';
$string['js_replaceparsed'] = 'This will replace all existing rows with the newly read details.';
$string['js_replacerows'] = 'Replace existing rows?';
$string['js_requestfailed'] = 'The request failed.';
$string['js_runanalysis'] = 'Run AI analysis';
$string['js_runsownai'] = 'runs on your own AI';
$string['js_saved'] = 'Mapping saved';
$string['js_savedbutton'] = 'Saved';
$string['js_savefailed'] = 'Save failed: {$a}';
$string['js_savemapping'] = 'Save Mapping';
$string['js_saving'] = 'Saving...';
$string['js_scancourse'] = 'Scan Course';
$string['js_scanfailed'] = 'The course activities could not be scanned.';
$string['js_scanfailedai'] = 'The course scan failed, so the AI analysis cannot run.';
$string['js_scanning'] = 'Scanning...';
$string['js_scannodata'] = 'The course scan returned no activities.';
$string['js_section'] = 'Section: {$a}';
$string['js_selectall'] = 'Select All';
$string['js_shaderow'] = 'Shade as heading row';
$string['js_statacmet'] = 'AC Met';
$string['js_statactivitycols'] = 'Activity columns';
$string['js_statcellsfilled'] = 'Cells Filled';
$string['js_statcolumns'] = 'Columns';
$string['js_statelements'] = 'Elements';
$string['js_statoutcomes'] = 'Outcomes';
$string['js_statoutcomesmapped'] = 'Outcomes mapped';
$string['js_statpcs'] = 'Performance Criteria';
$string['js_status'] = 'Status';
$string['js_step1'] = 'Add curriculum outcomes';
$string['js_step1desc'] = 'Paste curriculum outcomes or requirements, one per line.';
$string['js_step1descvet'] = 'Fetch directly from training.gov.au by unit code, or paste raw text.';
$string['js_step1vet'] = 'Add TGA Unit Data';
$string['js_step2'] = 'Parse & Build Table';
$string['js_step2desc'] = 'Create one outcome row for each non-empty line of pasted curriculum text.';
$string['js_step2descvet'] = 'Parse the TGA text into elements, performance criteria, KE, PE and foundation skills rows.';
$string['js_step3'] = 'Scan Course Activities';
$string['js_step3desc'] = 'Scan this Moodle course to find all activities, quizzes, assignments, and AI plugin content.';
$string['js_step4desc'] = 'AI maps scanned activities to your outcome rows. Only empty cells are filled; existing entries are kept.';
$string['js_step4descvet'] = 'AI maps scanned activities to your TGA rows. Only empty cells are filled; existing entries are kept.';
$string['js_step5'] = 'Review & Save';
$string['js_step5desc'] = 'Review the mapping table, make edits, then save. Export as CSV or PDF at any time.';
$string['js_totalrows'] = 'Total Rows';
$string['js_unitcodeexample'] = 'e.g. BSBTEC201';
$string['js_unknownerror'] = 'unknown error';
$string['js_unlimited'] = 'Unlimited';
$string['js_unshaderow'] = 'Remove heading shade';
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
