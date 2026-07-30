{{--
    Sitewide lead popup. Appears 5 seconds after the page loads, once per
    visitor per 7 days (localStorage), and never on the checkout or onboarding
    pages — interrupting someone mid-payment costs more than the lead is worth.
--}}
<div class="gcb-popup-overlay" id="gcbPopup" role="dialog" aria-modal="true" aria-labelledby="gcbPopupTitle" hidden>
    <div class="gcb-popup">
        <button type="button" class="gcb-popup-close" id="gcbPopupClose" aria-label="Close">&times;</button>

        <div class="gcb-popup-body">
            <div class="gcb-popup-badge">Free For New Clients</div>
            <h3 id="gcbPopupTitle">Find Out Your <span>Gap To 700</span></h3>
            <p>Get a free credit analysis and see exactly what's holding your score back — no obligation.</p>

            <form id="gcbPopupForm" novalidate>
                <input type="text" name="first_name" id="gcbFirstName" placeholder="First name" required>
                <input type="email" name="email" id="gcbEmail" placeholder="Email address" required>
                <input type="tel" name="phone" id="gcbPhone" placeholder="Phone (optional)">
                <button type="submit" id="gcbPopupSubmit">Get My Free Analysis</button>
                <div class="gcb-popup-err" id="gcbPopupErr"></div>
            </form>

            <button type="button" class="gcb-popup-dismiss" id="gcbPopupDismiss">No thanks, I'll pass</button>
        </div>

        <div class="gcb-popup-done" id="gcbPopupDone" hidden>
            <div class="gcb-popup-tick">✓</div>
            <h3>You're On The List</h3>
            <p>One of our credit specialists will reach out shortly.</p>
        </div>
    </div>
</div>

<style>
    .gcb-popup-overlay {
        position: fixed; inset: 0; z-index: 99999;
        background: rgba(0,0,0,.82); backdrop-filter: blur(6px);
        display: flex; align-items: center; justify-content: center; padding: 20px;
        opacity: 0; transition: opacity .28s ease;
    }

    /* MUST stay. `display: flex` above beats the browser's [hidden] rule, so
       without this the overlay is always laid out full-screen at z-index 99999
       and, though invisible, swallows every click on the page. Higher
       specificity than the rule above, so it wins. */
    .gcb-popup-overlay[hidden] { display: none; }

    .gcb-popup-overlay.gcb-show { opacity: 1; }
    .gcb-popup {
        position: relative; width: 100%; max-width: 430px;
        background: #131313; border: 1px solid #333; border-radius: 18px;
        padding: 38px 32px 30px; box-shadow: 0 30px 80px rgba(0,0,0,.7);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        transform: translateY(18px) scale(.97); transition: transform .28s ease;
    }
    .gcb-popup-overlay.gcb-show .gcb-popup { transform: translateY(0) scale(1); }

    .gcb-popup-close {
        position: absolute; top: 12px; right: 14px; background: none; border: 0;
        color: #777; font-size: 30px; line-height: 1; cursor: pointer; padding: 4px 8px;
        transition: color .15s ease;
    }
    .gcb-popup-close:hover { color: #FFEB3B; }

    .gcb-popup-badge {
        display: inline-block; padding: 5px 13px; border-radius: 20px;
        background: rgba(255,235,59,.12); border: 1px solid rgba(255,235,59,.4);
        color: #FFEB3B; font-size: 10.5px; font-weight: 800;
        text-transform: uppercase; letter-spacing: 1.3px; margin-bottom: 16px;
    }
    .gcb-popup h3 {
        color: #fff; font-size: 27px; font-weight: 900; line-height: 1.2;
        letter-spacing: -0.7px; margin-bottom: 12px;
    }
    .gcb-popup h3 span { color: #FFEB3B; }
    .gcb-popup p { color: #b0b0b0; font-size: 14px; line-height: 1.6; margin-bottom: 22px; }

    .gcb-popup input {
        width: 100%; padding: 13px 15px; margin-bottom: 11px;
        background: #000; border: 1px solid #333; border-radius: 9px;
        color: #fff; font-family: inherit; font-size: 15px; outline: none;
        transition: border-color .15s ease;
    }
    .gcb-popup input::placeholder { color: #666; }
    .gcb-popup input:focus { border-color: #FFEB3B; }

    .gcb-popup #gcbPopupSubmit {
        width: 100%; padding: 15px; margin-top: 6px;
        background: #FFEB3B; color: #000; border: 0; border-radius: 9px;
        font-family: inherit; font-size: 14px; font-weight: 900;
        text-transform: uppercase; letter-spacing: 1px; cursor: pointer;
        transition: background .15s ease;
    }
    .gcb-popup #gcbPopupSubmit:hover { background: #ffe000; }
    .gcb-popup #gcbPopupSubmit:disabled { opacity: .6; cursor: not-allowed; }

    .gcb-popup-err { color: #ff8a85; font-size: 12.5px; font-weight: 600; margin-top: 10px; min-height: 16px; }

    .gcb-popup-dismiss {
        display: block; width: 100%; margin-top: 16px; background: none; border: 0;
        color: #666; font-family: inherit; font-size: 12.5px; cursor: pointer;
        text-decoration: underline; transition: color .15s ease;
    }
    .gcb-popup-dismiss:hover { color: #b0b0b0; }

    .gcb-popup-done { text-align: center; padding: 14px 0; }
    .gcb-popup-tick {
        width: 62px; height: 62px; border-radius: 50%; margin: 0 auto 20px;
        background: rgba(37,211,102,.12); border: 2px solid #25D366;
        color: #25D366; font-size: 29px;
        display: flex; align-items: center; justify-content: center;
    }

    @media (max-width: 480px) {
        .gcb-popup { padding: 32px 22px 24px; }
        .gcb-popup h3 { font-size: 23px; }
    }
</style>

<script>
(function () {
    var KEY      = 'gcb_popup_seen';
    var COOLDOWN = 7 * 24 * 60 * 60 * 1000; // 7 days
    var DELAY    = 5000;

    var overlay = document.getElementById('gcbPopup');
    if (!overlay) return;

    // Already seen recently? Don't nag.
    try {
        var seen = localStorage.getItem(KEY);
        if (seen && (Date.now() - parseInt(seen, 10)) < COOLDOWN) return;
    } catch (e) { /* private mode — just show it */ }

    var form    = document.getElementById('gcbPopupForm');
    var body    = document.querySelector('.gcb-popup-body');
    var done    = document.getElementById('gcbPopupDone');
    var errBox  = document.getElementById('gcbPopupErr');
    var submit  = document.getElementById('gcbPopupSubmit');

    function remember() {
        try { localStorage.setItem(KEY, String(Date.now())); } catch (e) {}
    }

    function open()  { overlay.hidden = false; requestAnimationFrame(function () { overlay.classList.add('gcb-show'); }); }
    function close() {
        overlay.classList.remove('gcb-show');
        setTimeout(function () { overlay.hidden = true; }, 280);
        remember();
    }

    var timer = setTimeout(open, DELAY);

    document.getElementById('gcbPopupClose').addEventListener('click', close);
    document.getElementById('gcbPopupDismiss').addEventListener('click', close);
    overlay.addEventListener('click', function (e) { if (e.target === overlay) close(); });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !overlay.hidden) close();
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        errBox.textContent = '';

        var firstName = document.getElementById('gcbFirstName').value.trim();
        var email     = document.getElementById('gcbEmail').value.trim();

        if (!firstName) { errBox.textContent = 'Please enter your first name.'; return; }
        if (!email || email.indexOf('@') === -1) { errBox.textContent = 'Please enter a valid email address.'; return; }

        submit.disabled = true;
        submit.textContent = 'Sending…';

        var params = new URLSearchParams(window.location.search);
        var payload = new FormData();
        payload.append('_token', @json(csrf_token()));
        payload.append('first_name', firstName);
        payload.append('email', email);
        payload.append('phone', document.getElementById('gcbPhone').value.trim());
        payload.append('source_page', window.location.pathname);
        ['utm_source', 'utm_medium', 'utm_campaign'].forEach(function (k) {
            if (params.get(k)) payload.append(k, params.get(k));
        });

        fetch(@json(route('lead.popup')), {
            method: 'POST',
            body: payload,
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (d.ok) {
                remember();
                body.hidden = true;
                done.hidden = false;
                setTimeout(close, 3200);
            } else {
                errBox.textContent = d.message || 'Something went wrong. Please try again.';
                submit.disabled = false;
                submit.textContent = 'Get My Free Analysis';
            }
        })
        .catch(function () {
            errBox.textContent = 'Could not send. Please check your connection.';
            submit.disabled = false;
            submit.textContent = 'Get My Free Analysis';
        });
    });
})();
</script>
