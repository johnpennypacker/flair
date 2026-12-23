<?php
namespace Flair\Guide;

return [
	'title'         => 'Modal',
	'group'         => 'space',
	'summary'       => 'Details that open on top of the page when someone asks.',
	'lede'          => 'A modal holds content that opens on top of the page when someone selects a link or button.',
	'when'          => [ 'Use one for a video, a form, or details that most people can skip.' ],
	'examples'      => [
		example( 'Opened by a button', [ button( 'Show the visitor rules', '#guide-visitor-rules' ), flair( 'modal', [ 'modalId' => 'guide-visitor-rules', 'label' => 'Visitor rules' ], [ h( 'Visitor rules' ), ul( [ 'Pencils only in the reading room.', 'Bags go in the lockers.', 'Photography is fine without a flash.' ] ) ] ) ] ),
		example( 'Opened by a link in a sentence', [ p( 'Our drawings are stored flat, away from light. <a href="#guide-storage">Read how we store them</a>.' ), flair( 'modal', [ 'modalId' => 'guide-storage', 'label' => 'How we store drawings' ], [ h( 'How we store drawings' ), p( 'Each sheet has its own folder, in a drawer kept at a steady temperature and humidity.' ) ] ) ] ),
	],
	'guidelines'    => [ 'Let people open it themselves, and say what they’ll get. “Show the visitor rules” is better than “Click here”.', 'Keep the content short enough to read without much scrolling.', 'Don’t hide anything people need in order to use the page.', 'Don’t open one modal from inside another.' ],
	'settings'      => settings( 'modal', [
		'label'   => [ 'Label', 'Names the modal for screen readers, and in the list you see when you connect a button.' ],
		'modalId' => [ 'Modal ID', 'The address of the modal. Any link to `#` plus this ID opens it. If you change the ID, update the links that use it.', 'Made for you' ],
	] ),
	'how'           => 'Add a modal',
	'steps'         => [ 'Open the page in the block editor. The modal can go anywhere on the page, because visitors don’t see it until it opens.', add_step( 'Modal' ), 'Add the content, then type a **Label** in the block settings.', 'Add a **Buttons** block where people should open the modal, and select the button.', 'In the button’s settings, open the **Modal** panel and choose your modal under **Opens a modal**.', SAVE ],
	'how_note'      => 'To use a text link instead, select the words, add a link, and pick the modal from the suggestions. Links on cards, overlays, metrics and multibuttons can open a modal too. To link to an open modal from another page, add the ID to the end of the page’s address, as in `/visit/#visitor-rules`.',
	'accessibility' => [ 'Always fill in the label. Without it, screen readers announce a dialog with no name.', 'Focus moves into the modal when it opens, and returns to the link when it closes.', 'People can close it with the close button, the Escape key or a click outside it.' ],
	'theme'         => [ 'The background. By default it’s the theme’s page color, or white.', 'The space inside, which follows the theme’s block spacing.', 'The widest a modal can be, which is 40rem by default, and the shade behind it.' ],
	'template'      => 'modal',
	'markup'        => <<<'HTML'
<!-- The dialog is added by JavaScript -->
<dialog class="flair-modal-dialog">
	<div class="flair-modal" id="visitor-rules">
		<a class="flair-modal-close" href="#">…</a>
		<div class="flair-modal-content">…inner blocks…</div>
	</div>
</dialog>
HTML,
	'runtime'       => [ 'flair-modal-dialog' ],
	'authors'       => [ 'Without JavaScript there’s no dialog, and the link shows `.flair-modal` in the page through `:target`. Don’t override its `display`.', 'JavaScript moves the modal out of your content, so rules that start with a content wrapper won’t reach it.' ],
	'css'           => ".flair-modal-dialog { max-width: 60rem; }\n.flair-modal-dialog::backdrop { background-color: rgb( 0 0 0 / .8 ); }",
	'related'       => [ '[[tabs]] for content that can stay on the page', '[[alert]] for something people should see without asking' ],
];
