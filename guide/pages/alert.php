<?php
namespace Flair\Guide;

return [
	'title'         => 'Alert',
	'group'         => 'apart',
	'summary'       => 'A short, timely notice that people should see first.',
	'lede'          => 'An alert is a short, timely notice, such as a closure, a deadline or a change of plan.',
	'when'          => [ 'Use one when people need to know something before they do anything else on the page. If the message will still be true in a few months, it’s ordinary content. Put it in the page or in a [[boxout|boxout]].' ],
	'examples'      => [
		example( 'Standard', flair( 'alert', [], [ p( '**Holiday hours.** The office is closed from December 24 to January 1.' ) ] ) ),
		example( 'Dismissible, with a background color', flair( 'alert', [ 'dismissible' => true, 'alertId' => 'flair-guide-example' ] + DARK, [ p( '**Deadline.** Applications close at 5 p.m. on Friday.' ) ] ), 'Try the close button. This alert won’t come back in your browser for 60 days, which is how a real one behaves.' ),
	],
	'guidelines'    => [
		'Use one alert per page. If two messages both matter, make one of them a boxout.',
		'Keep it to a sentence or two, with one link at most.',
		'Only make an alert dismissible if it’s fine for someone not to see it again for 60 days.',
		'For new news, insert a new alert. If you edit or duplicate a dismissible one, people who dismissed the original won’t see it.',
	],
	'settings'      => settings( 'alert', [
		'dismissible' => [ 'Dismissible', 'Adds a close button. After someone closes the alert, their browser hides it for 60 days.' ],
	], [ 'alertId' ] ),
	'how'           => 'Add an alert',
	'steps'         => [ OPEN, add_step( 'Alert' ), 'Type the message. An alert can hold several blocks, such as a heading and a paragraph.', 'In the block settings, turn on **Dismissible** if people should be able to close it.', 'If the text looks indented in a wide alert, open **Layout** and turn off **Inner blocks use content width**.', SAVE ],
	'how_note'      => 'If a dismissed alert keeps coming back, the site’s page cache is probably serving a saved copy of the page. Ask whoever manages your hosting to exclude cookies that begin with `flair_alert_dismissed_`.',
	'accessibility' => [
		'Screen readers come to an alert in page order and don’t announce it on their own. Place it near the top of the page.',
		'Say what the alert is about in words. Color alone doesn’t tell everyone that it’s urgent.',
		'The close button is labeled “Dismiss” for screen readers.',
	],
	'theme'         => [
		'The background. By default it’s a pale tint of the theme’s main color.',
		'The space inside, which follows the theme’s block spacing.',
		'Any extra styles, such as one for quiet or urgent notices. If your theme has them, they’re under **Styles** in the block settings.',
	],
	'template'      => 'alert',
	'markup'        => <<<'HTML'
<div class="flair-alert-wrapper is-dismissible">
	<div class="flair-alert">…inner blocks…</div>
	<button class="flair-alert-close">…</button>
</div>
HTML,
	'properties'    => [ '--flair-color-primary' => [ 'var(--wp--preset--color--contrast, #000)', 'The background, mixed down to a 10% tint. Boxouts use it too.' ] ],
	'authors'       => [ 'The color sits on the wrapper, and so does the padding.', 'If you copy the template, keep `data-flair-alert-cookie` and `data-flair-alert-days` on the wrapper. The close button needs them.' ],
	'related'       => [ '[[boxout]] for related information that isn’t urgent', '[[modal]] for details that open when someone asks for them' ],
];
