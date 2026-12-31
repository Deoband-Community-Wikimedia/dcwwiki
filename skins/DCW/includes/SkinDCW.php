<?php

namespace MediaWiki\Skin\DCW;

use MediaWiki\MediaWikiServices;
use MediaWiki\ResourceLoader\SkinModule;
use MediaWiki\SpecialPage\SpecialPage;
use MediaWiki\Title\Title;
use SkinMustache;

/** The DCW Wiki skin, matching DCW Engage. */
class SkinDCW extends SkinMustache {

	/** The accounts and icons of DCW Engage's footer: name, link, 24x24 line drawing. */
	private const SOCIAL = [
		[ 'X', 'https://x.com/dcwwiki',
			'<path d="M4 4l16 16"/><path d="M20 4L4 20"/>' ],
		[ 'Facebook', 'https://www.facebook.com/dcwwiki',
			'<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>' ],
		[ 'Instagram', 'https://www.instagram.com/dcwwiki',
			'<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>' ],
		[ 'Threads', 'https://www.threads.com/@dcwwiki',
			'<circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94"/>' ],
		[ 'YouTube', 'https://www.youtube.com/@dcwwiki',
			'<path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/>' ],
		[ 'LinkedIn', 'https://www.linkedin.com/company/deoband-community-wikimedia',
			'<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>' ],
	];

	/** @inheritDoc */
	public function getTemplateData() {
		$data = parent::getTemplateData();
		$title = $this->getTitle();
		$user = $this->getUser();
		$config = $this->getMenuConfig();
		$logos = SkinModule::getAvailableLogos( $this->getConfig() );
		$isHome = $title->isMainPage() && $this->getActionName() === 'view';
		$heroText = $this->msg( 'dcw-hero-text' );

		$data['url-mainpage'] = Title::newMainPage()->getLocalURL();
		$data['url-logo'] = $logos['icon'] ?? $logos['1x'] ?? null;
		$data['array-header-menu'] = $this->getMenu( $config['header_menu'] ?? [] );
		// Social links are drawn as icons below, so the menu keeps only the other links.
		$footer = array_values( array_filter(
			$this->getMenu( $config['footer_menu'] ?? [] ),
			static fn ( $item ) => !preg_match( '~^https?://(www\.)?(x|twitter|facebook|instagram|threads|youtube|linkedin)\.(com|net)/~i', $item['url'] )
		) );
		$data['array-footer-menu'] = array_values( array_filter( $footer, static fn ( $item ) => !$item['icon'] ) );
		$data['array-footer-icons'] = array_values( array_filter( $footer, static fn ( $item ) => (bool)$item['icon'] ) );
		$data['array-social'] = array_map(
			static fn ( $s ) => [ 'name' => $s[0], 'url' => $s[1], 'svg' => $s[2] ], self::SOCIAL
		);
		// Readers get a clean page; editing controls are for signed-in people who may edit.
		$data['can-edit'] = $user->isRegistered() && $this->getAuthority()->probablyCan( 'edit', $title );
		$data['is-registered'] = $user->isRegistered();
		$data['text-username'] = $user->getName();
		$data['url-login'] = SpecialPage::getTitleFor( 'Userlogin' )->getLocalURL( [ 'returnto' => $title->getPrefixedDBkey() ] );
		$data['text-login'] = $this->msg( 'login' )->text();
		$data['url-recentchanges'] = SpecialPage::getTitleFor( 'Recentchanges' )->getLocalURL();
		$data['text-recentchanges'] = $this->msg( 'recentchanges' )->text();
		$data['html-footer-blurb'] = $this->firstMessage( [ 'dcw-footer-blurb', 'wmau-footer-blurb' ], true );
		// With no footer text set, show the wiki's licence line.
		if ( $data['html-footer-blurb'] === '' && $title->exists() ) {
			$data['html-footer-blurb'] = $this->msg( 'dcw-licence' )->rawParams( $this->getConfig()->get( 'RightsText' ) ?: 'CC BY-SA 4.0' )->parse();
		}
		$data['is-home'] = $isHome;
		// The home banner stays off until MediaWiki:Dcw-hero-text has some text.
		$data['data-hero'] = $isHome && !$heroText->isDisabled() ? [
			'text-title' => $this->getConfig()->get( 'Sitename' ),
			'html-text' => $heroText->parse(),
			'array-buttons' => $this->getMenu( $config['hero_menu'] ?? [
				[ 'page' => 'Membership', 'text' => 'Become a member' ],
				[ 'page' => 'Programs', 'text' => 'See programs' ],
				[ 'page' => 'Partnerships', 'text' => 'Partner with us' ],
			] ),
		] : false;
		return $data;
	}

	/** Menus come from MediaWiki:Dcw-config.json, else the page already used by the previous skin. */
	private function getMenuConfig(): array {
		$config = json_decode( $this->firstMessage( [ 'dcw-config.json', 'wmau-config.json' ] ), true );
		return is_array( $config ) ? $config : [];
	}

	private function firstMessage( array $keys, bool $parse = false ): string {
		foreach ( $keys as $key ) {
			$message = $this->msg( $key );
			if ( !$message->isDisabled() ) {
				return $parse ? $message->parse() : $message->plain();
			}
		}
		return '';
	}

	/** Items are {page|url, text, title, icon (a wiki file), icon_width, display: "both", class}. */
	private function getMenu( array $items ): array {
		$out = [];
		foreach ( $items as $item ) {
			$item = array_filter( (array)$item );
			$page = isset( $item['page'] ) ? Title::newFromText( $item['page'] ) : null;
			$url = $page ? $page->getLinkURL() : ( $item['url'] ?? '' );
			if ( !$page && !preg_match( '~^(https?:|mailto:|/)~i', $url ) ) {
				continue;
			}
			$tooltip = $item['title'] ?? ( $page ? $page->getFullText() : '' );
			$text = html_entity_decode( $item['text'] ?? $tooltip, ENT_QUOTES | ENT_HTML5 );
			$icon = isset( $item['icon'] ) ? $this->getIconUrl( $item['icon'], (int)( $item['icon_width'] ?? 24 ) ) : null;
			$out[] = [
				'url' => $url,
				'title' => $tooltip !== '' ? $tooltip : $text,
				'text' => $text,
				'class' => $item['class'] ?? '',
				'icon' => $icon,
				'icon-width' => (int)( $item['icon_width'] ?? 24 ),
				'show-text' => !$icon || ( $item['display'] ?? '' ) === 'both',
			];
		}
		return $out;
	}

	private function getIconUrl( string $name, int $width ): ?string {
		$title = Title::newFromText( $name, NS_FILE );
		$file = $title ? MediaWikiServices::getInstance()->getRepoGroup()->findFile( $title ) : null;
		$thumb = $file ? $file->transform( [ 'width' => $width ] ) : null;
		return $thumb && !$thumb->isError() ? $thumb->getUrl() : null;
	}
}
