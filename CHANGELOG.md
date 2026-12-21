# AI Mapping

## [1.2.1] - 2026-12-21

### Changed
- Every text in the mapping editor (buttons, headings, labels, hints, placeholders, the scan results, the AI results and the CSV and PDF exports) is now a language string, so the whole editor can be translated.
- The PDF export footer no longer shows an old web address, and its date uses the site language.
- The README shows the current release.
- Nothing to do after upgrading.

## [1.2.0] - 2026-12-18

### Changed
- The editor now talks to Moodle through Moodle web services (external functions) instead of its own ajax.php page. Every call checks the "Manage AI Mapping" permission in the activity. Nothing changes for teachers.
- The plugin settings no longer show a price or a "Buy Credits" link. They explain what uses LMS Labs credits instead.
- Opening an AI Mapping activity is now logged ("Course module viewed"), and "View" can be used as an activity completion condition. Opening the list of AI Mappings in a course is logged too.
- Settings, the loading screen, server errors and the editor's messages and confirmations are now language strings, so they can be translated.
- Needs Moodle 4.2 or later (was 4.0).
- Nothing to do after upgrading.

## [1.1.3] - 2026-12-14

### Fixed
- Security: checking on a running AI Analyse now needs the same "Manage AI Mapping" permission as starting one, so only people who may run the analysis can read its result.
- Security: the credit balance check sends the Site ID and API key in request headers instead of the web address, so they are no longer written to web server or proxy logs.
- Nothing to do after upgrading.

## [1.1.2] - 2026-12-09

### Changed
- Privacy: the unit and course details sent to lms-labs.com when a teacher fetches a unit or runs AI Analyse are now declared in the privacy provider. No learner data is sent.
- README rewritten to describe what the plugin does, its requirements, credits and privacy.
- Declares the supported Moodle versions (4.0 to 5.3), so the plugins overview shows the range. Also tested against Moodle 5.3 in the plugin checks.
- Settings and messages now say LMS Labs instead of the old AI Grader name. Nothing changes for teachers or learners.

## [1.1.1] - 2026-12-01

### Fixed
- AI Course Builder Knowledge Checks show which questions assess each performance criterion ("1.1: Q1-Q5, 1.2: Q6-Q10"), from each question's own mapping. Before, every criterion showed every question of the quiz. Needs Knowledge Check 1.8.1 or later.
- Long lists of codes in a mapped cell are shortened to ranges, so a cell reads "Q1-Q5" instead of "Q1, Q2, Q3, Q4, Q5".
- Code tidied to pass Moodle's own plugin checks (code style, documentation, JavaScript lint). Nothing changes for teachers or learners.

## [1.1.0] - 2026-11-26

### Added
- Bring your own AI. When the site's AI Grader Central Config (1.1.0 or later) has a Bring your own AI licence and text is set to the site's own key or the Moodle AI subsystem, AI Analyse, Assessment Conditions analysis, unit text clean-up and Course Builder mappings run on that AI instead of LMS Labs credits. The prompts are the same as the LMS Labs service for every framework. The AI Analyse step shows "Your own AI" instead of a credit cost, and the confirmation says no credits are used. Looking up a unit on training.gov.au is free and still goes through LMS Labs, so it needs the LMS Labs Site ID and API key.

## [1.0.63] - 2026-11-13

### Added
- Works with Client Portal 2.0.1 and later: each LMS Labs AI call made in a client's course, or by a client's people, is reported to the portal with the credits it used, so the site owner can see and invoice each client's usage. The service's own figure is used when its reply gives one; otherwise the plugin's published price. Calls that fail and polled jobs are never counted twice. Nothing changes on sites without Client Portal.

## [1.0.62] - 2026-11-12
- Course Builder mappings for a training package unit show each element with its performance criteria ("1.1 Follow safe work practices ..."), so the counts and codes are filled in.
- Every mapped cell shows whether the activity introduces, practises or assesses the outcome, even when the service leaves this out.

## [1.0.61] - 2026-11-11
- Course Builder tells the service each lesson's outcomes in full (code and text), not only their codes. Before this, outcomes with codes such as "LO4" were often linked to one activity only, because the service could not match the code to the outcome row.

## [1.0.60] - 2026-11-10
- Course Builder requests carry a stable `idempotencyKey` and the `attempt` number, so a retry after a timeout returns the job already running instead of charging again.

## [1.0.59] - 2026-11-10

- Course Builder mappings start with a locked outcome column ("Elements & Performance Criteria" for VET, "Learning outcomes" otherwise), as in a mapping made by hand. Before this the first activity column doubled as the outcome column, which hid the outcome of every row mapped to that activity.
- A mapping built by Course Builder no longer shows the setup steps as work still to do. They are under "Rebuild the mapping", with a note that the table is ready to edit.
- "Activity columns" no longer counts the outcome column.
- Hidden activities are left out of the mapping.
- A generation that times out, or hits a busy or unavailable provider, is retried automatically.

## [1.0.58] - 2026-11-09
- Limit Course Builder mapping rows to the current course unit's teacher-provided outcomes.
- Exclude the course announcements forum from activity columns and preserve planned outcome-to-activity links.

## [1.0.57] - 2026-11-07
- Restrict outcomes to the current course unit, include native activity content and enforce planned outcome-to-activity links.
- Preserve AI-suggested links while adding any planned links missing from the matrix.

## 1.0.55
- Add native Course Builder generation from saved program outcomes and course activities, with native mapping persistence and the fixed 100-credit estimate.
- Route existing mapping saves through the same module-owned storage helper without clearing omitted legacy fields.

## 1.0.54
- Add the AI Course Builder generator adapter.

## 1.0.53
- Add framework selection and framework-specific curriculum fields for non-VET mapping.
- Preserve the existing VET/TGA flow as the default, including its existing save format.
- Add non-VET outcome-to-activity mapping with introduced, practised, or assessed coverage labels.
- Add Moodle upgrade and backup/restore support for framework fields.
