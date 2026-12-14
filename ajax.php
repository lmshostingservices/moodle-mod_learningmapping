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

define('AJAX_SCRIPT', true);
require_once(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/mod/learningmapping/lib.php');

header('Content-Type: application/json; charset=utf-8');

try {
    $action    = required_param('action', PARAM_ALPHANUMEXT);
    $mappingid = required_param('mappingid', PARAM_INT);
    // phpcs:ignore moodle.Commenting.InlineComment.NotCapital,moodle.Commenting.InlineComment.InvalidEndChar
    $sesskey   = required_param('sesskey', PARAM_RAW); // pipeline-ignore: PARAM_RAW — opaque key, checked by confirm_sesskey()

    if (!confirm_sesskey($sesskey)) {
        http_response_code(403);
        echo json_encode(['error' => 'Invalid session key']);
        die();
    }

    $mapping = $DB->get_record('learningmapping', ['id' => $mappingid], '*', MUST_EXIST);
    $course  = $DB->get_record('course', ['id' => $mapping->course], '*', MUST_EXIST);
    $cm      = get_coursemodule_from_instance('learningmapping', $mapping->id, $course->id, false, MUST_EXIST);

    require_login($course, false, $cm);
    $context = context_module::instance($cm->id);
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
    die();
}

$aiconfiglib = $CFG->dirroot . '/local/aiconfig/lib.php';
if (file_exists($aiconfiglib)) {
    require_once($aiconfiglib);
}

$siteid = '';
$apikey = '';
if (function_exists('local_aiconfig_get_siteid')) {
    $siteid = trim(local_aiconfig_get_siteid() ?? '');
}
if (function_exists('local_aiconfig_get_apikey')) {
    $apikey = trim(local_aiconfig_get_apikey() ?? '');
}
if (empty($siteid)) {
    $siteid = trim(get_config('mod_learningmapping', 'siteid') ?? '');
}
if (empty($apikey)) {
    $apikey = trim(get_config('mod_learningmapping', 'apikey') ?? '');
}

$apibase = 'https://lms-labs.com';

// Bring your own AI: when this site's licence routes text to its own AI, analysis runs here instead of on LMS Labs.
$byok = \mod_learningmapping\local\byok::enabled();

/**
 * Tell Client Portal (when installed) what LMS Labs charged for a call, so the site owner can bill the client.
 *
 * @param context|null $context
 * @param mixed $reply decoded reply
 * @param string $description
 * @param string $ref job id, so a polled job is counted once
 * @return void
 */
function learningmapping_report_usage($context, $reply, $description, $ref = '') {
    global $USER;
    if (is_array($reply) && !empty($reply['byok'])) {
        return;
    }
    if (method_exists('\\local_clientportal\\api', 'record_lmslabs_call')) {
        $contextid = $context ? (int)$context->id : (int)context_system::instance()->id;
        \local_clientportal\api::record_lmslabs_call(
            (int)$USER->id,
            $contextid,
            'mod_learningmapping',
            $reply,
            0,
            $description,
            (string)$ref
        );
    }
}

switch ($action) {
    case 'getcredits':
        require_capability('mod/learningmapping:manage', $context);
        if ($byok) {
            echo json_encode(['ok' => true, 'byok' => true, 'credits' => -1]);
            break;
        }
        if (strlen($siteid) === 0 || strlen($apikey) === 0) {
            echo json_encode([
                'ok' => false,
                'error' => 'Plugin not configured: Missing Site ID or API Key. ' .
                    'Go to Site admin > Plugins > LMS Labs Central Config.',
            ]);
            break;
        }
        // The Site ID and API key go in request headers, not the address, so they are not
        // written to web server or proxy logs.
        $curl = new curl();
        $curl->setopt(['CURLOPT_TIMEOUT' => 15]);
        $curl->setHeader(['X-Site-Id: ' . $siteid, 'X-API-Key: ' . $apikey, 'Accept: application/json']);
        $response = $curl->get($apibase . '/api/credits');
        $httpcode = $curl->get_info()['http_code'] ?? 0;
        if ($httpcode >= 200 && $httpcode < 300) {
            $result = json_decode($response, true);
            if (isset($result['credits'])) {
                echo json_encode(['ok' => true, 'credits' => $result['credits']]);
            } else if (isset($result['creditsRaw'])) {
                echo json_encode(['ok' => true, 'credits' => $result['creditsRaw']]);
            } else if (isset($result['balance'])) {
                echo json_encode(['ok' => true, 'credits' => $result['balance']]);
            } else {
                echo json_encode(['ok' => true, 'credits' => $result['creditsRemaining'] ?? 0]);
            }
        } else {
            echo json_encode(['ok' => false, 'error' => 'Failed to fetch credits (HTTP ' . $httpcode . ')']);
        }
        break;

    case 'analyzemapping':
        require_capability('mod/learningmapping:manage', $context);
        if (!$byok && (strlen($siteid) === 0 || strlen($apikey) === 0)) {
            echo json_encode(['ok' => false, 'error' => 'Plugin not configured: Missing Site ID or API Key.']);
            break;
        }
        $rawdata = file_get_contents('php://input');
        $payload = json_decode($rawdata, true);
        if (!$payload) {
            echo json_encode(['ok' => false, 'error' => 'Invalid request payload']);
            break;
        }
        $payload['siteId'] = $siteid;
        $payload['apiKey'] = $apikey;
        $payload['framework'] = $mapping->framework ?? 'vet';
        $payload['frameworkdata'] = !empty($mapping->frameworkdata) ? (json_decode($mapping->frameworkdata, true) ?: []) : [];

        \core\session\manager::write_close();

        $url = $apibase . '/api/generate-learningmapping';
        $local = \mod_learningmapping\local\byok::handle($url, $payload);
        if ($local !== null) {
            echo json_encode($local);
            break;
        }
        $curl = new curl();
        $curl->setopt([
            'CURLOPT_TIMEOUT' => 150,
            'CURLOPT_HTTPHEADER' => ['Content-Type: application/json'],
        ]);
        $response = $curl->post($url, json_encode($payload));
        $httpcode = $curl->get_info()['http_code'] ?? 0;
        if ($httpcode >= 200 && $httpcode < 300) {
            $result = json_decode($response, true);
            learningmapping_report_usage($context, $result, 'Mapping analysis');
            if ($result && isset($result['ok']) && $result['ok']) {
                echo json_encode($result);
            } else {
                echo json_encode(['ok' => false, 'error' => $result['error'] ?? 'Unknown API error']);
            }
        } else {
            $errresult = json_decode($response, true);
            $errmsg = $errresult['error'] ?? ('API error: HTTP ' . $httpcode);
            echo json_encode(['ok' => false, 'error' => $errmsg]);
        }
        break;

    // Analyse Assessment Conditions against scanned course activities.
    case 'analyseac':
        require_capability('mod/learningmapping:manage', $context);
        if (!$byok && (strlen($siteid) === 0 || strlen($apikey) === 0)) {
            echo json_encode(['ok' => false, 'error' => 'Plugin not configured: Missing Site ID or API Key.']);
            break;
        }
        $rawdata = file_get_contents('php://input');
        $payload = json_decode($rawdata, true);
        if (!$payload) {
            echo json_encode(['ok' => false, 'error' => 'Invalid request payload']);
            break;
        }
        $payload['siteId'] = $siteid;
        $payload['apiKey'] = $apikey;

        \core\session\manager::write_close();

        $url = $apibase . '/api/analyse-assessment-conditions';
        $local = \mod_learningmapping\local\byok::handle($url, $payload);
        if ($local !== null) {
            echo json_encode($local);
            break;
        }
        $curl = new curl();
        $curl->setopt([
            'CURLOPT_TIMEOUT' => 90,
            'CURLOPT_HTTPHEADER' => ['Content-Type: application/json'],
        ]);
        $response = $curl->post($url, json_encode($payload));
        $httpcode = $curl->get_info()['http_code'] ?? 0;
        if ($httpcode >= 200 && $httpcode < 300) {
            $result = json_decode($response, true);
            learningmapping_report_usage($context, $result, 'Mapping analysis');
            if ($result && isset($result['ok']) && $result['ok']) {
                echo json_encode($result);
            } else {
                echo json_encode(['ok' => false, 'error' => $result['error'] ?? 'Unknown API error']);
            }
        } else {
            $errresult = json_decode($response, true);
            $errmsg = $errresult['error'] ?? ('API error: HTTP ' . $httpcode);
            echo json_encode(['ok' => false, 'error' => $errmsg]);
        }
        break;

    // ASYNC: Start mapping analysis job — returns jobId immediately.
    // JS polls case 'poll_job' every 3-4s until status=done.
    case 'analyzemapping_async':
        require_capability('mod/learningmapping:manage', $context);
        if (!$byok && (strlen($siteid) === 0 || strlen($apikey) === 0)) {
            echo json_encode(['ok' => false, 'error' => 'Plugin not configured: Missing Site ID or API Key.']);
            break;
        }
        $rawdata = file_get_contents('php://input');
        $payload = json_decode($rawdata, true);
        if (!$payload) {
            echo json_encode(['ok' => false, 'error' => 'Invalid request payload']);
            break;
        }
        $payload['siteId'] = $siteid;
        $payload['apiKey'] = $apikey;

        \core\session\manager::write_close();

        $starturl = $apibase . '/api/generate-learningmapping/start';
        $local = \mod_learningmapping\local\byok::handle($starturl, $payload);
        if ($local !== null) {
            echo json_encode($local);
            break;
        }
        $curl = new curl();
        $curl->setopt(['CURLOPT_TIMEOUT' => 15, 'CURLOPT_HTTPHEADER' => ['Content-Type: application/json']]);
        $resp = json_decode($curl->post($starturl, json_encode($payload)), true);

        if (empty($resp['ok']) || empty($resp['jobId'])) {
            echo json_encode(['ok' => false, 'error' => $resp['error'] ?? 'Failed to start mapping analysis']);
            break;
        }
        echo json_encode(['ok' => true, 'jobId' => $resp['jobId'], 'async' => true]);
        break;

    // ASYNC POLL: Check background job status.
    case 'poll_job':
        // Only people who may run the analysis may read its result.
        require_capability('mod/learningmapping:manage', $context);
        $jobid = required_param('jobId', PARAM_ALPHANUMEXT);
        \core\session\manager::write_close();
        $local = \mod_learningmapping\local\byok::poll($jobid);
        if ($local !== null) {
            echo json_encode($local);
            break;
        }
        $curl = new curl();
        $curl->setopt(['CURLOPT_TIMEOUT' => 10]);
        $resp = json_decode($curl->get($apibase . '/api/jobs/' . urlencode($jobid)), true);
        if (is_array($resp) && in_array($resp['status'] ?? '', ['done', 'complete', 'completed'], true)) {
            learningmapping_report_usage($context, $resp, 'Mapping analysis', $jobid);
        }
        echo json_encode($resp ?: ['ok' => false, 'status' => 'error', 'error' => 'Could not reach job status endpoint']);
        break;

    case 'fetchtga':
        if (($mapping->framework ?? 'vet') !== 'vet') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'training.gov.au lookup is only available for VET mapping']);
            break;
        }
        require_capability('mod/learningmapping:manage', $context);
        if (strlen($siteid) === 0 || strlen($apikey) === 0) {
            echo json_encode(['ok' => false, 'error' => 'Plugin not configured: Missing Site ID or API Key.']);
            break;
        }
        $rawdata = file_get_contents('php://input');
        $payload = json_decode($rawdata, true);
        if (!$payload || empty($payload['unitCode'])) {
            echo json_encode(['ok' => false, 'error' => 'No unit code provided']);
            break;
        }
        $fetchpayload = [
            'siteId' => $siteid,
            'apiKey' => $apikey,
            'unitCode' => $payload['unitCode'],
        ];

        \core\session\manager::write_close();

        $url = $apibase . '/api/tga/unit-for-mapping';
        $curl = new curl();
        $curl->setopt([
            'CURLOPT_TIMEOUT' => 30,
            'CURLOPT_HTTPHEADER' => ['Content-Type: application/json'],
        ]);
        $response = $curl->post($url, json_encode($fetchpayload));
        $httpcode = $curl->get_info()['http_code'] ?? 0;
        if ($httpcode >= 200 && $httpcode < 300) {
            $result = json_decode($response, true);
            learningmapping_report_usage($context, $result, 'Unit lookup');
            if ($result && isset($result['ok']) && $result['ok']) {
                echo json_encode($result);
            } else {
                echo json_encode(['ok' => false, 'error' => $result['error'] ?? 'Unknown API error']);
            }
        } else {
            $errresult = json_decode($response, true);
            $errmsg = $errresult['error'] ?? ('API error: HTTP ' . $httpcode);
            echo json_encode(['ok' => false, 'error' => $errmsg]);
        }
        break;

    case 'cleanpaste':
        require_capability('mod/learningmapping:manage', $context);
        if (!$byok && (strlen($siteid) === 0 || strlen($apikey) === 0)) {
            echo json_encode(['ok' => false, 'error' => 'Plugin not configured: Missing Site ID or API Key.']);
            break;
        }
        $rawdata = file_get_contents('php://input');
        $payload = json_decode($rawdata, true);
        if (!$payload || empty($payload['rawText'])) {
            echo json_encode(['ok' => false, 'error' => 'No text provided']);
            break;
        }
        $cleanpayload = [
            'siteId' => $siteid,
            'apiKey' => $apikey,
            'rawText' => $payload['rawText'],
        ];

        \core\session\manager::write_close();

        $url = $apibase . '/api/clean-tga-paste';
        $local = \mod_learningmapping\local\byok::handle($url, $cleanpayload);
        if ($local !== null) {
            echo json_encode($local);
            break;
        }
        $curl = new curl();
        $curl->setopt([
            'CURLOPT_TIMEOUT' => 60,
            'CURLOPT_HTTPHEADER' => ['Content-Type: application/json'],
        ]);
        $response = $curl->post($url, json_encode($cleanpayload));
        $httpcode = $curl->get_info()['http_code'] ?? 0;
        if ($httpcode >= 200 && $httpcode < 300) {
            $result = json_decode($response, true);
            learningmapping_report_usage($context, $result, 'Unit text clean-up');
            if ($result && isset($result['ok']) && $result['ok']) {
                echo json_encode($result);
            } else {
                echo json_encode(['ok' => false, 'error' => $result['error'] ?? 'Unknown API error']);
            }
        } else {
            $errresult = json_decode($response, true);
            $errmsg = $errresult['error'] ?? ('API error: HTTP ' . $httpcode);
            echo json_encode(['ok' => false, 'error' => $errmsg]);
        }
        break;

    case 'scancourse':
        require_capability('mod/learningmapping:manage', $context);
        $result = [];
        $modinfo = get_fast_modinfo($course);
        $cms = $modinfo->get_cms();

        $aiplugintypes = ['contentcreator', 'aiactivities', 'aiknowledgecheck', 'practicalassessment'];
        $standardtypes = ['assign', 'quiz', 'lesson', 'book', 'page', 'resource', 'url', 'forum', 'workshop', 'glossary', 'wiki',
            'h5pactivity', 'scorm', 'lti'];

        foreach ($cms as $cmod) {
            $modname = $cmod->modname;
            if ($modname === 'learningmapping') {
                continue;
            }

            $isaiplugin = in_array($modname, $aiplugintypes);
            $isstandard = in_array($modname, $standardtypes);
            if (!$isaiplugin && !$isstandard) {
                continue;
            }

            try {
                $instance = $DB->get_record($modname, ['id' => $cmod->instance]);
            } catch (Exception $e) {
                continue;
            }
            if (!$instance) {
                continue;
            }

            $entry = [
                'cmid' => $cmod->id,
                'modname' => $modname,
                'name' => format_string($cmod->name),
                'topics' => [],
            ];

            if ($modname === 'contentcreator' && !empty($instance->manifestjson)) {
                $manifest = json_decode($instance->manifestjson, true);
                if ($manifest && isset($manifest['topics'])) {
                    foreach ($manifest['topics'] as $topic) {
                        $topicentry = ['title' => $topic['title'] ?? 'Untitled'];
                        $topicentry['sections'] = [];
                        if (isset($topic['sections'])) {
                            foreach ($topic['sections'] as $sec) {
                                $topicentry['sections'][] = $sec['title'] ?? 'Untitled Section';
                            }
                        }
                        $entry['topics'][] = $topicentry;
                    }
                }
            }

            if ($modname === 'aiknowledgecheck') {
                try {
                    $questions = $DB->get_records('aiknowledgecheck_questions', ['aiknowledgecheckid' => $instance->id], 'id ASC');
                    $qs = [];
                    foreach ($questions as $q) {
                        $qs[] = [
                            'id' => $q->id,
                            'question' => $q->questiontext ?? '',
                            'topic' => $q->mappingtopic ?? '',
                            'criteria' => $q->mappingcriteria ?? '',
                        ];
                    }
                    $entry['questions'] = $qs;
                } catch (Exception $e) {
                    $entry['questions'] = [];
                }
            }

            if ($modname === 'aiactivities') {
                if (!empty($instance->activitiesjson)) {
                    $acts = json_decode($instance->activitiesjson, true);
                    if (is_array($acts)) {
                        $actlist = [];
                        foreach ($acts as $a) {
                            $actlist[] = [
                                'type' => $a['type'] ?? 'unknown',
                                'title' => $a['title'] ?? $a['topic'] ?? 'Untitled',
                            ];
                        }
                        $entry['activities'] = $actlist;
                    }
                }
            }

            if ($modname === 'assign') {
                $rawintro = $instance->intro ?? '';
                // Extended description — 2000 chars gives enough context for full assessment descriptions.
                $entry['description'] = !empty($rawintro) ? trim(strip_tags(substr($rawintro, 0, 2000))) : '';

                // Detect iframes embedded in the intro (e.g. practicalassessment or external smartphone forms).
                if (!empty($rawintro)) {
                    preg_match_all('/<iframe[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $rawintro, $iframematches);
                    if (!empty($iframematches[1])) {
                        $entry['embeddedUrls'] = array_values(array_unique($iframematches[1]));
                    }
                }

                // Submission statement (declaration students must agree to).
                if (!empty($instance->submissionstatement)) {
                    $entry['submissionInstructions'] = trim(strip_tags(substr($instance->submissionstatement, 0, 1000)));
                }

                // Read assign_plugin_config to detect submission plugin types.
                try {
                    $pluginconfigs = $DB->get_records('assign_plugin_config', ['assignment' => $instance->id]);
                    $submissionplugins = [];
                    foreach ($pluginconfigs as $cfg) {
                        if ($cfg->name === 'enabled' && $cfg->value == 1) {
                            $submissionplugins[] = $cfg->plugin;
                        }
                    }
                    if (!empty($submissionplugins)) {
                        $entry['submissionPlugins'] = $submissionplugins;
                    }
                } catch (Exception $e) {
                    // Skip if assign_plugin_config not accessible.
                    unset($e);
                }
            }

            if ($modname === 'practicalassessment') {
                // Unit identity.
                if (!empty($instance->unitcode)) {
                    $entry['unitcode'] = $instance->unitcode;
                }
                if (!empty($instance->unitname)) {
                    $entry['unitname'] = $instance->unitname;
                }
                if (!empty($instance->industry)) {
                    $entry['industry'] = $instance->industry;
                }
                if (!empty($instance->jobrole)) {
                    $entry['jobrole'] = $instance->jobrole;
                }

                // Introduction text.
                if (!empty($instance->intro)) {
                    $entry['description'] = trim(strip_tags(substr($instance->intro, 0, 800)));
                }

                // Workplace scenario (assessor-facing context for what students must do).
                if (!empty($instance->scenario_text)) {
                    $entry['scenario'] = trim(substr($instance->scenario_text, 0, 1500));
                }

                // Skills checklist — each skill is an observable practical behaviour.
                // Structure: [{id, description, criteria:[elementCode, ...]}, ...].
                if (!empty($instance->skills_json)) {
                    $skills = json_decode($instance->skills_json, true);
                    if (is_array($skills)) {
                        $skilllist = [];
                        foreach ($skills as $skill) {
                            $desc = is_string($skill) ? $skill : ($skill['description'] ?? $skill['text'] ?? '');
                            if ($desc) {
                                $skillentry = ['description' => $desc];
                                if (!empty($skill['criteria']) && is_array($skill['criteria'])) {
                                    $skillentry['criteria'] = $skill['criteria'];
                                }
                                $skilllist[] = $skillentry;
                            }
                        }
                        if (!empty($skilllist)) {
                            $entry['skills'] = $skilllist;
                        }
                    }
                }

                // Workplace forms — documentary evidence required for the assessment.
                // Structure: [{id, title, purpose, fields:[...]}, ...].
                if (!empty($instance->forms_json)) {
                    $forms = json_decode($instance->forms_json, true);
                    if (is_array($forms)) {
                        $formlist = [];
                        foreach ($forms as $form) {
                            $title = is_string($form) ? $form : ($form['title'] ?? $form['name'] ?? '');
                            if ($title) {
                                $formentry = ['title' => $title];
                                if (!empty($form['purpose'])) {
                                    $formentry['purpose'] = $form['purpose'];
                                }
                                $formlist[] = $formentry;
                            }
                        }
                        if (!empty($formlist)) {
                            $entry['workplaceForms'] = $formlist;
                        }
                    }
                }

                // Mapping matrix — pre-mapped performance criteria to evidence.
                // Structure: [{criterion, evidence, source}, ...].
                if (!empty($instance->mapping_json)) {
                    $mappings = json_decode($instance->mapping_json, true);
                    if (is_array($mappings)) {
                        $mappinghints = [];
                        foreach ($mappings as $m) {
                            if (!empty($m['criterion']) && !empty($m['evidence'])) {
                                $mappinghints[] = [
                                    'criterion' => $m['criterion'],
                                    'evidence' => $m['evidence'],
                                    'source' => $m['source'] ?? 'Observation',
                                ];
                            }
                        }
                        if (!empty($mappinghints)) {
                            $entry['mappingHints'] = $mappinghints;
                        }
                    }
                }

                // Occasions (how many times the student must demonstrate competency).
                if (!empty($instance->occasions) && $instance->occasions > 1) {
                    $entry['occasions'] = (int)$instance->occasions;
                }
            }

            if ($modname === 'quiz') {
                $entry['description'] = !empty($instance->intro) ? strip_tags(substr($instance->intro, 0, 500)) : '';
                try {
                    $quizquestions = $DB->get_records_sql(
                        "SELECT q.id, q.questiontext, q.name, q.qtype
                         FROM {quiz_slots} qs
                         JOIN {question_references} qr ON qr.component = 'mod_quiz' AND qr.questionarea = 'slot'
                                                         AND qr.itemid = qs.id
                         JOIN {question_bank_entries} qbe ON qbe.id = qr.questionbankentryid
                         JOIN {question_versions} qv ON qv.questionbankentryid = qbe.id
                         JOIN {question} q ON q.id = qv.questionid
                         WHERE qs.quizid = ?
                         ORDER BY qs.slot ASC",
                        [$instance->id]
                    );
                    if ($quizquestions) {
                        $qs = [];
                        foreach ($quizquestions as $q) {
                            $qs[] = [
                                'id' => $q->id,
                                'question' => strip_tags($q->questiontext ?? $q->name ?? ''),
                                'type' => $q->qtype ?? '',
                            ];
                        }
                        $entry['questions'] = $qs;
                    }
                } catch (Exception $e) {
                    try {
                        $quizquestions = $DB->get_records_sql(
                            "SELECT q.id, q.questiontext, q.name, q.qtype
                             FROM {quiz_slots} qs
                             JOIN {question} q ON q.id = qs.questionid
                             WHERE qs.quizid = ?
                             ORDER BY qs.slot ASC",
                            [$instance->id]
                        );
                        if ($quizquestions) {
                            $qs = [];
                            foreach ($quizquestions as $q) {
                                $qs[] = [
                                    'id' => $q->id,
                                    'question' => strip_tags($q->questiontext ?? $q->name ?? ''),
                                    'type' => $q->qtype ?? '',
                                ];
                            }
                            $entry['questions'] = $qs;
                        }
                    } catch (Exception $e2) {
                        // Skip quiz questions if query fails.
                        unset($e2);
                    }
                }
            }

            if ($modname === 'lesson') {
                $entry['description'] = !empty($instance->intro) ? strip_tags(substr($instance->intro, 0, 500)) : '';
                try {
                    $pages = $DB->get_records('lesson_pages', ['lessonid' => $instance->id], 'ordering ASC', 'id, title, qtype');
                    if ($pages) {
                        $pagelist = [];
                        foreach ($pages as $p) {
                            $pagelist[] = ['title' => $p->title ?? '', 'type' => $p->qtype ?? ''];
                        }
                        $entry['pages'] = $pagelist;
                    }
                } catch (Exception $e) {
                    // Skip if lesson_pages not available.
                    unset($e);
                }
            }

            if ($modname === 'book') {
                $entry['description'] = !empty($instance->intro) ? strip_tags(substr($instance->intro, 0, 500)) : '';
                try {
                    $chapterfields = 'id, title, subchapter';
                    $chapters = $DB->get_records('book_chapters', ['bookid' => $instance->id], 'pagenum ASC', $chapterfields);
                    if ($chapters) {
                        $chapterlist = [];
                        foreach ($chapters as $ch) {
                            $chapterlist[] = ['title' => $ch->title ?? '', 'subchapter' => !empty($ch->subchapter)];
                        }
                        $entry['chapters'] = $chapterlist;
                    }
                } catch (Exception $e) {
                    // Skip if book_chapters not available.
                    unset($e);
                }
            }

            $othertypes = ['page', 'resource', 'url', 'forum', 'workshop', 'glossary', 'wiki', 'h5pactivity', 'scorm', 'lti'];
            if (in_array($modname, $othertypes)) {
                $entry['description'] = !empty($instance->intro) ? strip_tags(substr($instance->intro, 0, 500)) : '';
            }

            $sectionnum = $cmod->sectionnum ?? null;
            if ($sectionnum !== null) {
                try {
                    $sectionwhere = ['course' => $course->id, 'section' => $sectionnum];
                    $sectionrecord = $DB->get_record('course_sections', $sectionwhere, 'name');
                    if ($sectionrecord && !empty($sectionrecord->name)) {
                        $entry['sectionName'] = format_string($sectionrecord->name);
                    }
                } catch (Exception $e) {
                    // Skip if section name unavailable.
                    unset($e);
                }
            }

            $result[] = $entry;
        }

        try {
            $dbman = $DB->get_manager();
            if ($dbman->table_exists('local_essaymaker')) {
                $essaymaker = $DB->get_records('local_essaymaker', ['course' => $course->id]);
                foreach ($essaymaker as $em) {
                    $entry = [
                        'cmid' => 0,
                        'modname' => 'essaymaker',
                        'name' => $em->name ?? 'AI Quiz',
                        'questions' => [],
                    ];
                    if (!empty($em->questionsjson)) {
                        $emqs = json_decode($em->questionsjson, true);
                        if (is_array($emqs)) {
                            foreach ($emqs as $eq) {
                                $entry['questions'][] = [
                                    'id' => $eq['id'] ?? 0,
                                    'question' => $eq['question'] ?? $eq['text'] ?? '',
                                ];
                            }
                        }
                    }
                    $result[] = $entry;
                }
            }
        } catch (Exception $e) {
            // Essay Maker not installed — skip silently.
            unset($e);
        }

        echo json_encode(['success' => true, 'modules' => $result]);
        break;

    case 'save':
        require_capability('mod/learningmapping:manage', $context);
        $rawdata = file_get_contents('php://input');
        $payload = json_decode($rawdata, true);
        if (!$payload || !isset($payload['mappingdata'])) {
            echo json_encode(['error' => 'Invalid payload']);
            die();
        }
        learningmapping_store_mappingdata(
            $mappingid,
            $payload['mappingdata'],
            (string)($payload['unitCode'] ?? '')
        );
        echo json_encode(['success' => true]);
        break;

    default:
        echo json_encode(['error' => 'Unknown action']);
}
