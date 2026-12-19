# How the WordPress version of Underglow was built

This is the plain-language version, for anyone who asks "how did you make this, and can I edit it myself?" Each part says what it is, how I built it, and how you can check it yourself.

Underglow is a concept. The clinic, prices and booking are made up. Nothing here claims real clients, real bookings or real results.

- Live site: https://underglow-wp.johnmacaday.com
- The same design built with Next.js: https://underglow.johnmacaday.com
- Design and case study: https://johnmacaday.com/work/underglow/

---

## The short version

I built Underglow twice from the same Figma design. This version runs on WordPress with the free version of Elementor, the drag-and-drop page builder most clinics and agencies already know.

The point of this version is that the clinic owns it. Staff can change a price, rewrite a heading or move a section around in Elementor, without a developer and without breaking the design.

It looks and behaves the same as the Next.js version. I checked that by taking full-page screenshots of both at desktop and phone sizes. They are the same height to the pixel, and less than a fifth of a percent of the pixels differ, mostly from how text edges are smoothed.

It runs on Hostinger, on a subdomain of my site.

---

## 1. The page builder setup

**What it is.** The home page is built in Elementor, section by section: the hero, the treatment finder, the price list, the first visit steps, the "what we won't do" list and the booking form.

**How I made it.** I used Elementor's normal building blocks (containers, headings, text and buttons) for everything a clinic would want to edit. Each section is named in Elementor's Structure panel, such as "Hero" or "Prices", so it's easy to find.

The parts that need to behave in a special way, like the skin illustration and the booking calendar, are custom Elementor widgets I wrote. They sit in their own "Underglow" group in the Elementor panel, and you drag them in like any other widget.

**Why free Elementor.** Elementor Pro costs money every year, for every site. Everything this site needs is in the free version plus my own widgets, so there's no yearly license to renew.

**How to check it.** Log in, open the home page with Elementor and click on any heading. You can change the text right there.

## 2. The custom widgets

There are five:

- **Skin hero:** the layered skin illustration with the probe and labels. You can rename the labels.
- **Treatment finder:** pick a concern and see the matching treatment. The question, button and note text are editable.
- **Prices:** the price list, grouped by skin layer.
- **First visit steps:** up to four steps with a time, title and description.
- **Booking:** the calendar and time picker. The month, days, times and all the wording are editable.

**How I made it.** Each widget is a small piece of PHP that Elementor loads, plus a little JavaScript for the finder and the booking form. The illustration is the same set of drawings as the Next.js version, saved as SVG files so it stays sharp on any screen.

The finder and booking form use real form controls (radio buttons), so they work with a mouse, a finger, the keyboard and screen readers. After you book, keyboard focus moves to the confirmation, so a screen reader user hears that it worked.

**How to check it.** Use only Tab and the arrow keys on the finder and the booking form. Every option works, and you can always see where you are.

## 3. Treatments and prices

**What it is.** In wp-admin there's a "Treatments" menu. Each treatment has a name, a skin layer, the time it takes and a price, with a "from" option for prices that vary.

**How I made it.** Treatments are their own content type in WordPress, not text typed into a page. The fields come from Advanced Custom Fields, a free plugin that's on millions of WordPress sites.

That means the price lives in one place. The finder and the price list both read it, so they can't disagree. Change a price once and it changes everywhere on the site.

**How to check it.** Edit a treatment's price, press Update and reload the home page. The new price shows in the price list and, if that treatment is in the finder, there too.

## 4. The design system

**What it is.** The colors, fonts, spacing and buttons from the Figma style guide.

**How I made it.** The styles are written with Tailwind CSS, using the same color and spacing values as the Next.js version. They compile into one small stylesheet that the theme loads after Elementor's own styles, so the design wins wherever they overlap.

Buttons have 11px of padding top and bottom and 28px on the sides, as in the style guide. I checked that on the live site, on every button.

The two fonts are stored on the site itself instead of being loaded from Google. That's faster, and it means no visitor data goes to a third party just to show text.

I turned off Elementor's own color and font presets, so nobody can accidentally pull the site off-brand with a default color.

## 5. The theme

**What it is.** The header, footer and everything around the Elementor content.

**How I made it.** A small custom theme, not a big multipurpose theme with hundreds of options. It does a few things:

- the header, menu and footer
- the demo banner at the top
- loading the fonts and the stylesheet
- telling search engines not to index this concept site

It also removes WordPress extras the site doesn't use, like emoji scripts and block editor styles, so there's less to download.

## 6. Setting it up and deploying it

**What it is.** How the site got from my computer onto Hostinger.

**How I made it.** I built and tested everything first on a copy of WordPress on my own machine, with the same versions of WordPress, Elementor and Advanced Custom Fields as the live site.

On Hostinger I created the site, installed Elementor and Advanced Custom Fields, then uploaded the theme and plugin. The first time the site loads, a one-time setup adds the six treatments, builds the home page in Elementor, creates the menu and sets the site settings. If the setup ever fails part way, it tries again on the next visit instead of leaving a half-built site.

I tested that first visit on a fresh copy of WordPress before running it live, because that's the step you can't easily undo.

**How to check it.** Everything in the repository is the real code that runs on the site.

## 7. Connection to the Next.js version

**What it is.** The Next.js version of Underglow can read its treatments and prices from this WordPress site.

**How I made it.** WordPress shares the treatments at a public address in a structured format (`/wp-json/wp/v2/treatments`). The Next.js site reads them when it builds.

When a treatment is saved, WordPress waits 30 seconds and then asks GitHub to rebuild the Next.js site. If someone saves five treatments in a row, it starts one rebuild, not five. The GitHub key for this is stored in WordPress settings and is never shown on screen again after it's saved.

This means a clinic could keep the fast Next.js site for visitors and still edit everything in a familiar WordPress dashboard.

**How to check it.** Open https://underglow-wp.johnmacaday.com/wp-json/wp/v2/treatments in a browser. You'll see the treatments as data.

---

## Speed

Google PageSpeed Insights on the live site, 19 December 2026:

| | Phone | Desktop |
| --- | --- | --- |
| Performance | 100 | 99 |
| Accessibility | 100 | 100 |
| Best practices | 100 | 100 |
| SEO | 66 | 66 |
| First content on screen | 1.2 s | 0.3 s |
| Largest content on screen | 1.2 s | 0.3 s |
| Blocking time | 0 ms | 0 ms |
| Layout shift | 0 | 0 |

The SEO score is lower on purpose. The site tells search engines not to index it, because it's a concept and not a real clinic. That one check is the only SEO item that fails.

WordPress and Elementor usually make a site slower than a hand-built one. This version scores about the same as the Next.js version because it loads only what the page uses: a small custom theme, fonts stored on the site and no extra plugins on the page.

## What I tested

On the live site:

- the page matches the Next.js version at desktop (1440 pixels wide) and phone (390 pixels wide) sizes
- clicking "Lost volume" in the finder shows hyaluronic acid filler, at the fat layer
- the arrow keys move between finder options
- picking Friday at 3:00 PM changes the button to "Book Friday at 3:00 PM", and booking moves focus to the confirmation
- every button has the style guide's padding
- no JavaScript errors in the browser
- search engines are told not to index the site, both in the page and in the server's response
- the treatment data has the exact shape the Next.js site expects

On my test copy of WordPress, Elementor's editor loads the page and all five widgets with no errors.

## What it doesn't do

- The booking form is a demo. It doesn't send anything or reserve a time. A real clinic would connect it to their booking system.
- It doesn't use Elementor Pro features like popups or theme builder templates. The header and footer are part of the theme instead.
- Hostinger installs a few of its own plugins on new WordPress sites. They're turned off, so they add nothing to the page.
