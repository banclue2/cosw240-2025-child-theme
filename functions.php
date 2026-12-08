<?php

add_action( 'after_setup_theme', 'cosw240_bio_setup' );

function cosw240_bio_setup() {
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/bio-page.css' );
	add_editor_style( 'https://fonts.googleapis.com/css2?family=Single+Day&display=swap' );
	add_editor_style( 'assets/css/reflection-journal.css' );
}

add_action( 'init', 'cosw240_register_bio_title' );

function cosw240_register_bio_title() {
	add_post_type_support( 'page', 'custom-fields' );

	register_post_meta(
		'page',
		'cosw240_bio_title',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
}

add_action( 'wp_enqueue_scripts', 'cosw240_enqueue_bio_styles' );

function cosw240_enqueue_bio_styles() {
	if ( ! is_page_template( 'bio-page' ) ) {
		return;
	}

	wp_enqueue_style(
		'cosw240-bio-page',
		get_theme_file_uri( 'assets/css/bio-page.css' ),
		array(),
		filemtime( get_theme_file_path( 'assets/css/bio-page.css' ) )
	);
}

add_action( 'wp_enqueue_scripts', 'cosw240_enqueue_journal_styles' );

function cosw240_enqueue_journal_styles() { 
  if ( ! is_page_template( array( 'reflection-journals', 'wp-custom-template-reflection-journals' ) ) ) {
    return;
}   wp_enqueue_style(
		'cosw240-journal-font',
		'https://fonts.googleapis.com/css2?family=Single+Day&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'cosw240-reflection-journal',
		get_theme_file_uri( 'assets/css/reflection-journal.css' ),
		array( 'cosw240-journal-font' ),
		filemtime( get_theme_file_path( 'assets/css/reflection-journal.css' ) )
	);
}

/* Changed the font. */

function cosw_register_portfolio_post_type() {
    $labels = array(
        'name'          => 'Portfolios',
        'singular_name' => 'Portfolio',
        'add_new_item'  => 'Add New Portfolio',
        'edit_item'     => 'Edit Portfolio',
        'all_items'     => 'All Portfolios',
    );

    register_post_type( 'portfolio', array(
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-portfolio',
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'rewrite'      => array( 'slug' => 'portfolios' ),
    ) );
}
add_action( 'init', 'cosw_register_portfolio_post_type' );