{{--
    Spam traps. Include inside every public form, before the submit button.

    The honeypot is hidden from sight AND from screen readers, and is taken out
    of the tab order, so no real person can reach it. Bots fill every input they
    find in the markup, which makes a value here a near-certain bot.

    The timestamp is encrypted, so it cannot be back-dated to defeat the
    minimum-time check.
--}}
<div style="position:absolute!important;left:-9999px!important;top:auto!important;width:1px!important;height:1px!important;overflow:hidden!important;"
     aria-hidden="true">
    <label for="{{ \App\Http\Middleware\SpamGuard::HONEYPOT }}">Leave this field empty</label>
    <input type="text"
           id="{{ \App\Http\Middleware\SpamGuard::HONEYPOT }}"
           name="{{ \App\Http\Middleware\SpamGuard::HONEYPOT }}"
           value=""
           tabindex="-1"
           autocomplete="off">
</div>

<input type="hidden"
       name="{{ \App\Http\Middleware\SpamGuard::TIMESTAMP }}"
       value="{{ Crypt::encryptString((string) time()) }}">
