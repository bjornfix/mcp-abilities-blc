<?php
/** Verify URL replacement at the WordPress post-write seam without a database. */
declare( strict_types=1 );

define( 'ABSPATH', '/' );
define( 'ARRAY_A', 'ARRAY_A' );
function add_action( ...$args ) {}
function wp_register_ability( $name, $args ) { $GLOBALS['abilities'][ $name ] = $args; }
function sanitize_key( $value ) { return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( $value ) ); }
function current_user_can( ...$args ) { return $GLOBALS['may_edit']; }
function get_permalink( $id ) { return 'https://example.org/guide/'; }
function is_wp_error( $value ) { return $value instanceof TestWriteError; }
function wp_slash( $value ) { return is_array( $value ) ? array_map( 'wp_slash', $value ) : ( is_string( $value ) ? addslashes( $value ) : $value ); }
function wp_unslash( $value ) { return is_array( $value ) ? array_map( 'wp_unslash', $value ) : ( is_string( $value ) ? stripslashes( $value ) : $value ); }
class TestWriteError {
 function get_error_message() { return 'The post could not be saved.'; }
}
function wp_update_post( $post, $return_error = false ) {
 ++$GLOBALS['writes'];
 if ( $GLOBALS['fail_write'] ) { return new TestWriteError(); }
 // WordPress's post insertion path removes input slashes before storage.
 $GLOBALS['saved'] = wp_unslash( $post );
 return $post['ID'];
}
class TestPostDB {
 public $posts = 'wp_posts';
 public $rows = array();
 function esc_like( $value ) { return addcslashes( $value, '_%\\' ); }
 function prepare( $sql, ...$args ) { return $sql; }
 function get_results( $sql, $format ) { return $this->rows; }
}
function expect( bool $condition, string $message ): void {
 if ( ! $condition ) { throw new RuntimeException( $message ); }
}
require dirname( __DIR__ ) . '/mcp-abilities-blc.php';
$wpdb = new TestPostDB();
$old = 'https://example.org/old-chart';
$new = 'https://example.org/sizing-chart';
$attrs = json_encode( array( 'metadata' => array( 'name' => 'A "quoted" label' ) ) );
$content = '<!-- wp:paragraph ' . $attrs . ' --><p><a href="' . $old . '">Chart</a> C:\\tools</p><!-- /wp:paragraph -->';
$excerpt = 'Keep C:\\docs and ' . $old;
$wpdb->rows = array( array( 'ID' => 23, 'post_type' => 'post', 'post_status' => 'publish', 'post_title' => 'Sizing guide', 'post_content' => $content, 'post_excerpt' => $excerpt ) );
$may_edit = true;
$fail_write = false;
$writes = 0;
$saved = null;
$result = mcp_blc_replace_url_in_content( $old, $new, array( 'post' ), array( 'publish' ), true );
expect( 0 === $writes && null === $saved, 'A dry run must not write content.' );
expect( 1 === $result['updated_count'] && 2 === $result['updated_posts'][0]['replacements'], 'The dry run must report both selected replacements.' );
$result = mcp_blc_replace_url_in_content( $old, $new, array( 'post' ), array( 'publish' ), false );
expect( 1 === $writes && 1 === $result['updated_count'], 'The normal write must update one post.' );
expect( str_replace( $old, $new, $content ) === $saved['post_content'], 'URL replacement must preserve every unrelated content byte through WordPress unslashing.' );
expect( str_replace( $old, $new, $excerpt ) === $saved['post_excerpt'], 'URL replacement must preserve excerpt backslashes.' );
preg_match( '/<!-- wp:paragraph (.*?) -->/', $saved['post_content'], $match );
expect( json_decode( $match[1], true )['metadata']['name'] === 'A "quoted" label', 'Saved block JSON must retain valid quoted text.' );
$may_edit = false;
$result = mcp_blc_replace_url_in_content( $old, $new, array( 'post' ), array( 'publish' ), false );
expect( 1 === $writes && 0 === $result['updated_count'] && '' !== $result['updated_posts'][0]['error'], 'A denied post must not be written or counted as saved.' );
$may_edit = true;
$fail_write = true;
$result = mcp_blc_replace_url_in_content( $old, $new, array( 'post' ), array( 'publish' ), false );
expect( 0 === $result['updated_count'] && 'The post could not be saved.' === $result['updated_posts'][0]['error'], 'WordPress save errors must remain visible.' );
$result = mcp_blc_replace_url_in_content( $old, $old, array( 'post' ), array( 'publish' ), false );
expect( 2 === $writes && 0 === $result['updated_count'], 'An unchanged URL must not trigger a write.' );
mcp_register_blc_abilities();
expect( in_array( 'null', $abilities['blc/auto-fix-broken-links']['output_schema']['properties']['queue_cleanup']['type'], true ), 'The auto-fix output schema must accept absent queue cleanup.' );
echo "BLC content-write contract passed: preview, exact saved bytes, block JSON, excerpt, permission denial, save error and no-op.\n";
