<?php
namespace Flair\Guide;

return [
	'title'         => 'Metric',
	'group'         => 'facts',
	'summary'       => 'One important number, with a line to explain it.',
	'lede'          => 'A metric makes one number stand out, and says what it means.',
	'when'          => [ 'Use metrics for a few figures that support your story. The number counts up the first time it scrolls into view.' ],
	'examples'      => [
		example( 'A row of metrics', grid( 3, [ flair( 'metric', [ 'number' => '62%', 'qualifier' => 'of visitors come back within a year' ] ), flair( 'metric', [ 'number' => '4,055', 'qualifier' => 'drawings in the collection' ] ), flair( 'metric', [ 'number' => '$1.2M', 'qualifier' => 'raised for the new wing' ] ) ] ) ),
		example( 'With a source, a link and a background color', grid( 2, [
			flair( 'metric', [ 'number' => '60', 'qualifier' => 'days a dismissed alert stays hidden', 'href' => '{{url:alert}}', 'attribution' => 'Source: the alert guide' ] + LIGHT ),
			flair( 'metric', [ 'number' => '2×', 'qualifier' => 'magnification in a zoomer', 'attribution' => 'Source: the zoomer guide' ] + DARK ),
		] ) ),
	],
	'guidelines'    => [ 'Keep the number to about six characters, including its unit.', 'Follow it with a short phrase. It doesn’t need a period.', 'Show two to four metrics in a row. For more than that, use a table.', 'Say where the figure comes from if people might ask.' ],
	'settings'      => settings( 'metric', [
		'href' => [ 'Link', 'In the toolbar. Makes the whole metric a link.' ],
	], [ 'number', 'qualifier', 'target', 'attribution', 'alignment' ] ),
	'how'           => 'Add a metric',
	'steps'         => [ OPEN, add_step( 'Metric' ), 'Type the number, including any symbol, such as `62%` or `4,055`.', 'Type the phrase that explains it.', 'Add a source on the last line if you need one. The line only shows while the block is selected or when it has text.', 'To set several side by side, put them in a Grid or Columns block.', SAVE ],
	'accessibility' => [ 'The number is ordinary text on the page, so it can be read, searched and copied.', 'Make sure the phrase explains the number without help from its surroundings.' ],
	'theme'         => [ 'The size and font of the number. By default it’s three times the size Flair takes as its base.', 'Whether a metric has a box around it. By default it only gets one, with some space inside, when you choose a background color.' ],
	'template'      => 'metric',
	'markup'        => <<<'HTML'
<div class="flair-wrapper flair-metric-wrapper">
	<div class="flair-metric flair-io">
		<em>62%</em>
		<span class="qualifier">…</span>
		<small class="attribution">…</small>
	</div>
</div>
HTML,
	'properties'    => [ '--type__size' => [ '1.1rem', 'The number’s size, which is three times this, and the space below the metric.' ] ],
	'authors'       => [ 'A linked metric’s wrapper is an `a` with the class `is-linked`.', 'Style the number with `.flair-metric > em`. Italics inside the number are an `em` too.', 'Keep `flair-io` if you copy the template. The count waits for it.' ],
	'css'           => ".flair-metric > em {\n\tfont-family: var( --wp--preset--font-family--your-heading-font );\n}",
	'related'       => [ '[[milestone]] for dates', '[[card]] if the link matters more than the number' ],
];
