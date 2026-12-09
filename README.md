# AI Mapping

Release: 1.1.2
Component: mod_learningmapping

## Summary
AI Mapping builds an assessment and learning mapping matrix that links each unit of competency outcome to the course activities that teach and assess it.

## Description
Teachers add the activity to a course, enter a unit code to fetch the unit from training.gov.au (or paste the unit text), and the plugin builds the rows: elements, performance criteria, knowledge evidence, performance evidence and foundation skills. It then scans the course for activities, quizzes, assignments and LMS Labs AI activities and adds them as columns.

AI Analyse fills the empty cells: for each outcome it suggests which activities introduce, practise or assess it, with question and task references. Existing entries are kept. Teachers review and edit any cell, save, and export the matrix as CSV or PDF for audit.

## Features
- Fetch unit details from training.gov.au by unit code, or paste them manually.
- Rows for elements, performance criteria, knowledge evidence, performance evidence and foundation skills.
- Course scan adds every activity, quiz and assignment as a column.
- AI Analyse fills empty cells with introduced, practised and assessed coverage.
- Coverage summary (cells filled, assessment conditions met).
- Editable matrix with CSV and PDF export.
- Works with AI Course Builder, which passes the unit outcomes and approved lesson plan links.

## Requirements
- Moodle 4.0 to 5.3.
- An LMS Labs account (Site ID and API key from lms-labs.com), entered in the plugin settings or in LMS Labs Central Config (local_aiconfig). AI Analyse uses LMS Labs credits (100 credits per run); building and editing the matrix by hand does not. With a Bring your own AI licence in Central Config, the site's own AI is used instead.

## Privacy
- Stored in Moodle: the mapping table for each activity. No learner data is stored.
- Sent to lms-labs.com (or to the site's own AI provider with Bring your own AI) when a teacher runs AI Analyse or fetches a unit: the unit code or pasted unit text, the mapping rows and course activity titles, questions and task text. No learner data is sent.

## Installation
Install the release ZIP through Site administration > Plugins > Install plugins, then complete the upgrade. Add "AI Mapping" to a course as an activity.

## Support
- Documentation: https://lms-labs.com/docs/learning-mapping
- Issues: https://github.com/lmshostingservices/moodle-mod_learningmapping/issues

## Licence
GNU GPL v3 or later.
