<?php
namespace Flair\Guide;

return [
	'title'         => 'Kinetic',
	'group'         => 'motion',
	'summary'       => 'A sentence that arrives one word at a time.',
	'lede'          => 'Kinetic brings in a sentence one word at a time.',
	'when'          => [ 'Use it for one line that deserves a pause, such as an opening statement. It plays once, the first time the text scrolls into view. You turn it on with a CSS class.' ],
	'examples'      => [ example( 'On a heading', h( 'Good design is quiet. It lets you get on with your day.', 4, [ 'className' => 'kinetic', 'fontSize' => 'x-large' ] ), 'Reload the page to see it again.' ) ],
	'guidelines'    => [ 'Use it once per page.', 'Keep it to a sentence or two. People have to wait for every word.', 'Use it on headings and paragraphs with plain text. Links and formatting can end up split across words.', 'Don’t use it on anything people need quickly, such as a price or an address.' ],
	'how'           => 'Add kinetic text',
	'steps'         => [ 'Select a Heading or Paragraph block.', 'In the block settings, open **Advanced**.', 'Under **Additional CSS class(es)**, type `kinetic`.', SAVE . ' The animation doesn’t play in the editor.' ],
	'accessibility' => [ 'Until a word appears, it’s hidden from screen readers too. That’s another reason to keep the text short.', 'The words appear one at a time even for people who’ve asked their device to reduce motion.' ],
	'theme'         => [ 'Nothing about the animation. The text keeps its usual font, size and color.' ],
	'markup'        => '<h2 class="kinetic"><span class="visible">Good</span> …</h2>',
	'runtime'       => [ 'visible' ],
	'authors'       => [ 'JavaScript wraps each word in a `span` and adds `visible` when it’s that word’s turn. The last word of a sentence also gets `period`.', 'The animations are named `pop`, for most words, and `bob`, for the end of a sentence.' ],
	'css'           => ".kinetic span.visible {\n\tanimation-duration: .3s;\n}",
	'related'       => [ '[[entrance-animation]] for bringing in a whole block at once', '[[sidler]] for giant type that’s only decoration' ],
];
