<p align="center">
  <img src="docs/screenshots/desktop.png" alt="Streamheading home page" width="100%">
</p>

<h1 align="center">Streamheading</h1>

<p align="center">Twitch promotion service</p>

<p align="center">
  <a href="#pages">Pages</a> ·
  <a href="#run-locally">Run locally</a>
</p>

<p align="center">
  <img src="https://skillicons.dev/icons?i=html,css,js,php" alt="Stack">
</p>

## About

Site for Streamheading, a Twitch promotion service: landing page, sign in, a control panel for viewers and chat bots, and a contact form.

Site language: English.

## Pages

| Page | File |
|---|---|
| Home | `index.html` |
| Sign in / sign up | `login.html`, `register.html` |
| Panel | `panel/index.html` |
| Viewers, bot, chat bot | `panel/views.html`, `panel/bot.html`, `panel/chat-bot.html` |
| Contacts | `contacts.html` |
| Contact form | `php/send.php`, `php/thanks.html` |

## Project structure

```text
css/      stylesheets
fonts/    fonts
img/      images and icons
js/       scripts
panel/    user control panel
php/      contact form handler
success/  confirmation page
```

## Run locally

```sh
git clone https://github.com/itsheaven-dev/twitch-boost.git
```

Static site, no build step. Clone the repository and open `index.html` in a browser.

---

Made by [Heaven](https://github.com/itsheaven-dev).
