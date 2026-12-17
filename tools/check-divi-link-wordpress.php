<?php
/** Run with WP-CLI eval-file as an editor on a test site with local BLC. */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

function check_divi_result( bool $ok, string $message ): void {
	if ( ! $ok ) {
		throw new RuntimeException( $message );
	}
}

$ability = wp_get_ability( 'blc/edit-divi-link' );
check_divi_result( null !== $ability, 'Missing Divi ability.' );
$parser = blcParserHelper::get_parser( 'divi' );
$user   = get_current_user_id();
$old    = 'https://example.org/guide';
$new    = 'https://example.org/help';
$body   = '[et_pb_image url="' . $old . '" src="' . $old . '.jpg"]'
	. '[et_pb_button button_url="' . $old . '"]'
	. '[et_pb_post_title link_option_url="' . $old . '"]'
	. '<!-- wp:divi/image {"image":{"innerContent":{"desktop":{"value":{"linkUrl":"' . $old . '"}}}}} /-->'
	. '<a href="' . $old . '">Other</a> C:\\docs';
$id     = wp_insert_post( wp_slash( array( 'post_title' => 'Divi link test', 'post_content' => $body, 'post_excerpt' => $old, 'post_status' => 'draft' ) ), true );
check_divi_result( ! is_wp_error( $id ) && $id > 0, 'Draft creation failed.' );
try {
	$input = array( 'post_id' => $id, 'action' => 'replace', 'old_url' => $old, 'new_url' => $new );
	$read  = static fn() => get_post( $id )->post_content;
	check_divi_result( $body === $read(), 'Draft content was filtered.' );
	$preview = $ability->execute( $input );
	check_divi_result( ! is_wp_error( $preview ) && $preview['changed'] && ! $preview['updated'] && $body === $read(), 'Preview must leave the draft intact.' );
	$input['dry_run'] = false;
	wp_set_current_user( 0 );
	check_divi_result( is_wp_error( $ability->execute( $input ) ), 'A guest cannot edit links.' );
	wp_set_current_user( $user );
	check_divi_result( is_wp_error( $ability->execute( array_merge( $input, array( 'new_url' => 'invalid' ) ) ) ) && $body === $read(), 'Reject invalid URLs.' );
	$edited   = $ability->execute( $input );
	$expected = $parser->edit( $body, $new, $old, $old )['content'];
	check_divi_result( ! is_wp_error( $edited ) && $edited['updated'] && $expected === $read() && 4 === substr_count( $expected, $new ), 'Match native Divi editing.' );
	check_divi_result( str_contains( $expected, $old . '.jpg' ) && str_contains( $expected, 'href="' . $old . '"' ) && $old === get_post( $id )->post_excerpt, 'Keep unrelated links, image sources and excerpts.' );
	$again = $ability->execute( $input );
	check_divi_result( ! is_wp_error( $again ) && ! $again['changed'] && ! $again['updated'], 'No match must not cause a write.' );
	$remove = array( 'post_id' => $id, 'action' => 'unlink', 'old_url' => $new, 'dry_run' => false );
	check_divi_result( is_wp_error( $ability->execute( $remove + array( 'new_url' => $old ) ) ), 'Unlink cannot also replace.' );
	$unlinked = $ability->execute( $remove );
	check_divi_result( ! is_wp_error( $unlinked ) && $unlinked['updated'] && $parser->unlink( $expected, $new, $new ) === $read() && ! str_contains( $read(), $new ), 'Match native Divi unlinking.' );
} finally {
	wp_set_current_user( $user );
	wp_delete_post( $id, true );
	check_divi_result( null === get_post( $id ), 'Draft cleanup failed.' );
}
WP_CLI::success( 'Divi link preview, permissions, validation, replacement, repeat, unlink and draft cleanup passed.' );
