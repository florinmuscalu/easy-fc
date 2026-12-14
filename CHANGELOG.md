# Changelog

All notable changes to this project are documented here.
The format is based on Keep a Changelog, and this project uses Semantic Versioning (major.minor.patch).

## [2.1.0] - 2026-12-14

### Added
- Decks can be used with the keyboard: Enter or Space flips a card, arrow keys scroll long texts.
- An installable zip with every release.

### Fixed
- Long questions and answers are no longer cut off; they scroll inside the card.
- Long deck titles fit on the start button.

## [2.0.0] - 2026-12-14

### Changed
- **Breaking:** deck files must be inside the uploads folder; URLs and other locations are no longer loaded.
- **Breaking:** scripts and event handlers are removed from card texts.
- Now requires WordPress 4.1 and PHP 5.4.
- Website links point to GitHub.
- Tested up to WordPress 7.2.

### Fixed
- Deck titles, card texts and settings can no longer inject scripts.
- Cards with apostrophes, line breaks or backslashes no longer break the deck.
- A missing or invalid deck file shows a clear error instead of an empty deck.
- No more script errors when a deck is finished, or reset right after a card appears.
- The latest score is kept when the page is closed or the test is repeated.
- The plugin no longer changes list margins on the rest of the site.
- Fewer name clashes with themes and other plugins.
- Browsers load the new script and style files after an update.
