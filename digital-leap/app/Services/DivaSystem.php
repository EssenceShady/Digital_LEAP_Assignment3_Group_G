<?php
declare(strict_types=1);

namespace Leap\Services;

use Leap\Core\Auth;

/**
 * System-wide knowledge for DIVA: every guidebook form, who owns each
 * internship task, and the answers that keep a request inside the signed-in
 * role. The corpus tells DIVA what the paper says; this trait tells it how
 * Digital LEAP itself is organised.
 *
 * Pages cited here exist in the guidebook, so the verifier can still check
 * every figure the answer states.
 */
trait DivaSystem
{
    /** @return array<string,array{name:string,owner:string,pages:string,source:int,when:string,purpose:string,where:string,route:?string,label:string}> */
    private static function forms(): array
    {
        return [
            'a2' => [
                'name' => 'Form A2 — Industrial Training Agreement Form',
                'owner' => 'student',
                'pages' => 'guidebook page 20',
                'source' => 20,
                'when' => 'before the internship starts',
                'purpose' => 'the student agrees to follow the company\'s rules and uphold the university\'s name',
                'where' => 'paper placement paperwork held by the internship office; Digital LEAP carries the same commitment on the placement record and the signed placement letter',
                'route' => null,
                'label' => '',
            ],
            'a3' => [
                'name' => 'Form A3 — Placement Agreement Form',
                'owner' => 'student',
                'pages' => 'guidebook page 22',
                'source' => 22,
                'when' => 'before the internship starts',
                'purpose' => 'the student acknowledges the guidebook and either accepts a committee-allocated host or names a self-arranged one',
                'where' => 'paper placement paperwork held by the internship office; the digital equivalent is the ranked application on the Apply for Internship page plus the placement the office creates',
                'route' => 'student/apply',
                'label' => 'Open Apply for Internship',
            ],
            'b' => [
                'name' => 'Form B — Industrial Training Notification 2',
                'owner' => 'supervisor',
                'pages' => 'guidebook page 22',
                'source' => 22,
                'when' => 'at the start of the placement',
                'purpose' => 'the host organisation confirms the placement and names the supervisor with a signature, stamp and date',
                'where' => 'completed by the host; Digital LEAP records the organisation, supervisor and dates on the placement record and the generated placement letter',
                'route' => null,
                'label' => '',
            ],
            'c' => [
                'name' => 'Form C — Student\'s Report',
                'owner' => 'student',
                'pages' => 'guidebook page 23',
                'source' => 23,
                'when' => 'in the report weeks at the end of the placement',
                'purpose' => 'the cover and details of the internship report the student writes',
                'where' => 'the Internship Report page; the academic mentor assesses it against the Form E report criteria',
                'route' => 'student/report',
                'label' => 'Open my report',
            ],
            'd' => [
                'name' => 'Form D — Student\'s Evaluation Form (D1 at week 6, D2 at week 12)',
                'owner' => 'supervisor',
                'pages' => 'guidebook pages 9–10 and page 25',
                'source' => 9,
                'when' => 'D1 in week 6 and D2 in week 12',
                'purpose' => 'the host supervisor\'s assessment of the student\'s attitude and performance on placement',
                'where' => 'the supervisor evaluation page; Digital LEAP keeps one supervisor evaluation per placement, so the latest round is entered there and feeds the grade sheet',
                'route' => 'supervisor/evaluation',
                'label' => 'Open the Form D evaluation',
            ],
            'e' => [
                'name' => 'Form E — Assessment, Semester 8 Internship',
                'owner' => 'coordinator',
                'pages' => 'guidebook pages 24–25',
                'source' => 24,
                'when' => 'when marks are compiled',
                'purpose' => 'the marking sheet: Form D 40, self evaluation 10 and logbook 50 in Module One, plus the eight report criteria of Module Two',
                'where' => 'the weights on the Grades page and the report check; the self evaluation is its own student row inside Form E',
                'route' => 'coordinator/grades',
                'label' => 'Open grades',
            ],
            'self' => [
                'name' => 'Self evaluation (Form E — 10%)',
                'owner' => 'student',
                'pages' => 'guidebook page 24',
                'source' => 24,
                'when' => 'before the practical marks are compiled',
                'purpose' => 'the student\'s own scored reflection on conduct and performance, weighted 10 in Practical Internship',
                'where' => 'the Student self evaluation page; other roles read the score, they never write it for the student',
                'route' => 'student/self-evaluation',
                'label' => 'Open my self evaluation',
            ],
        ];
    }

    /** @return array<string,string> */
    private static function roleTitles(): array
    {
        return [
            'student' => 'the student',
            'supervisor' => 'the host supervisor',
            'mentor' => 'the academic mentor',
            'coordinator' => 'the internship coordinator',
            'management' => 'management and quality assurance',
            'admin' => 'the administrator',
            'administrator' => 'the administrator',
        ];
    }

    private static function roleTitle(string $role): string
    {
        return self::roleTitles()[$role] ?? 'your role';
    }

    /**
     * Answers that come from the system's own rules rather than the
     * guidebook text: forms, ownership of tasks, and out-of-role guidance.
     *
     * @return array{answer:string,links:list<array>}|null
     */
    private static function systemFactsFor(?string $intent, string $question, string $role): ?array
    {
        if ($intent === null) {
            return null;
        }
        if ($intent === 'forms.list') {
            return self::formsListAnswer($role);
        }
        foreach (['a2', 'a3', 'b', 'c', 'd', 'e', 'self'] as $key) {
            if ($intent === 'form.' . $key || ($key === 'self' && $intent === 'form.self_evaluation')) {
                return self::formAnswer($key, $role);
            }
        }
        if ($intent === 'role.who') {
            return self::dutyAnswer($role, $question, true);
        }
        if ($intent === 'duty') {
            return self::dutyAnswer($role, $question, true);
        }
        return null;
    }

    /** @return array{answer:string,links:list<array>} */
    private static function formAnswer(string $key, string $role): array
    {
        $form = self::forms()[$key];
        $owner = $form['owner'];
        $mine = $owner === $role;

        if ($key === 'self') {
            $answer = "The self evaluation is the student's own 10% component of Practical Internship and a row of Form E. It is not Form D — Form D is the host supervisor's assessment of the student.\n\n"
                . "The student scores their own conduct and performance against the department criteria on the Student self evaluation page, records evidence for each score and submits; the criterion weights must total 100. In the marking model it is 10 of the 100 practical marks, alongside Form D at 40 and the logbook at 50 (guidebook page 24).\n\n"
                . ($mine
                    ? 'This is your task: open the self evaluation, score each criterion honestly and submit it before the practical marks are compiled.'
                    : 'Only the student writes this form. As ' . self::roleTitle($role) . ', you can read the submitted score on the grade sheet, but you never fill it in for them.');
            $links = [self::link('Guidebook page 24', 'diva/source', ['page' => 24])];
            if ($mine) {
                $links[] = self::link('Open my self evaluation', 'student/self-evaluation');
            } elseif ($role === 'coordinator' || $role === 'admin' || $role === 'management') {
                $links[] = self::link('Open grades', 'coordinator/grades');
            }
            return ['answer' => $answer, 'links' => self::links($links)];
        }

        $answer = $form['name'] . ' (' . $form['pages'] . ") is completed by " . self::roleTitle($owner) . ', ' . $form['when'] . ": " . $form['purpose'] . ".\n\n"
            . 'Where it lives in Digital LEAP: ' . $form['where'] . '.';

        if ($key === 'd') {
            $answer .= "\n\nIt has two rounds. The student hands Form D1 to the host supervisor in week 6 and Form D2 in week 12; when D2 is complete the student and supervisor sign, the company stamps every page, and both forms return to the internship coordinator (guidebook pages 9–10). In the marking model Form D is 40 of the 100 practical marks, alongside the logbook at 50 and the self evaluation at 10 (page 24).";
        }
        if ($key === 'e') {
            $answer .= "\n\nModule One weights Form D at 40, the student self evaluation at 10 and the logbook at 50, total 100. Module Two weights the eight report criteria: introduction 5, organisation background 15, internship position 20, difficulties 10, work environment 10, evaluation 20, conclusion 5 and layout 15 (page 24). Digital LEAP stores the practical weights and checks report drafts against those criteria; the final mark also includes the Career Fair.";
        }

        $answer .= "\n\n" . ($mine
            ? ($form['route'] !== null
                ? 'That makes this your task, and the link below opens the page where you do it.'
                : 'This one is signed on paper before the placement starts; your placement record and the signed placement letter carry the same commitment.')
            : 'That form is not something ' . self::roleTitle($role) . ' does; ' . self::roleTitle($owner) . ' owns it. Your role can read the result on its own pages.');

        $links = [self::link('Guidebook page ' . $form['source'], 'diva/source', ['page' => $form['source']])];
        if ($mine && $form['route'] !== null && ($role === 'student' && str_starts_with((string) $form['route'], 'student/')
            || $role === 'supervisor' && $form['route'] === 'supervisor/evaluation')) {
            $links[] = self::link($form['label'], (string) $form['route']);
        } elseif ($role === 'coordinator' && $key === 'e') {
            $links[] = self::link('Open grades', 'coordinator/grades');
        }
        return ['answer' => $answer, 'links' => self::links($links)];
    }

    /** @return array{answer:string,links:list<array>} */
    private static function formsListAnswer(string $role): array
    {
        $mine = [];
        $lines = [];
        foreach (self::forms() as $key => $form) {
            $lines[] = '· ' . $form['name'] . ' (' . $form['pages'] . ') — ' . self::roleTitle($form['owner']) . ' completes it ' . $form['when'] . '.';
            if ($form['owner'] === $role) {
                $mine[] = $form['name'];
            }
        }

        $answer = "Digital LEAP and the guidebook use these internship forms:\n\n" . implode("\n", $lines) . "\n\n"
            . "Form C is the internship report the mentor marks, Form D is the host supervisor's workplace evaluation, and Form E is the marking sheet; the self evaluation is Form E's own 10% student row. A2, A3 and B are placement paperwork the internship office holds, and their facts are recorded on the placement record rather than on a separate screen.\n\n"
            . ($mine === []
                ? 'No form in this list is completed by ' . self::roleTitle($role) . '; your role reads their results on its own pages.'
                : 'Yours to complete: ' . implode(', ', $mine) . '.');

        return [
            'answer' => $answer,
            'links' => self::links([
                self::link('Guidebook page 24', 'diva/source', ['page' => 24]),
                self::link('All guidebook pages', 'guidebook'),
                self::link('Open my dashboard', 'dashboard'),
            ]),
        ];
    }

    /**
     * Tasks that belong to a role. The owner is named whenever the question
     * asks who does something, or when a member asks to do another role's job.
     *
     * @return list<array{key:string,title:string,owner:string,detail:string,own:string,route:string,label:string,page:?int,pattern:string}>
     */
    private static function duties(): array
    {
        return [
            [
                'key' => 'logbook.approve',
                'title' => 'approving or returning a logbook entry',
                'owner' => 'supervisor',
                'detail' => 'The host supervisor reads each submitted week and either approves it or returns it with one clear comment. The student writes and resubmits; the academic mentor can read and comment but does not approve it.',
                'own' => 'Submitted weeks wait on your review queue; open a week, read the daily records and approve or return it with one clear comment.',
                'route' => 'supervisor/queue', 'label' => 'Open the review queue', 'page' => 20,
                'pattern' => '/\b(approv\w*|return\w*|reject\w*)\b.*\b(log\s*book|diary|week|entry)\b|\blog\s*book\b.*\b(approv\w*|return\w*|reject\w*)\b/i',
            ],
            [
                'key' => 'form.d',
                'title' => 'completing Form D1 or D2',
                'owner' => 'supervisor',
                'detail' => 'Form D is the host organisation\'s evaluation, completed by the appointed industry supervisor in week 6 and again in week 12. The academic mentor and the student do not fill it in.',
                'own' => 'Open the Form D evaluation for each student, score the weighted criteria and submit so it feeds the grade sheet.',
                'route' => 'supervisor/evaluation', 'label' => 'Open the Form D evaluation', 'page' => 9,
                'pattern' => '/\b(complet\w*|fill\w*|writ\w*|sign\w*|submit\w*)\b.*\bform\s*d|form\s*d.*\b(complet\w*|fill\w*|writ\w*|sign\w*)\b/i',
            ],
            [
                'key' => 'report.assess',
                'title' => 'assessing the internship report',
                'owner' => 'mentor',
                'detail' => 'The academic mentor assesses the uploaded internship report (Form C) against the eight Form E report criteria, records the mark and writes feedback. The host supervisor does not mark the report.',
                'own' => 'Open report assessment to read the upload, record the mark and leave feedback; the office sees it immediately.',
                'route' => 'mentor/reports', 'label' => 'Open report assessment', 'page' => 24,
                'pattern' => '/\b(assess\w*|mark\w*|grade\w*|score\w*)\b.*\breport\b|\breport\b.*\b(assess\w*|mark\w*|grade\w*)\b/i',
            ],
            [
                'key' => 'grades.publish',
                'title' => 'computing and publishing results',
                'owner' => 'coordinator',
                'detail' => 'The internship coordinator checks that Form D, the self evaluation, the logbook and the report are all in, computes the grade sheet, moderates it and releases the result to the student.',
                'own' => 'Open grades to check completeness, compute the sheet and publish it when moderation is done.',
                'route' => 'coordinator/grades', 'label' => 'Open grades', 'page' => 24,
                'pattern' => '/\b(publish\w*|releas\w*|comput\w*|moderat\w*)\b.*\b(grades?|results?|marks?|grade sheets?)\b/i',
            ],
            [
                'key' => 'placement.allocate',
                'title' => 'allocating placements',
                'owner' => 'coordinator',
                'detail' => 'The internship office reads the ranked applications, checks the CV, the agreement and capacity, then creates one placement and closes the other choices. A host does not pick from the list.',
                'own' => 'Open applications to review ranked lists and approve a placement from the office.',
                'route' => 'coordinator/applications', 'label' => 'Open applications', 'page' => 10,
                'pattern' => '/\ballocat\w*|approv\w*.*\bplacement\b|\bplacement\b.*\bapprov\w*/i',
            ],
            [
                'key' => 'users.manage',
                'title' => 'managing accounts and roles',
                'owner' => 'admin',
                'detail' => 'Only the administrator creates accounts, assigns roles, resets passwords and reads the audit log.',
                'own' => 'Open users to invite an account, change a role or reset a password.',
                'route' => 'admin/users', 'label' => 'Open users', 'page' => null,
                'pattern' => '/\b(creat\w*|add\w*|manag\w*|disabl\w*|delet\w*)\b.*\b(users?|accounts?|roles?)\b|reset\w*.*\bpassword\b/i',
            ],
            [
                'key' => 'logbook.write',
                'title' => 'writing and submitting the weekly logbook',
                'owner' => 'student',
                'detail' => 'The student writes one entry per week with the daily records, then submits it to the host supervisor. Mentors and supervisors read it; they do not write it.',
                'own' => 'Open my logbook to write the next week and submit it for review.',
                'route' => 'student/logbook', 'label' => 'Open my logbook', 'page' => 20,
                'pattern' => '/\b(writ\w*|fill\w*|submit\w*|send\w*)\b.*\b(log\s*book|weekly record|week)\b/i',
            ],
            [
                'key' => 'self.evaluation',
                'title' => 'completing the self evaluation',
                'owner' => 'student',
                'detail' => 'The student completes the self evaluation (Form E — 10%) against the department criteria; it is not Form D and nobody fills it in on the student\'s behalf.',
                'own' => 'Open my self evaluation to score each criterion and submit it.',
                'route' => 'student/self-evaluation', 'label' => 'Open my self evaluation', 'page' => 24,
                'pattern' => '/\b(complet\w*|fill\w*|submit\w*|writ\w*)\b.*\b(self[\s-]?evaluation|form e)\b/i',
            ],
            [
                'key' => 'report.upload',
                'title' => 'uploading the internship report',
                'owner' => 'student',
                'detail' => 'The student uploads the finished internship report (Form C); the academic mentor assesses it after that.',
                'own' => 'Open my report to upload the finished report; your mentor is notified automatically.',
                'route' => 'student/report', 'label' => 'Open my report', 'page' => 23,
                'pattern' => '/\b(upload\w*|submit\w*)\b.*\breport\b/i',
            ],
            [
                'key' => 'apply',
                'title' => 'applying with a CV and ranked hosts',
                'owner' => 'student',
                'detail' => 'The student uploads a CV and ranks up to five hosts with a reason for each; the internship office allocates the placement.',
                'own' => 'Open Apply for Internship to upload your CV and rank your hosts.',
                'route' => 'student/apply', 'label' => 'Open Apply for Internship', 'page' => null,
                'pattern' => '/\b(upload\w*|submit\w*|rank\w*)\b.*\b(cv|hosts?|application)\b/i',
            ],
        ];
    }

    private static function dutyFor(string $role, string $question, bool $explicit): ?array
    {
        $lower = mb_strtolower($question);
        if (!$explicit) {
            $acting = preg_match('/\b(how (do|can|should) i|can i|may i|am i (allowed|able) to|i want to|i need to|help me|let me)\b/i', $lower) === 1
                || preg_match('/^(approv\w*|assess\w*|mark\w*|grade\w*|publish\w*|allocat\w*|moderat\w*|creat\w*|reset\w*|sign\w*|complet\w*|upload\w*|writ\w*)\b/i', $lower) === 1;
            if (!$acting) {
                return null;
            }
        }

        foreach (self::duties() as $duty) {
            if (preg_match($duty['pattern'], $question) === 1) {
                return $duty;
            }
        }
        return null;
    }

    /** @return array{answer:string,links:list<array>} */
    private static function dutyAnswer(string $role, string $question, bool $explicit): array
    {
        $duty = self::dutyFor($role, $question, $explicit);
        if ($duty === null) {
            return [
                'answer' => "Three roles share the internship work: " . self::roleTitle('student') . ' writes the logbook, self evaluation and report and applies to hosts; '
                    . self::roleTitle('supervisor') . ' approves the weekly logbook and completes Form D; '
                    . self::roleTitle('mentor') . ' assesses the report and visits the site; and '
                    . self::roleTitle('coordinator') . ' allocates placements, compiles marks and publishes results. '
                    . "Tell me the task and I will name the role that owns it.",
                'links' => self::links([
                    self::link('Guidebook page 24', 'diva/source', ['page' => 24]),
                    self::link('Open my dashboard', 'dashboard'),
                ]),
            ];
        }

        $owner = $duty['owner'];
        $links = [];
        if ($owner === $role) {
            $answer = ucfirst($duty['title']) . ' is your task as ' . self::roleTitle($role) . ".\n\n" . $duty['own'];
            $links[] = self::link($duty['label'], $duty['route']);
        } else {
            $answer = ucfirst($duty['title']) . ' is ' . self::roleTitle($owner) . "'s task, not one a " . $role . " account can do here.\n\n"
                . $duty['detail'] . "\n\n"
                . 'As ' . self::roleTitle($role) . ' you can follow what happens on your own pages; the action itself stays with ' . self::roleTitle($owner) . '.';
            $links[] = self::link('Open my dashboard', 'dashboard');
        }
        if ($duty['page'] !== null) {
            $links[] = self::link('Guidebook page ' . $duty['page'], 'diva/source', ['page' => $duty['page']]);
        }
        return ['answer' => $answer, 'links' => self::links($links)];
    }
}