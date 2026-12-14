=== Easy Flashcards ===
Contributors: florinmuscalu
Tags: flashcards
Requires at least: 4.1
Requires PHP: 5.4
Tested up to: 7.2
Stable tag: 2.1.0
License: MIT License
License URI: http://opensource.org/licenses/MIT

Easy fc allows you to easily create and integrate flashcards in your page.

== Description ==
Create a txt file containing the flashcards you wish to integrate. Example:

genk.txt:
	{
	"q1":{"q":"2 to the 10th?", "a":"1024"},
	"q2":{"q":"Value of PI?",   "a":"3.14"}
	}
	
Upload the file to your website, inside the uploads folder (wp-content/uploads). Files outside it, and URLs, are not loaded.
Card texts may contain HTML; scripts are removed.
Then, in the page, add the flashcard:

[easyfc title="General Knowledge" file="wp-content/uploads/2020/12/genk.txt"/]

And that's it. If you want to customize the look, modify easyfc.css.

== Screenshots ==

1. Front of the card
2. Back of the card
3. Start button with the latest score
4. Result at the end of a deck
5. Settings page

== Changelog ==

= 2.1.0 =
Keyboard support. Long texts scroll inside the card instead of being cut off.

= 2.0.0 =
Deck files must be inside the uploads folder. Fixes script injection and crashes.

= 1.0.0 =
Initial upload

== Frequently Asked Questions ==
N/A

== Upgrade Notice ==
N/A