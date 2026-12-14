# Easy Flashcards

A WordPress plugin that adds flashcard decks to posts and pages. Write the cards in a small text file, upload it, and add one shortcode.

Version 2.1.0 · WordPress 4.1 or newer (tested up to 7.2) · PHP 5.4 or newer · [MIT License](LICENSE)

## Screenshots

The first two come from a site with Romanian button texts and a dark theme.

**Front of a card**

![Front of a card](easy-fc/assets/screenshot-1.jpg)

**Back of a card**

![Back of a card with the Correct, Wrong and Reset buttons](easy-fc/assets/screenshot-2.jpg)

**Start button with the latest score**

![Start button showing the deck title, the number of questions and the latest score](easy-fc/assets/screenshot-3.jpg)

**Result at the end of a deck**

![Result screen offering to repeat the wrong answers](easy-fc/assets/screenshot-4.jpg)

**Settings page**

![Settings page with the texts and text sizes](easy-fc/assets/screenshot-5.jpg)

## Features

- Cards flip on click or tap, or with Enter and Space.
- Works from the keyboard: Tab moves between the card and the buttons, arrow keys scroll a long text.
- Long texts scroll inside the card, also on phones.
- Cards are shuffled on every start.
- Mark each answer as correct or wrong, then repeat only the wrong ones.
- The latest score of each deck is remembered in the visitor's browser for 30 days.
- Several decks can be on the same page.
- All button and message texts can be changed, so the plugin works in any language.
- Card texts may contain HTML, such as images, lists and line breaks.

## Installation

1. Download `easy-fc-2.1.0.zip` from the [latest release](https://github.com/florinmuscalu/easy-fc/releases/latest). Do not use the "Source code" files, their folder layout does not install.
2. In the WordPress admin, open Plugins > Add New > Upload Plugin and choose the zip.
3. Activate **Easy Flashcards**.

## Usage

### 1. Write a deck

A deck is a text file in JSON format. Each card needs a question `q` and an answer `a`:

```json
{
  "q1": { "q": "2 to the 10th?", "a": "1024" },
  "q2": { "q": "Value of PI?",   "a": "3.14" }
}
```

Optional settings for a single card:

| Key | Meaning | Default |
| --- | --- | --- |
| `font_front` | Text size of the question, in pixels | From the settings page (32) |
| `font_back` | Text size of the answer, in pixels | From the settings page (32) |
| `height` | Height of the card, in pixels | 200 |

```json
{
  "q1": { "q": "むずかしい", "a": "muzukashii<br>difficult", "font_back": 24, "height": 300 }
}
```

### 2. Upload it

Upload the file through the Media Library (use the `.txt` extension) or by FTP. It must be inside `wp-content/uploads`. Files outside that folder, and URLs, are not loaded.

### 3. Add the shortcode

```text
[easyfc title="General Knowledge" file="wp-content/uploads/2026/12/general.txt"/]
```

| Attribute | Meaning |
| --- | --- |
| `file` | Path of the deck file, starting from the WordPress folder |
| `title` | Name shown on the deck. The score is remembered by this name, so give each deck its own |

If the file is missing or not a valid deck, the page shows an error that says why.

## Settings

The **Easy Flashcards** menu in the WordPress admin changes:

- the button texts: Correct, Wrong, Reset, Yes, No;
- the counter below the card and the messages at the end of a deck;
- the "Latest try" line on the start button;
- the default text size of questions and answers.

To change colors or layout, edit `easyfc.css`. An update replaces that file, so keep a copy of your changes.

## Security

- Deck titles and settings are escaped before they reach the page.
- Card texts go through the WordPress post filter: basic HTML stays, scripts and event handlers are removed.
- Only files inside the uploads folder are read.

## Upgrading from 1.x

- Move every deck file into `wp-content/uploads` and update its `file=` path if needed.
- Scripts and event handlers inside card texts no longer work.

## Changes

See [CHANGELOG.md](CHANGELOG.md).

## License

[MIT](LICENSE). Copyright (c) 2020 Florin Muscalu.
