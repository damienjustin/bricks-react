<?php
/**
 * Unit checks of Props: Bricks control values → React props.
 * Usage: php tests/props-test.php
 */
// phpcs:disable

define( 'ABSPATH', __DIR__ . '/' );
define( 'RBB_URL', 'https://site.test/wp-content/plugins/bricks-react-bits/' );
function esc_url_raw( $s ) { return filter_var( $s, FILTER_SANITIZE_URL ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function wp_strip_all_tags( $s ) { return strip_tags( $s ); }
function wp_kses_post( $s ) { return preg_replace( '#<script.*?</script>#is', '', $s ); }
function wp_get_attachment_image_url( $id, $size ) { return "https://site.test/uploads/$id-$size.jpg"; }
function get_permalink( $id ) { return "https://site.test/?p=$id"; }
function get_the_ID() { return 1; }
function sanitize_key( $s ) { return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( $s ) ); }
function sanitize_title( $s ) { return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $s ) ), '-' ); }
function get_term() { return null; }
function is_wp_error() { return false; }
function wp_get_nav_menu_items( $id ) {
	if ( 7 !== $id ) {
		return false;
	}
	$item = function ( $id, $title, $url, $parent = 0, $target = '' ) {
		return (object) [ 'ID' => $id, 'title' => $title, 'url' => $url, 'menu_item_parent' => $parent, 'target' => $target ];
	};
	return [ $item( 11, '<b>Work</b>', 'https://site.test/work/' ), $item( 12, 'Sub', 'https://site.test/sub/', 11 ), $item( 13, 'Deep', 'https://site.test/deep/', 12 ), $item( 14, 'Shop', 'https://shop.test/', 0, '_blank' ) ];
}
require dirname( __DIR__ ) . '/includes/class-props.php';
require dirname( __DIR__ ) . '/includes/class-markup.php';
require dirname( __DIR__ ) . '/includes/class-updater.php';
define( 'RBB_GITHUB_REPO', 'owner/repo' );

use BricksReactBits\Markup;
use BricksReactBits\Props;
use BricksReactBits\Updater;

$fails = 0;
function same( $label, $expected, $actual ) {
	global $fails;
	if ( $expected === $actual ) {
		echo "✓ $label\n";
		return;
	}
	++$fails;
	echo "✗ $label\n  expected: " . json_encode( $expected ) . "\n  actual:   " . json_encode( $actual ) . "\n";
}

$config = [
	'props' => [
		'text'     => [ 'kind' => 'text' ],
		'speed'    => [ 'kind' => 'number' ],
		'count'    => [ 'kind' => 'number' ],
		'loop'     => [ 'kind' => 'bool' ],
		'paused'   => [ 'kind' => 'bool' ],
		'grid'     => [ 'kind' => 'select', 'numeric' => true ],
		'mode'     => [ 'kind' => 'select' ],
		'waves'    => [ 'kind' => 'select', 'multiple' => true ],
		'color'    => [ 'kind' => 'color' ],
		'global'   => [ 'kind' => 'color' ],
		'colors'   => [ 'kind' => 'colors' ],
		'words'    => [ 'kind' => 'strings' ],
		'image'    => [ 'kind' => 'image' ],
		'gallery'  => [ 'kind' => 'images' ],
		'href'     => [ 'kind' => 'link' ],
		'scrub'    => [ 'kind' => 'smart' ],
		'lines'    => [ 'kind' => 'smart' ],
		'offset'   => [ 'kind' => 'struct', 'array' => true, 'fields' => [ 'x' => 'number', 'y' => 'number' ] ],
		'spring'   => [ 'kind' => 'struct', 'fields' => [ 'mass' => 'number', 'damping' => 'number' ] ],
		'model'    => [ 'kind' => 'text', 'fallback' => 'assets/models/sunglasses.glb' ],
		'content'  => [ 'kind' => 'html' ],
		'items'    => [
			'kind'   => 'items',
			'autoId' => 'id',
			'fields' => [
				'title' => [ 'type' => 'text' ],
				'img'   => [ 'type' => 'image' ],
				'url'   => [ 'type' => 'link' ],
				'bg'    => [ 'type' => 'color', 'path' => 'hoverStyles.bgColor' ],
				'links' => [ 'type' => 'linklist' ],
			],
		],
	],
	'action' => 'onClick',
];

$settings = [
	'text'         => 'Tom &amp; Jerry <b>bold</b>',
	'speed'        => '1.5',
	'count'        => '12',
	'loop'         => true,
	'grid'         => '4',
	'mode'         => 'wave',
	'waves'        => [ 'top', 'bottom' ],
	'color'        => [ 'hex' => '#ff0000', 'rgb' => 'rgba(255, 0, 0, 0.5)' ],
	'global'       => [ 'id' => 'abc', 'name' => 'Primary', 'raw' => 'var(--bricks-color-abc)' ],
	'colors'       => [ [ 'color' => [ 'hex' => '#111111' ] ], [ 'color' => [] ], [ 'color' => [ 'hex' => '#222222' ] ] ],
	'words'        => [ [ 'text' => 'One' ], [ 'text' => '' ], [ 'text' => 'Two' ] ],
	'image'        => [ 'id' => 7, 'size' => 'large' ],
	'gallery'      => [ 'images' => [ [ 'id' => 1 ], [ 'url' => 'https://cdn.test/a.jpg' ] ], 'size' => 'medium' ],
	'href'         => [ 'type' => 'internal', 'postId' => 42 ],
	'scrub'        => 'true',
	'lines'        => '4, 6, 8',
	'offset__x'    => '0.2',
	'offset__y'    => '-1',
	'spring__mass' => '2',
	'content'      => '<p>Hi</p><script>alert(1)</script>',
	'items'        => [
		[ 'id' => 'r1', 'title' => 'First', 'img' => [ 'url' => 'https://cdn.test/1.jpg' ], 'url' => [ 'type' => 'external', 'url' => 'https://x.test' ], 'bg' => [ 'hex' => '#000000' ], 'links' => "Docs | https://docs.test\nBlog" ],
		[ 'id' => 'r2', 'title' => '' ],
	],
	'rbbLink'      => [ 'type' => 'external', 'url' => 'https://go.test', 'newTab' => true ],
	'rbbLinkDelay' => '600',
];

$p = Props::build( $config, $settings );

same( 'text: tags stripped, entities decoded', 'Tom & Jerry bold', $p['text'] );
same( 'number: float', 1.5, $p['speed'] );
same( 'number: int', 12, $p['count'] );
same( 'bool: checked', true, $p['loop'] );
same( 'bool: unchecked (absent) is false', false, $p['paused'] );
same( 'select: numeric', 4, $p['grid'] );
same( 'select: string', 'wave', $p['mode'] );
same( 'select: multiple', [ 'top', 'bottom' ], $p['waves'] );
same( 'color: rgb preferred over hex', 'rgba(255, 0, 0, 0.5)', $p['color'] );
same( 'color: global palette variable', 'var(--bricks-color-abc)', $p['global'] );
same( 'colors: empty rows skipped', [ '#111111', '#222222' ], $p['colors'] );
same( 'strings: empty rows skipped', [ 'One', 'Two' ], $p['words'] );
same( 'image: attachment at chosen size', 'https://site.test/uploads/7-large.jpg', $p['image'] );
same( 'gallery: ids and external urls', [ 'https://site.test/uploads/1-medium.jpg', 'https://cdn.test/a.jpg' ], $p['gallery'] );
same( 'link: internal post', 'https://site.test/?p=42', $p['href'] );
same( 'smart: boolean', true, $p['scrub'] );
same( 'smart: number list', [ 4, 6, 8 ], $p['lines'] );
same( 'struct: tuple', [ 0.2, -1 ], $p['offset'] );
same( 'struct: partial object', [ 'mass' => 2 ], $p['spring'] );
same( 'fallback asset for empty required prop', RBB_URL . 'assets/models/sunglasses.glb', $p['model'] );
same( 'html: sanitised', '<p>Hi</p>', $p['content'] );
same(
	'items: fields, nested path, link list, auto id, empty rows dropped',
	[
		[
			'title'       => 'First',
			'img'         => 'https://cdn.test/1.jpg',
			'url'         => 'https://x.test',
			'hoverStyles' => [ 'bgColor' => '#000000' ],
			'links'       => [ [ 'label' => 'Docs', 'href' => 'https://docs.test' ], [ 'label' => 'Blog' ] ],
			'id'          => '1',
		],
	],
	$p['items']
);
same( 'action link', [ 'url' => 'https://go.test', 'newTab' => true, 'delay' => 600 ], $p['$action'] );

$demo = [ 'props' => [ 'slides' => [ 'kind' => 'items', 'fields' => [ 'title' => [ 'type' => 'text' ] ], 'demo' => [ [ 'id' => 'rbb0', 'title' => 'Demo' ] ] ], 'pics' => [ 'kind' => 'images', 'demo' => [ 'images' => [ [ 'url' => 'https://cdn.test/d.jpg' ] ] ] ] ] ];
same( 'demo content while never filled in', [ 'slides' => [ [ 'title' => 'Demo' ] ], 'pics' => [ 'https://cdn.test/d.jpg' ] ], Props::build( $demo, [] ) );
same( 'own content replaces the demo', [ [ 'title' => 'Mine' ] ], Props::build( $demo, [ 'slides' => [ [ 'title' => 'Mine' ] ] ] )['slides'] );

$empty = Props::build( $config, [] );
same( 'empty settings: only booleans and fallbacks', [ 'loop', 'paused', 'model' ], array_keys( $empty ) );

$cui = [ 'library' => 'crafterui' ];
same(
	'CrafterUI palette colors become CSS variables on the mount',
	'--background:#102030;--muted-foreground:var(--bricks-color-abc);',
	Markup::mount_style( $cui, [ 'rbbPalette_background' => [ 'hex' => '#102030' ], 'rbbPalette_muted_foreground' => [ 'id' => 'abc' ], 'rbbPalette_border' => '' ] )
);
same( 'palette color that could break out of the style attribute is dropped', '', Markup::mount_style( $cui, [ 'rbbPalette_background' => 'red;x:y' ] ) );
same( 'React Bits elements get no palette', '', Markup::mount_style( [], [ 'rbbPalette_background' => '#fff' ] ) );

$menu = [ 'props' => [ 'menu' => [ 'kind' => 'menu' ] ] ];
same(
	'WordPress menu: items as links, sub-items under their parent',
	[ 'menu' => [ [ 'label' => 'Work', 'link' => 'https://site.test/work/', 'newTab' => false, 'children' => [ [ 'label' => 'Sub', 'link' => 'https://site.test/sub/', 'newTab' => false ] ] ], [ 'label' => 'Shop', 'link' => 'https://shop.test/', 'newTab' => true ] ] ],
	Props::build( $menu, [ 'menu' => '7' ] )
);
same( 'unknown or empty menu: the links repeater is used', [], Props::build( $menu, [ 'menu' => '99' ] ) );

$zip = function ( $tag, array $extra = [] ) {
	return $extra + [ 'tag_name' => $tag, 'assets' => [ [ 'name' => 'bricks-react-bits.zip', 'url' => "api/$tag", 'browser_download_url' => "dl/$tag" ] ] ];
};
$releases = [
	[ 'tag_name' => 'release', 'name' => '1.2', 'assets' => [] ],
	$zip( 'v1.3.0', [ 'draft' => true ] ),
	$zip( 'v1.2.1' ),
	$zip( 'v1.10.0', [ 'prerelease' => true ] ),
	[ 'tag_name' => 'v1.2.5', 'assets' => [] ],
	$zip( '1.2.0' ),
];
same( 'updates come from the highest version tag with the zip', [ '1.2.1', 'dl/v1.2.1' ], array_values( array_intersect_key( Updater::pick( $releases, false ), [ 'version' => 1, 'package' => 1 ] ) ) );
same( 'private repository: zip through the API URL', 'api/v1.2.1', Updater::pick( $releases, true )['package'] );
same( 'a release made by hand alone gives no update', null, Updater::pick( [ $releases[0] ], false ) );

echo $fails ? "\n$fails failing\n" : "\nAll good\n";
exit( $fails ? 1 : 0 );
