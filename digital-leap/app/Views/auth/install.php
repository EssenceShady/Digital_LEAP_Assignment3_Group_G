<?php
/** @var string $title */
/** @var string $address */
/** @var bool $secure */
/** @var string $platform */
/** @var string $qr */
use Leap\Core\Auth;

$signedIn = Auth::check();
$platforms = [
    'android' => 'Android',
    'ios' => 'iPhone / iPad',
    'desktop' => 'Computer',
    'firefox' => 'Firefox',
];
if (!isset($platforms[$platform])) {
    $platform = 'android';
}
?>
<header class="home-nav">
    <a class="home-brand" href="<?= e(url('')) ?>">
        <img src="<?= e(asset('img/leap-wordmark-gold.png')) ?>" alt="LEAP — Limkokwing Entrepreneurship Acceleration Platform, Sierra Leone">
        <span>Digital LEAP<small>Internship management</small></span>
    </a>
    <div class="home-actions">
        <a class="btn btn-ghost-light" href="<?= e(url('')) ?>">Back to home</a>
        <?php if ($signedIn): ?>
            <a class="btn btn-lime" href="<?= e(url('dashboard')) ?>">My dashboard</a>
        <?php else: ?>
            <a class="btn btn-lime" href="<?= e(url('login')) ?>">Sign in</a>
        <?php endif; ?>
    </div>
</header>

<section class="install-intro">
    <div class="install-intro-copy">
        <p class="home-kicker"><span class="home-kicker-dot" aria-hidden="true"></span>Get started in two minutes</p>
        <h1>Put Digital LEAP on your phone.</h1>
        <p class="install-lead">The system installs like an app and keeps working when the network does not. A student on a placement site can log the day, and the entry is waiting the moment the signal returns. This page shows the steps for the device you are holding and nothing else.</p>
        <p class="install-need"><strong>You need</strong> the browser that came with the phone, the address below, and a phone that can reach this machine.</p>
    </div>
    <p class="install-flag" data-install-state="<?= $secure ? 'secure' : 'insecure' ?>">
        <span data-install-state-text><?= $secure
            ? 'A browser here counts this address as secure, so the direct install button is available.'
            : 'This address is plain http, and phones hide the install button on http. The manual steps below still work.' ?></span>
    </p>
</section>

<section class="install-step" id="address" data-install-block="address">
    <div class="install-step-head">
        <span class="install-num" aria-hidden="true">1</span>
        <div>
            <h2>Get the address onto the phone</h2>
            <p>Scan the code with the phone's camera, or copy the address and paste it into a message to yourself.</p>
        </div>
    </div>
    <div class="install-address">
        <figure class="install-qr">
            <?php if ($qr !== ''): ?>
                <?= $qr ?>
            <?php else: ?>
                <p class="hint">The address is longer than this page can draw as a code. Copy it instead.</p>
            <?php endif; ?>
            <figcaption>Point a camera here</figcaption>
        </figure>
        <div class="install-address-side">
            <p class="install-eyebrow">This deployment</p>
            <p class="install-url" data-install-url><?= e($address) ?></p>
            <div class="install-address-actions">
                <button type="button" class="btn btn-lime btn-sm" data-install-copy>Copy address</button>
                <a class="btn btn-ghost-light btn-sm" href="<?= e($address) ?>">Open it here</a>
            </div>
            <p class="hint" data-install-copy-help hidden>Copy the address by hand, it is selected for you.</p>
            <ul class="install-rules">
                <li>On the same network as the machine: any address works.</li>
                <li>On mobile data: only an internet-facing address, such as the GitHub Codespaces one, reaches the system.</li>
                <li>The sign-in page opens. The demo accounts are listed there.</li>
            </ul>
        </div>
    </div>
</section>

<section class="install-step" id="device" data-install-block="device">
    <div class="install-step-head">
        <span class="install-num" aria-hidden="true">2</span>
        <div>
            <h2>Follow the steps for this device</h2>
            <p>The page picked one from your browser. Pick another if you are reading this for somebody else.</p>
        </div>
    </div>
    <div class="install-tabs" role="tablist" aria-label="Device">
        <?php foreach ($platforms as $key => $label): ?>
            <button type="button" role="tab" class="install-tab" data-install-tab="<?= e($key) ?>"
                    id="install-tab-<?= e($key) ?>" aria-controls="install-panel-<?= e($key) ?>"
                    aria-selected="<?= $key === $platform ? 'true' : 'false' ?>"
                    <?= $key === $platform ? '' : 'tabindex="-1"' ?>><?= e($label) ?></button>
        <?php endforeach; ?>
    </div>

    <div class="install-panel<?= $platform === 'android' ? ' is-on' : '' ?>" id="install-panel-android"
         role="tabpanel" aria-labelledby="install-tab-android" <?= $platform === 'android' ? '' : 'hidden' ?>>
        <ol class="install-list">
            <li>Open the address above in <strong>Chrome</strong>. Edge works the same way.</li>
            <li>Sign in, so the app starts on your own workspace.</li>
            <li>Tap <span class="install-key">⋮</span> in the top right and choose <strong>Add to Home screen</strong>. Where the browser offers it, <strong>Install app</strong> appears in the same menu instead — that one is the better choice.</li>
            <li>Confirm <strong>Add</strong>. The Digital LEAP icon lands on your home screen.</li>
        </ol>
        <div class="install-cta">
            <button type="button" class="btn btn-lime" data-install-now hidden>Install now</button>
            <p class="hint" data-install-note>Chrome offers the one-tap button once the page is signed in and the address is https.</p>
        </div>
    </div>

    <div class="install-panel<?= $platform === 'ios' ? ' is-on' : '' ?>" id="install-panel-ios"
         role="tabpanel" aria-labelledby="install-tab-ios" <?= $platform === 'ios' ? '' : 'hidden' ?>>
        <ol class="install-list">
            <li>Open the address above in <strong>Safari</strong>. Chrome on iPhone cannot install apps; only Safari can.</li>
            <li>Sign in, so the app starts on your own workspace.</li>
            <li>Tap the <span class="install-key">Share</span> button — the square with the arrow pointing up, next to the address bar.</li>
            <li>Scroll down and tap <strong>Add to Home Screen</strong>, then <strong>Add</strong>.</li>
        </ol>
        <p class="install-aside">iOS needs 16.4 or later before a home-screen icon keeps working offline. On iOS, the app opens full screen with no address bar — that is how you know it installed.</p>
    </div>

    <div class="install-panel<?= $platform === 'desktop' ? ' is-on' : '' ?>" id="install-panel-desktop"
         role="tabpanel" aria-labelledby="install-tab-desktop" <?= $platform === 'desktop' ? '' : 'hidden' ?>>
        <ol class="install-list">
            <li>Open the address in <strong>Chrome</strong> or <strong>Edge</strong> and sign in.</li>
            <li>Click the <strong>Install</strong> icon at the right end of the address bar. No icon: use <span class="install-key">⋮</span> → <strong>Apps</strong> → <strong>Install this site as an app</strong>.</li>
            <li>Confirm <strong>Install</strong>. Digital LEAP opens in its own window and gets a taskbar icon.</li>
        </ol>
        <div class="install-cta">
            <button type="button" class="btn btn-lime" data-install-now hidden>Install now</button>
            <p class="hint" data-install-note>The button appears when this browser is ready to install without a menu.</p>
        </div>
    </div>

    <div class="install-panel<?= $platform === 'firefox' ? ' is-on' : '' ?>" id="install-panel-firefox"
         role="tabpanel" aria-labelledby="install-tab-firefox" <?= $platform === 'firefox' ? '' : 'hidden' ?>>
        <ol class="install-list">
            <li>Open the address in <strong>Firefox</strong> and sign in.</li>
            <li>Android: tap <span class="install-key">⋮</span> → <strong>Install</strong>, or <strong>Add to Home screen</strong> on older builds.</li>
            <li>Computer: the address bar shows no install icon in Firefox. Use <strong>Bookmarks</strong> → <strong>Bookmark This Page</strong> and keep the tab, or open the address in Chrome or Edge to install it.</li>
        </ol>
        <p class="install-aside">Everything else works in Firefox: the log book, the offline copy of pages you have opened, and DIVA. Only the home-screen icon depends on the browser.</p>
    </div>
</section>

<section class="install-step" id="check" data-install-block="check">
    <div class="install-step-head">
        <span class="install-num" aria-hidden="true">3</span>
        <div>
            <h2>Check it really works offline</h2>
            <p>Thirty seconds, and it is the test that matters on a placement site with no signal.</p>
        </div>
    </div>
    <ol class="install-list install-list--check">
        <li>Open the app from the home-screen icon and sign in once.</li>
        <li>Turn on <strong>airplane mode</strong>, or switch the Wi-Fi and mobile data off.</li>
        <li>Reopen the app. The workspace is still there, and a badge on the sync strip tells you the copy is the saved one.</li>
        <li>Add a log book day and press <strong>Save draft</strong>. The entry waits on the phone.</li>
        <li>Switch the network back on. <strong>Send pending</strong> clears the queue, or it happens on its own.</li>
    </ol>
</section>

<section class="install-step install-trouble" id="trouble">
    <div class="install-step-head">
        <span class="install-num" aria-hidden="true">4</span>
        <div>
            <h2>If something does not behave</h2>
            <p>Every one of these has been seen on the demo machines.</p>
        </div>
    </div>
    <dl class="install-faq">
        <div>
            <dt>The phone cannot load the address</dt>
            <dd>The phone and the machine must reach each other. On a campus network the machines are often isolated from phones — use the Codespaces address instead, or share the machine's connection from a hotspot.</dd>
        </div>
        <div>
            <dt>There is no install button on Android</dt>
            <dd>Plain http is the reason. Chrome only installs from https, apart from localhost. The <strong>Add to Home screen</strong> shortcut still exists in the menu; it opens the page in a tab rather than as an app.</dd>
        </div>
        <div>
            <dt>iPhone shows nothing in the share sheet</dt>
            <dd>Use Safari, not Chrome. If <strong>Add to Home Screen</strong> is missing, update iOS — then the option returns.</dd>
        </div>
        <div>
            <dt>The app opens in a browser window</dt>
            <dd>That icon is a bookmark shortcut, not the installed app. Remove it and repeat the steps; the installed version has no address bar.</dd>
        </div>
        <div>
            <dt>Old data appears after signing out</dt>
            <dd>Signing out clears the saved pages on that device. If somebody else uses the phone, sign out before handing it over.</dd>
        </div>
        <div>
            <dt>Changes are stuck in the queue</dt>
            <dd>Open <strong>Settings → This device</strong> to see what is waiting. The queue survives a closed app; only clearing browser data loses it.</dd>
        </div>
    </dl>
</section>

<section class="install-close">
    <div>
        <h2>Ready when you are</h2>
        <p>One sign-in opens the workspace your role is allowed to see — on the phone, on the laptop, and without a connection.</p>
    </div>
    <div class="install-close-actions">
        <a class="btn btn-lime" href="<?= e(url($signedIn ? 'dashboard' : 'login')) ?>"><?= $signedIn ? 'Back to my dashboard' : 'Open the demo sign-in' ?></a>
        <?php if (!$signedIn): ?>
            <a class="btn btn-ghost-light" href="<?= e(url('register')) ?>">Create a student account</a>
        <?php endif; ?>
    </div>
</section>
