<?php

namespace MediaWiki\Skin\DCW;

use MediaWiki\Skin\Hook\SkinTemplateNavigation__UniversalHook;

class Hooks implements SkinTemplateNavigation__UniversalHook {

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
