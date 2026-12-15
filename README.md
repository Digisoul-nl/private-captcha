# Private Captcha

> Protect your form using private captcha

## How to Install

You can install this addon via Composer:

``` bash
composer require digisoul/private-captcha
```

if you want to customize the .env variable names you can publish the config file:

``` bash
php please vendor:publish --tag=private-captcha-config
```
otherwise update your .env to include the following values:

```
PRIVATECAPTCHA_KEY=
PRIVATECAPTCHA_SITEKEY=
```

## How to Use



add the {{ captcha:script }} in the head

add the {{ captcha }} tag in your form

add a display parameter if needed:

- `{{ captcha }}` and `{{ captcha display="widget" }}` render a visible
  checkbox that the visitor must tick before a solution is computed. That
  makes an automated submission more expensive than a fully automatic widget,
  at the cost of an extra click. The injected script blocks submission and
  scrolls the widget into view until the visitor ticks it, and then waits for
  the solution before posting.
- `{{ captcha display="hidden" }}` renders an invisible widget that solves
  itself in the background. The injected script holds the form submission
  until the captcha solution has been computed before posting.

`display="popup"` is passed through to the widget but is not covered by the
injected script beyond the hidden-widget handling, and is untested here.

### Forms without a captcha

Once the addon is installed, **every** Statamic form needs a solved captcha:
submissions without one are rejected, also for forms that do not contain the
`{{ captcha }}` tag. Publish the config file and list the handles of the forms
that should be accepted without a captcha:

```php
'except' => [
    'newsletter',
],
```

The validation error uses the key `captcha`, so show that one in your template
if you only display errors per field.

### Forms submitted with JavaScript

The injected script holds the submission before your own `submit` handlers run,
so forms that are sent with Alpine or `fetch` work as well. A solution is valid
for one request. If you post to the form's `action`, the next submit asks for a
new one automatically. If you post somewhere else, reset the widget after the
response:

```js
form.querySelector('.private-captcha').privateCaptchaWidget?.reset();
```

The script cannot tell why the server refused a request, so a visitor who
corrects a field error in such a form is asked to tick the box again. Disable
the submit button while a request is running: a second click in the meantime
would send the same solution twice.

When you add a form to the page yourself after it has loaded, call
`window.privateCaptcha.setup()` to render its widget. Forms in a Statamic
`nocache` region are picked up automatically.

### Translations

The addon ships no translations. Add these strings to your language files, for
example `lang/nl.json`:

- `Invalid Captcha.`
- `Please confirm you are not a robot.`
- `Verification is unavailable right now. Please reload the page and try again.`

### Customizing the views

``` bash
php please vendor:publish --tag=private-captcha-views
```

The views end up in `resources/views/vendor/privateCaptcha`.
