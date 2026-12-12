/**
 * AI Digital Works Daily Verse: keep the verse current when a page cache serves an older page.
 *
 * The server already renders today's verse. This script works out today's date in the
 * site's timezone in the visitor's browser and, if the cached page shows a different
 * day, swaps in the right verse from the built-in list. No network requests are made.
 *
 * @package AIDigitalWorksDailyVerse
 */

( function () {
	'use strict';

	function dayNumber( tz, offsetMinutes ) {
		var now = new Date();
		var y, m, d;
		try {
			if ( ! tz || /^[+-]\d/.test( tz ) || ( tz === 'UTC' && offsetMinutes !== 0 ) ) {
				throw new Error( 'offset' );
			}
			var parts = new Intl.DateTimeFormat(
				'en-US',
				{
					timeZone: tz,
					year: 'numeric',
					month: 'numeric',
					day: 'numeric'
				}
			).formatToParts( now );
			parts.forEach(
				function ( p ) {
					if ( p.type === 'year' ) {
							y = parseInt( p.value, 10 );
					} else if ( p.type === 'month' ) {
						m = parseInt( p.value, 10 );
					} else if ( p.type === 'day' ) {
						d = parseInt( p.value, 10 );
					}
				}
			);
		} catch ( e ) {
			var shifted = new Date( now.getTime() + ( offsetMinutes || 0 ) * 60000 );
			y           = shifted.getUTCFullYear();
			m           = shifted.getUTCMonth() + 1;
			d           = shifted.getUTCDate();
		}
		if ( ! y || ! m || ! d ) {
			return null;
		}
		return Math.floor( Date.UTC( y, m - 1, d ) / 86400000 );
	}

	function refresh() {
		var nodes = document.querySelectorAll( '.aidwdv[data-aidwdv-translation]' );
		Array.prototype.forEach.call(
			nodes,
			function ( el ) {
				var list = window.aidwdvVerses && window.aidwdvVerses[ el.getAttribute( 'data-aidwdv-translation' ) ];
				if ( ! list || ! list.length ) {
					return;
				}
				var day = dayNumber( el.getAttribute( 'data-aidwdv-tz' ), parseInt( el.getAttribute( 'data-aidwdv-offset' ), 10 ) );
				if ( day === null || String( day ) === el.getAttribute( 'data-aidwdv-day' ) ) {
					return;
				}
				var verse = list[ ( ( day % list.length ) + list.length ) % list.length ];
				var text  = el.querySelector( '.aidwdv__text' );
				var ref   = el.querySelector( '.aidwdv__ref' );
				if ( text ) {
					text.textContent = verse[ 1 ];
				}
				if ( ref ) {
					ref.textContent = verse[ 0 ];
				}
				el.setAttribute( 'data-aidwdv-day', String( day ) );
			}
		);
	}

	// Run now, and again once every deferred verse list has loaded. Safe to repeat.
	refresh();
	document.addEventListener( 'DOMContentLoaded', refresh );
	window.addEventListener( 'load', refresh );
	// Pages left open past midnight, or restored from the back/forward cache.
	window.addEventListener( 'pageshow', refresh );
	document.addEventListener(
		'visibilitychange',
		function () {
			if ( document.visibilityState === 'visible' ) {
				refresh();
			}
		}
	);
}() );
