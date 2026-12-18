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

use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;

/**
 * Read the site's LMS Labs credit balance before an AI Analyse.
 *
 * @package    mod_learningmapping
 * @copyright  2026 LMS-Labs
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class get_credits extends mapping_api {
    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'mappingid' => new external_value(PARAM_INT, 'The AI Mapping instance id'),
        ]);
    }

    /**
     * Read the site's LMS Labs credit balance before an AI Analyse.
     *
     * @param int $mappingid
     * @return array
     */
    public static function execute(int $mappingid): array {
        $params = self::validate_parameters(self::execute_parameters(), ['mappingid' => $mappingid]);
        $service = self::setup($params['mappingid']);
        $reply = $service->get_credits();
        return [
            'ok' => !empty($reply['ok']),
            'byok' => !empty($reply['byok']),
            'credits' => (float)($reply['credits'] ?? 0),
            'error' => (string)($reply['error'] ?? ''),
        ];
    }

    /**
     * Returns.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'ok' => new external_value(PARAM_BOOL, 'Whether the balance was read'),
            'byok' => new external_value(PARAM_BOOL, 'Whether the site runs AI on its own AI, so no credits are used'),
            'credits' => new external_value(PARAM_FLOAT, 'The credit balance, -1 when unlimited'),
            'error' => new external_value(PARAM_TEXT, 'Why the balance could not be read'),
        ]);
    }
}
