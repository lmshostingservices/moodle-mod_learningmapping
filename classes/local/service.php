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

namespace mod_learningmapping\local;

use context_module;
use curl;
use Exception;
use stdClass;

/**
 * The work behind the AI Mapping editor's web service calls.
 *
 * Capability and context checks are made by the external functions in classes/external before
 * any of these methods run.
 *
 * @package    mod_learningmapping
 * @copyright  2026 LMS-Labs
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class service {
    /** @var string The LMS Labs service address. */
    const API_BASE = 'https://lms-labs.com';

    /** @var stdClass The activity instance. */
    public $mapping;

    /** @var stdClass The course. */
    public $course;

    /** @var \cm_info|stdClass The course module. */
    public $cm;

    /** @var context_module The activity context. */
    public $context;

    /** @var string LMS Labs Site ID. */
    protected $siteid = '';

    /** @var string LMS Labs API key. */
    protected $apikey = '';

    /** @var bool Whether text AI runs on the site's own AI. */
    protected $byok = false;

    /**
     * Load the activity and the LMS Labs credentials.
     *
     * @param int $mappingid The learningmapping instance id.
     */
    public function __construct(int $mappingid) {
        global $CFG, $DB;
        require_once($CFG->libdir . '/filelib.php');
        $this->mapping = $DB->get_record('learningmapping', ['id' => $mappingid], '*', MUST_EXIST);
        $this->course = $DB->get_record('course', ['id' => $this->mapping->course], '*', MUST_EXIST);
        $this->cm = get_coursemodule_from_instance('learningmapping', $this->mapping->id, $this->course->id, false, MUST_EXIST);
        $this->context = context_module::instance($this->cm->id);

        $aiconfiglib = $CFG->dirroot . '/local/aiconfig/lib.php';
        if (file_exists($aiconfiglib)) {
            require_once($aiconfiglib);
        }
        if (function_exists('local_aiconfig_get_siteid')) {
            $this->siteid = trim(local_aiconfig_get_siteid() ?? '');
        }
        if (function_exists('local_aiconfig_get_apikey')) {
            $this->apikey = trim(local_aiconfig_get_apikey() ?? '');
        }
        if ($this->siteid === '') {
            $this->siteid = trim(get_config('mod_learningmapping', 'siteid') ?: '');
        }
        if ($this->apikey === '') {
            $this->apikey = trim(get_config('mod_learningmapping', 'apikey') ?: '');
        }
        $this->byok = byok::enabled();
    }

    /**
     * Whether LMS Labs credentials are set.
     *
     * @return bool
     */
    protected function configured(): bool {
        return $this->siteid !== '' && $this->apikey !== '';
    }

    /**
     * An error reply.
     *
     * @param string $identifier Language string identifier.
     * @param mixed $a String placeholder value.
     * @return array
     */
    protected static function error(string $identifier, $a = null): array {
        return ['ok' => false, 'error' => get_string($identifier, 'learningmapping', $a)];
    }

    /**
     * Tell Client Portal (when installed) what LMS Labs charged for a call, so the site owner can bill the client.
     *
     * @param mixed $reply Decoded reply.
     * @param string $description What the call was for.
     * @param string $ref Job id, so a polled job is counted once.
     * @return void
     */
    protected function report_usage($reply, string $description, string $ref = ''): void {
        global $USER;
        if (is_array($reply) && !empty($reply['byok'])) {
            return;
        }
        if (method_exists('\\local_clientportal\\api', 'record_lmslabs_call')) {
            \local_clientportal\api::record_lmslabs_call(
                (int)$USER->id,
                (int)$this->context->id,
                'mod_learningmapping',
                $reply,
                0,
                $description,
                $ref
            );
        }
    }

    /**
     * Send a JSON request to LMS Labs (or the site's own AI) and return the decoded reply.
     *
     * @param string $path Service path.
     * @param array $payload Request body.
     * @param int $timeout Seconds.
     * @param string $usage Usage description for Client Portal.
     * @param bool $allowbyok Whether the site's own AI may answer instead.
     * @return array
     */
    protected function post(string $path, array $payload, int $timeout, string $usage, bool $allowbyok = true): array {
        $url = self::API_BASE . $path;
        \core\session\manager::write_close();
        if ($allowbyok) {
            $local = byok::handle($url, $payload);
            if ($local !== null) {
                return $local;
            }
        }
        $curl = new curl();
        $curl->setopt([
            'CURLOPT_TIMEOUT' => $timeout,
            'CURLOPT_HTTPHEADER' => ['Content-Type: application/json'],
        ]);
        $response = $curl->post($url, json_encode($payload));
        $httpcode = $curl->get_info()['http_code'] ?? 0;
        $result = json_decode((string)$response, true);
        if ($httpcode >= 200 && $httpcode < 300) {
            $this->report_usage($result, $usage);
            if (is_array($result) && !empty($result['ok'])) {
                return $result;
            }
            return ['ok' => false, 'error' => $result['error'] ?? get_string('error_unknownapi', 'learningmapping')];
        }
        return ['ok' => false, 'error' => $result['error'] ?? get_string('error_apihttp', 'learningmapping', $httpcode)];
    }

    /**
     * The site's LMS Labs credit balance.
     *
     * @return array
     */
    public function get_credits(): array {
        if ($this->byok) {
            return ['ok' => true, 'byok' => true, 'credits' => -1];
        }
        if (!$this->configured()) {
            return self::error('error_notconfigured');
        }
        // The Site ID and API key go in request headers, not the address, so they are not
        // written to web server or proxy logs.
        $curl = new curl();
        $curl->setopt(['CURLOPT_TIMEOUT' => 15]);
        $curl->setHeader(['X-Site-Id: ' . $this->siteid, 'X-API-Key: ' . $this->apikey, 'Accept: application/json']);
        $response = $curl->get(self::API_BASE . '/api/credits');
        $httpcode = $curl->get_info()['http_code'] ?? 0;
        if ($httpcode < 200 || $httpcode >= 300) {
            return self::error('error_credits', $httpcode);
        }
        $result = json_decode((string)$response, true) ?: [];
        $credits = $result['credits'] ?? $result['creditsRaw'] ?? $result['balance'] ?? $result['creditsRemaining'] ?? 0;
        return ['ok' => true, 'byok' => false, 'credits' => (float)$credits];
    }

    /**
     * Add the credentials to a request body.
     *
     * @param array $payload
     * @return array
     */
    protected function with_credentials(array $payload): array {
        $payload['siteId'] = $this->siteid;
        $payload['apiKey'] = $this->apikey;
        return $payload;
    }

    /**
     * Suggest the mapping with AI.
     *
     * @param array $payload Rows, columns and course modules from the editor.
     * @return array
     */
    public function analyse_mapping(array $payload): array {
        if (!$this->byok && !$this->configured()) {
            return self::error('error_notconfigured');
        }
        $payload = $this->with_credentials($payload);
        $payload['framework'] = $this->mapping->framework ?? 'vet';
        $payload['frameworkdata'] = !empty($this->mapping->frameworkdata)
            ? (json_decode($this->mapping->frameworkdata, true) ?: []) : [];
        return $this->post('/api/generate-learningmapping', $payload, 150, 'Mapping analysis');
    }

    /**
     * Analyse the unit's assessment conditions against the course activities.
     *
     * @param array $payload
     * @return array
     */
    public function analyse_conditions(array $payload): array {
        if (!$this->byok && !$this->configured()) {
            return self::error('error_notconfigured');
        }
        return $this->post('/api/analyse-assessment-conditions', $this->with_credentials($payload), 90, 'Mapping analysis');
    }

    /**
     * Start a background mapping analysis.
     *
     * @param array $payload
     * @return array
     */
    public function start_analysis(array $payload): array {
        if (!$this->byok && !$this->configured()) {
            return self::error('error_notconfigured');
        }
        $payload = $this->with_credentials($payload);
        $url = self::API_BASE . '/api/generate-learningmapping/start';
        \core\session\manager::write_close();
        $local = byok::handle($url, $payload);
        if ($local !== null) {
            return $local;
        }
        $curl = new curl();
        $curl->setopt(['CURLOPT_TIMEOUT' => 15, 'CURLOPT_HTTPHEADER' => ['Content-Type: application/json']]);
        $resp = json_decode((string)$curl->post($url, json_encode($payload)), true);
        if (empty($resp['ok']) || empty($resp['jobId'])) {
            return ['ok' => false, 'error' => $resp['error'] ?? get_string('error_startjob', 'learningmapping')];
        }
        return ['ok' => true, 'jobId' => $resp['jobId'], 'async' => true];
    }

    /**
     * Check a background analysis.
     *
     * @param string $jobid
     * @return array
     */
    public function poll_job(string $jobid): array {
        \core\session\manager::write_close();
        $local = byok::poll($jobid);
        if ($local !== null) {
            return $local;
        }
        $curl = new curl();
        $curl->setopt(['CURLOPT_TIMEOUT' => 10]);
        $resp = json_decode((string)$curl->get(self::API_BASE . '/api/jobs/' . urlencode($jobid)), true);
        if (is_array($resp) && in_array($resp['status'] ?? '', ['done', 'complete', 'completed'], true)) {
            $this->report_usage($resp, 'Mapping analysis', $jobid);
        }
        if (!is_array($resp)) {
            return ['ok' => false, 'status' => 'error', 'error' => get_string('error_jobstatus', 'learningmapping')];
        }
        return $resp;
    }

    /**
     * Look up a unit on training.gov.au.
     *
     * @param string $unitcode
     * @return array
     */
    public function fetch_unit(string $unitcode): array {
        if (($this->mapping->framework ?? 'vet') !== 'vet') {
            return self::error('error_tgavetonly');
        }
        if (!$this->configured()) {
            return self::error('error_notconfigured');
        }
        if ($unitcode === '') {
            return self::error('error_nounitcode');
        }
        $payload = $this->with_credentials(['unitCode' => $unitcode]);
        return $this->post('/api/tga/unit-for-mapping', $payload, 30, 'Unit lookup', false);
    }

    /**
     * Tidy pasted unit text with AI.
     *
     * @param string $rawtext
     * @return array
     */
    public function clean_paste(string $rawtext): array {
        if (!$this->byok && !$this->configured()) {
            return self::error('error_notconfigured');
        }
        if (trim($rawtext) === '') {
            return self::error('error_notext');
        }
        $payload = $this->with_credentials(['rawText' => $rawtext]);
        return $this->post('/api/clean-tga-paste', $payload, 60, 'Unit text clean-up');
    }

    /**
     * Save the mapping table.
     *
     * @param array $mappingdata
     * @param string $unitcode
     * @return array
     */
    public function save(array $mappingdata, string $unitcode): array {
        global $CFG;
        require_once($CFG->dirroot . '/mod/learningmapping/lib.php');
        learningmapping_store_mappingdata((int)$this->mapping->id, $mappingdata, $unitcode);
        return ['success' => true];
    }

    /**
     * Describe the course's activities for mapping.
     *
     * @return array
     */
    public function scan_course(): array {
        global $DB;
        $course = $this->course;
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

        return ['success' => true, 'modules' => $result];
    }
}
