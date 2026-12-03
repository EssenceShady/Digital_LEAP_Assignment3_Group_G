<?php
/** @var int $userId */
/** @var array $prefs */
use Leap\Core\Auth;
use Leap\Core\Preference;

$emailOn = static fn (string $family): bool => ($prefs['notify.email.' . $family] ?? 'on') === 'on';
$textSize = Preference::textSize($userId);
$reduceMotion = Preference::reduceMotion($userId);
$theme = Preference::theme($userId);
$emailHints = [
    'logbook' => 'Weekly reminders and comments on your log book.',
    'placement' => 'Applications, offers, allocation changes and site visits.',
    'message' => 'A copy of placement messages that arrive while you are away.',
    'mark' => 'Marks entered, moderation and published results.',
];
$themeNotes = [
    'obsidian' => 'Charcoal ground, gold and sage',
    'sapphire' => 'Deep navy with ice blue',
    'ember' => 'Forest ground with ember and fern',
    'graphite' => 'Black, white and silver only',
    'bone' => 'Warm ivory with brass and olive',
    'daylight' => 'Bright white with blue and teal',
];
?>
<div class="page-head settings-head">
    <div>
        <span class="eyebrow">Account preferences</span>
        <h1>Settings</h1>
        <p>How this account looks, what it is emailed, and what this device keeps for offline work. Nothing here changes another person's records.</p>
    </div>
    <div class="settings-head-aside">
        <span class="chip chip-static" data-theme-chip>Theme · <?= e(Preference::THEMES[$theme] ?? 'Onyx & Gold') ?></span>
        <span class="settings-head-note">Saved with this account, so every device you sign in from follows.</span>
    </div>
</div>

<form method="post" action="<?= e(url('settings')) ?>" class="settings-layout" data-settings-form>
    <?= csrf_field() ?>

    <section class="card settings-appearance">
        <div class="card-head">
            <div>
                <h2>Appearance</h2>
                <p>Six palettes drawn from the Limkokwing ground, including a black-and-white option and two bright light themes. Pick one and it applies at once; save to keep it on this account.</p>
            </div>
            <span class="settings-live" data-theme-live aria-live="polite">Previewing · <?= e(Preference::THEMES[$theme] ?? 'Onyx & Gold') ?></span>
        </div>
        <fieldset class="theme-fieldset">
            <legend class="sr-only">Colour theme</legend>
            <div class="theme-grid">
                <?php foreach (Preference::THEMES as $key => $label): ?>
                    <label class="theme-option">
                        <input type="radio" name="theme" value="<?= e($key) ?>" <?= $theme === $key ? 'checked' : '' ?> data-theme-choice>
                        <span class="theme-preview" data-theme-preview="<?= e($key) ?>" aria-hidden="true">
                            <span class="theme-preview-side"></span>
                            <span class="theme-preview-main">
                                <span class="theme-preview-bar"></span>
                                <span class="theme-preview-bar short"></span>
                                <span class="theme-preview-row">
                                    <span class="theme-preview-dot"></span>
                                    <span class="theme-preview-btn"></span>
                                </span>
                            </span>
                        </span>
                        <span class="theme-meta">
                            <span class="theme-name"><?= e($label) ?></span>
                            <span class="theme-note"><?= e($themeNotes[$key] ?? '') ?></span>
                        </span>
                        <span class="theme-tick" aria-hidden="true">
                            <svg viewBox="0 0 16 16" width="12" height="12"><path d="m3 8.5 3.2 3.2L13 5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>
    </section>

    <div class="settings-pair">
        <section class="card">
            <div class="card-head">
                <div>
                    <h2>Notifications</h2>
                    <p>The bell and your record history always keep every item; these switches only control the email copy.</p>
                </div>
            </div>
            <div class="settings-group settings-switches">
                <?php foreach (Preference::FAMILIES as $family => $label): ?>
                    <label class="switch-row">
                        <span class="switch-copy">
                            <strong><?= e($label) ?></strong>
                            <small><?= e($emailHints[$family] ?? '') ?></small>
                        </span>
                        <input class="switch-input" type="checkbox" name="email[<?= e($family) ?>]" value="on" <?= $emailOn($family) ? 'checked' : '' ?>>
                        <span class="switch" aria-hidden="true"></span>
                    </label>
                <?php endforeach; ?>
                <p class="hint">Mail is written to <code>storage/logs/mail.log</code> in this build, so nothing leaves the machine. Clearing a switch stops that family being queued at all.</p>
            </div>
        </section>

        <section class="card">
            <div class="card-head">
                <div>
                    <h2>Reading comfort</h2>
                    <p>Applies to this account on any device you sign in from.</p>
                </div>
            </div>
            <div class="settings-group">
                <fieldset class="field">
                    <legend>Text size</legend>
                    <div class="segmented">
                        <label>
                            <input type="radio" name="text_size" value="normal" <?= $textSize === 'normal' ? 'checked' : '' ?> data-preview-size>
                            <span>Normal</span>
                        </label>
                        <label>
                            <input type="radio" name="text_size" value="large" <?= $textSize === 'large' ? 'checked' : '' ?> data-preview-size>
                            <span>Large</span>
                        </label>
                    </div>
                    <p class="hint">Large is about one eighth bigger; headings and tables grow with it.</p>
                </fieldset>
                <label class="switch-row">
                    <span class="switch-copy">
                        <strong>Reduce motion</strong>
                        <small>Stop slide-ins, spinners and smooth scrolling.</small>
                    </span>
                    <input class="switch-input" type="checkbox" name="reduce_motion" value="on" <?= $reduceMotion ? 'checked' : '' ?> data-preview-motion>
                    <span class="switch" aria-hidden="true"></span>
                </label>
                <p class="hint">Changes show as soon as you pick them and are kept when you save.</p>
            </div>
        </section>
    </div>

    <div class="form-actions form-actions--span">
        <button class="btn" type="submit" data-tour="settings-save">Save settings</button>
        <a class="btn btn-quiet" href="<?= e(url('profile')) ?>">Edit profile and photo</a>
        <a class="btn btn-quiet" href="<?= e(url('notifications')) ?>">Open my notifications</a>
    </div>
</form>

<section class="card settings-device" data-device-panel data-user="<?= (int) $userId ?>">
    <div class="card-head">
        <div>
            <h2>This device</h2>
            <p>What the browser here holds so the app works without a connection.</p>
        </div>
    </div>
    <div class="settings-group">
        <div class="device-tiles">
            <div class="device-tile">
                <span class="device-label">Installed app</span>
                <strong data-device-install>Checking this browser…</strong>
            </div>
            <div class="device-tile">
                <span class="device-label">DIVA answers saved here</span>
                <strong data-device-diva>—</strong>
            </div>
            <div class="device-tile">
                <span class="device-label">Log book changes waiting</span>
                <strong data-device-pending>—</strong>
            </div>
            <div class="device-tile">
                <span class="device-label">Pages cached offline</span>
                <strong data-device-cache>—</strong>
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn-outline btn-sm" type="button" data-install-trigger hidden>Install this app</button>
            <button class="btn btn-quiet btn-sm" type="button" data-device-clear-diva data-confirm="Clear the DIVA answers saved on this device? Your account history is not changed.">Clear saved DIVA answers</button>
            <button class="btn btn-quiet btn-sm" type="button" data-device-clear-shell data-confirm="Clear the pages this browser saved while you browsed? The installed app shell stays, and pages save again as you open them.">Clear browsed pages</button>
            <a class="btn btn-outline btn-sm" href="<?= e(url('install')) ?>">Install guide for a new device</a>
            <button class="btn btn-quiet btn-sm" type="button" data-tour-start>Show the guided tour again</button>
        </div>
        <p class="hint" data-install-help hidden></p>
        <p class="hint" data-device-identity>Signed in as <?= e((string) (Auth::user()['email'] ?? '')) ?> · account <?= (int) $userId ?>. Offline copies are removed when you sign out.</p>
    </div>
</section>
