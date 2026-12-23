<?php
namespace Flair\Guide;

return [
	'title'         => 'Sidler',
	'group'         => 'motion',
	'summary'       => 'Giant type that slides sideways as people scroll.',
	'lede'          => 'A sidler is a line of giant type that slides sideways as the page scrolls.',
	'when'          => [ 'Use one as decoration between major parts of a page. The line is nearly always partly off the screen, so treat it as texture and assume that nobody will read it.' ],
	'examples'      => [ example( 'Two sidlers', group( [ flair( 'sidler', [ 'content' => 'scroll · scroll · scroll · scroll' ] ), flair( 'sidler', [ 'content' => 'sideways · sideways · sideways' ] ) ], [ 'align' => 'full', 'layout' => [ 'type' => 'default' ] ] ) ) ],
	'guidelines'    => [ 'Use one or two words, repeated.', 'Use one sidler per page, or two directly after each other. The second slides the other way.', 'Never put information in a sidler that isn’t somewhere else on the page.', 'Put it in a full-width Group so that it reaches both edges of the screen.' ],
	'settings'      => settings( 'sidler', [], [ 'content' ] ),
	'how'           => 'Add a sidler',
	'steps'         => [ 'Add a Group block where the sidler should go, and set its alignment to **Full width**.', 'Inside the group, select the **+** button and choose **Sidler** from the Flair group, or type `/sidler` on an empty line.', 'Type the word or words, then repeat them a few times.', SAVE . ' The line only moves on the page itself, not in the editor.' ],
	'accessibility' => [ 'Screen readers read the text once, including every repeat, so keep it short.', 'The movement follows the person’s own scrolling and stops when they stop.' ],
	'theme'         => [ 'The font and color, which follow the page’s text by default.', 'Whether full-width blocks are available. Without them, a sidler can’t line up with the edges of the screen.' ],
	'template'      => 'sidler',
	'markup'        => <<<'HTML'
<div class="sidler flair-io">
	<div class="line">…</div>
</div>
HTML,
	'authors'       => [ 'The text is 40% of the screen’s height. Change the size on `.sidler .line`.', 'The line moves with `transform`, so leave that property alone on `.line`.', 'Every second sidler in the same parent slides the other way. Add the class `rtl` to choose the direction yourself.' ],
	'css'           => ".sidler .line {\n\tfont-size: 20vh;\n\tfont-weight: 800;\n}",
	'related'       => [ '[[kinetic]] for moving text that people should read', '[[fixie]] for a stronger break between sections' ],
];
