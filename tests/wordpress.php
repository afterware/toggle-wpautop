<?php
// Verify paragraph formatting is toggled per post and restored after the loop.
$off_id = wp_insert_post( array( 'post_title' => 'Formatting disabled fixture', 'post_status' => 'publish' ), true );
$on_id = wp_insert_post( array( 'post_title' => 'Formatting enabled fixture', 'post_status' => 'publish' ), true );
if ( is_wp_error( $off_id ) || is_wp_error( $on_id ) ) throw new RuntimeException( 'Could not create post fixtures.' );
update_post_meta( $off_id, '_lp_disable_wpautop', '1' );
do_action( 'the_post', get_post( $off_id ) );
if ( has_filter( 'the_content', 'wpautop' ) !== false || has_filter( 'the_excerpt', 'wpautop' ) !== false ) throw new RuntimeException( 'Automatic formatting stayed enabled for the opted-out post.' );
if ( ! in_array( 'no-wpautop', get_post_class( '', $off_id ), true ) ) throw new RuntimeException( 'Opted-out post class was missing.' );
do_action( 'the_post', get_post( $on_id ) );
if ( has_filter( 'the_content', 'wpautop' ) === false || has_filter( 'the_excerpt', 'wpautop' ) === false ) throw new RuntimeException( 'Automatic formatting was not restored for the normal post.' );
do_action( 'the_post', get_post( $off_id ) );
do_action( 'loop_end', new WP_Query() );
if ( has_filter( 'the_content', 'wpautop' ) === false || has_filter( 'the_excerpt', 'wpautop' ) === false ) throw new RuntimeException( 'Automatic formatting was not restored after the loop.' );
echo "PASS per-post formatting toggle and loop restoration\n";
