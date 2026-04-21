<?php

if ( !defined( 'FW' ) ) {
	die( 'Forbidden' );
}
$options = array(
	'forum-icon' => array(
		'type'		 => 'box',
		'title'		 => esc_html__( 'Forum Icon', 'olympus' ),
		'options'	 => array(
			'forum-icon' => array(
				'type' => 'icon-v2',
				'preview_size' => 'medium',
				'label' => esc_html__( 'Icon', 'olympus' ),
			)
		),
		'context'	 => 'side',
		'priority'	 => 'high',
	),
);