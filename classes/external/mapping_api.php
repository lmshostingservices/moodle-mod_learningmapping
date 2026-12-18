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
use core_external\external_single_structure;
use core_external\external_value;
use mod_learningmapping\local\service;

/**
 * Shared checks for the AI Mapping editor's external functions.
 *
 * @package    mod_learningmapping
 * @copyright  2026 LMS-Labs
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class mapping_api extends external_api {
    /**
     * Load the activity, check the user may manage it, and return its service.
     *
     * @param int $mappingid The learningmapping instance id.
     * @return service
     */
    protected static function setup(int $mappingid): service {
        $service = new service($mappingid);
        self::validate_context($service->context);
        require_capability('mod/learningmapping:manage', $service->context);
        return $service;
    }

    /**
     * Decode a JSON request body sent by the editor.
     *
     * @param string $json
     * @return array
     */
    protected static function decode(string $json): array {
        $data = json_decode($json, true);
        if (!is_array($data)) {
            throw new \invalid_parameter_exception(get_string('error_invalidpayload', 'learningmapping'));
        }
        return $data;
    }

    /**
     * The reply of the functions that pass a service reply back as JSON.
     *
     * The AI replies are nested structures whose shape depends on the curriculum framework,
     * so they are returned to the editor as one JSON document.
     *
     * @return external_single_structure
     */
    protected static function json_returns(): external_single_structure {
        return new external_single_structure([
            // phpcs:ignore moodle.Commenting.InlineComment.NotCapital,moodle.Files.LineLength.TooLong
            'json' => new external_value(PARAM_RAW, 'The reply, JSON'), // pipeline-ignore: PARAM_RAW — return value, JSON built here.
        ]);
    }

    /**
     * Wrap a reply for json_returns().
     *
     * @param array $reply
     * @return array
     */
    protected static function json_reply(array $reply): array {
        return ['json' => json_encode($reply)];
    }
}
