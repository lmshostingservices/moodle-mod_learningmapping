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
 * Look up a unit of competency on training.gov.au.
 *
 * @package    mod_learningmapping
 * @copyright  2026 LMS-Labs
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class fetch_unit extends mapping_api {
    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'mappingid' => new external_value(PARAM_INT, 'The AI Mapping instance id'),
            'unitcode' => new external_value(PARAM_ALPHANUMEXT, 'The unit code, such as BSBWHS411'),
        ]);
    }

    /**
     * Look up a unit of competency on training.gov.au.
     *
     * @param int $mappingid
     * @param string $unitcode
     * @return array
     */
    public static function execute(int $mappingid, string $unitcode): array {
        $params = self::validate_parameters(self::execute_parameters(), ['mappingid' => $mappingid, 'unitcode' => $unitcode]);
        $service = self::setup($params['mappingid']);
        return self::json_reply($service->fetch_unit($params['unitcode']));
    }

    /**
     * Returns.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return self::json_returns();
    }
}
