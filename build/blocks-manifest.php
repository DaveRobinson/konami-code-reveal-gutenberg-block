<?php
// This file is generated. Do not modify it manually.
return array(
	'konami-code-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'konami/konami-code-block',
		'version' => '0.1.0',
		'title' => 'Konami Code',
		'category' => 'widgets',
		'icon' => 'lock',
		'description' => 'Reveal hidden content when the Konami code is entered.',
		'keywords' => array(
			'konami',
			'secret',
			'easter egg',
			'reveal',
			'hidden'
		),
		'example' => array(
			
		),
		'attributes' => array(
			'hasInitialContent' => array(
				'type' => 'boolean',
				'default' => false
			),
			'customCode' => array(
				'type' => 'array',
				'default' => array(
					
				)
			),
			'timeout' => array(
				'type' => 'number',
				'default' => 2000
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true
		),
		'textdomain' => 'konami-code-block',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => array(
			'file:./view.js',
			'konami-reveal-component'
		)
	)
);
