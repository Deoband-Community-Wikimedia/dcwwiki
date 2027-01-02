<?php

namespace MediaWiki\Skin\DCW;

use MediaWiki\Output\Hook\BeforePageDisplayHook;
use MediaWiki\Skin\Hook\SkinTemplateNavigation__UniversalHook;

class Hooks implements BeforePageDisplayHook, SkinTemplateNavigation__UniversalHook {

	/** Large icons for the installed app; without them phones enlarge the small favicon on the splash screen. */
	public function onBeforePageDisplay( $out, $skin ): void {
		$path = $out->getConfig()->get( 'StylePath' ) . '/DCW/resources/pwa';
		$out->addLink( [ 'rel' => 'manifest', 'href' => "$path/manifest.json" ] );
		$out->addLink( [ 'rel' => 'apple-touch-icon', 'href' => "$path/apple-touch-icon.png" ] );
	}

	// phpcs:ignore MediaWiki.NamingConventions.LowerCamelFunctionsName.FunctionName
	public function onSkinTemplateNavigation__Universal( $sktemplate, &$links ): void {
		// Talk pages are not used on this wiki, so the skin does not link to them. The pages still work.
		if ( $sktemplate->getSkinName() !== 'dcw' || $sktemplate->getTitle()->isTalkPage() ) {
			return;
		}
		foreach ( [ 'namespaces', 'associated-pages' ] as $menu ) {
			foreach ( array_keys( $links[$menu] ?? [] ) as $key ) {
				if ( str_ends_with( (string)$key, 'talk' ) ) {
					unset( $links[$menu][$key] );
				}
			}
		}
	}
}
