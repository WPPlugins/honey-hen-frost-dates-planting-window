/**
 * Honey Hen Frost Dates & Planting Window - front-end.
 * Everything runs in the visitor's browser. No data is sent anywhere.
 */
( function () {
	'use strict';

	var DAY = 86400000;

	/*
	 * Short planting list. Days are counted from the zone's average last spring
	 * frost ("spring") or first fall frost ("fall"); negative means before.
	 */
	var TASKS = [
		{ crop: 'Onions (from seed)', action: 'start', anchor: 'spring', from: -84, to: -70 },
		{ crop: 'Peppers & eggplant', action: 'start', anchor: 'spring', from: -70, to: -56 },
		{ crop: 'Tomatoes', action: 'start', anchor: 'spring', from: -56, to: -42 },
		{ crop: 'Broccoli & cabbage', action: 'start', anchor: 'spring', from: -56, to: -42 },
		{ crop: 'Peas', action: 'sow', anchor: 'spring', from: -42, to: -21 },
		{ crop: 'Spinach', action: 'sow', anchor: 'spring', from: -42, to: -14 },
		{ crop: 'Onion sets & seedlings', action: 'plant', anchor: 'spring', from: -28, to: -14 },
		{ crop: 'Potatoes', action: 'plant', anchor: 'spring', from: -28, to: -7 },
		{ crop: 'Lettuce', action: 'sow', anchor: 'spring', from: -28, to: 14 },
		{ crop: 'Broccoli & cabbage', action: 'transplant', anchor: 'spring', from: -21, to: -7 },
		{ crop: 'Carrots & beets', action: 'sow', anchor: 'spring', from: -21, to: 14 },
		{ crop: 'Tomatoes', action: 'transplant', anchor: 'spring', from: 7, to: 21 },
		{ crop: 'Beans', action: 'sow', anchor: 'spring', from: 7, to: 42 },
		{ crop: 'Sweet corn', action: 'sow', anchor: 'spring', from: 7, to: 28 },
		{ crop: 'Squash & cucumbers', action: 'sow', anchor: 'spring', from: 7, to: 28 },
		{ crop: 'Peppers & eggplant', action: 'transplant', anchor: 'spring', from: 14, to: 28 },
		{ crop: 'Fall lettuce & spinach', action: 'sow', anchor: 'fall', from: -56, to: -28 },
		{ crop: 'Garlic', action: 'plant', anchor: 'fall', from: -14, to: 14 }
	];

	function str( key, fallback ) {
		var s = window.FDPW_I18N && window.FDPW_I18N[ key ];
		return s || fallback || key;
	}

	function fmt( template, value ) {
		return String( template ).replace( /%[sd]/, String( value ) );
	}

	function midnight( d ) {
		return new Date( d.getFullYear(), d.getMonth(), d.getDate() );
	}

	/** Date for "MM-DD" in the given year. */
	function dateFor( mmdd, year ) {
		var p = String( mmdd ).split( '-' );
		return new Date( year, parseInt( p[ 0 ], 10 ) - 1, parseInt( p[ 1 ], 10 ) );
	}

	function addDays( d, n ) {
		var r = new Date( d.getTime() );
		r.setDate( r.getDate() + n );
		return r;
	}

	function daysBetween( a, b ) {
		return Math.round( ( midnight( b ) - midnight( a ) ) / DAY );
	}

	function friendly( d ) {
		try {
			return d.toLocaleDateString( undefined, { month: 'long', day: 'numeric' } );
		} catch ( e ) {
			return ( d.getMonth() + 1 ) + '/' + d.getDate();
		}
	}

	function zoneForZip( zip ) {
		var data = window.FDPW_DATA || {};
		var clean = String( zip || '' ).replace( /\D/g, '' );
		if ( clean.length < 3 ) {
			return null;
		}
		return ( data.zip3 && data.zip3[ clean.slice( 0, 3 ) ] ) || null;
	}

	/**
	 * Work out everything to show for a zone on a given day.
	 * Exposed as window.FDPW_LOGIC.compute for testing.
	 */
	function compute( zone, today ) {
		var data = window.FDPW_DATA || {};
		var z = data.zones && data.zones[ zone ];
		if ( ! z ) {
			return null;
		}
		today = midnight( today || new Date() );
		var y = today.getFullYear();
		var result = {
			zone: zone,
			lastSpring: dateFor( z.lastSpring, y ),
			firstFall: dateFor( z.firstFall, y ),
			days: z.days,
			frostFree: z.days >= 364,
			countdown: null,
			now: [],
			soon: []
		};
		if ( result.frostFree ) {
			return result;
		}

		// Countdown to the next frost milestone.
		if ( today <= result.lastSpring ) {
			result.countdown = { type: 'last', days: daysBetween( today, result.lastSpring ) };
		} else if ( today <= result.firstFall ) {
			result.countdown = { type: 'first', days: daysBetween( today, result.firstFall ) };
		} else {
			result.lastSpring = dateFor( z.lastSpring, y + 1 );
			result.firstFall = dateFor( z.firstFall, y + 1 );
			result.countdown = { type: 'last', days: daysBetween( today, result.lastSpring ) };
		}

		// Planting windows: check last year, this year and next year anchors.
		TASKS.forEach( function ( t ) {
			var best = null;
			for ( var yr = y - 1; yr <= y + 1; yr++ ) {
				var anchor = dateFor( t.anchor === 'fall' ? z.firstFall : z.lastSpring, yr );
				var start = addDays( anchor, t.from );
				var end = addDays( anchor, t.to );
				if ( today >= start && today <= end ) {
					best = { task: t, start: start, end: end, state: 'now' };
					break;
				}
				var lead = daysBetween( today, start );
				if ( lead > 0 && lead <= 21 && ( ! best || start < best.start ) ) {
					best = { task: t, start: start, end: end, state: 'soon' };
				}
			}
			if ( best ) {
				result[ best.state ].push( best );
			}
		} );
		result.soon.sort( function ( a, b ) {
			return a.start - b.start;
		} );
		return result;
	}

	function el( tag, cls, text ) {
		var n = document.createElement( tag );
		if ( cls ) {
			n.className = cls;
		}
		if ( text !== undefined ) {
			n.textContent = text;
		}
		return n;
	}

	function taskList( items, state ) {
		var ul = el( 'ul', 'fdpw-tasks' );
		items.forEach( function ( it ) {
			var li = el( 'li' );
			li.appendChild( el( 'strong', '', str( it.task.action ) + ': ' ) );
			li.appendChild( document.createTextNode( it.task.crop + ' ' ) );
			var when = state === 'now' ? fmt( str( 'until' ), friendly( it.end ) ) : fmt( str( 'from' ), friendly( it.start ) );
			li.appendChild( el( 'span', 'fdpw-when', '(' + when + ')' ) );
			ul.appendChild( li );
		} );
		return ul;
	}

	function render( box, zone, source ) {
		var out = box.querySelector( '.fdpw-result' );
		out.textContent = '';
		var r = compute( zone, new Date() );
		if ( ! r ) {
			out.appendChild( el( 'p', 'fdpw-msg', str( 'zipNotFound' ) ) );
			return;
		}
		var head = el( 'p', 'fdpw-zone-result', fmt( str( 'yourZone' ), r.zone ) );
		if ( source ) {
			head.appendChild( el( 'span', 'fdpw-source', ' (' + source + ')' ) );
		}
		out.appendChild( head );

		if ( r.frostFree ) {
			out.appendChild( el( 'p', 'fdpw-msg', fmt( str( 'frostFree' ), r.zone ) ) );
			return;
		}

		var dl = el( 'dl', 'fdpw-dates' );
		[
			[ str( 'lastFrost' ), friendly( r.lastSpring ) ],
			[ str( 'firstFrost' ), friendly( r.firstFall ) ],
			[ str( 'season' ), String( r.days ) ]
		].forEach( function ( row ) {
			var wrap = el( 'div' );
			wrap.appendChild( el( 'dt', '', row[ 0 ] ) );
			wrap.appendChild( el( 'dd', '', row[ 1 ] ) );
			dl.appendChild( wrap );
		} );
		out.appendChild( dl );

		if ( r.countdown ) {
			var text = r.countdown.days === 0 ? str( 'today' ) : fmt( str( r.countdown.type === 'last' ? 'daysToLast' : 'daysToFirst' ), r.countdown.days );
			out.appendChild( el( 'p', 'fdpw-countdown', text ) );
		}

		if ( box.getAttribute( 'data-tasks' ) === '1' ) {
			out.appendChild( el( 'h4', 'fdpw-subhead', str( 'nowTitle' ) ) );
			if ( r.now.length ) {
				out.appendChild( taskList( r.now, 'now' ) );
			} else {
				out.appendChild( el( 'p', 'fdpw-msg', str( 'nothingNow' ) ) );
			}
			if ( r.soon.length ) {
				out.appendChild( el( 'h4', 'fdpw-subhead', str( 'soonTitle' ) ) );
				out.appendChild( taskList( r.soon, 'soon' ) );
			}
		}
	}

	function setup( box ) {
		var form = box.querySelector( '.fdpw-form' );
		var zipInput = box.querySelector( '.fdpw-zip' );
		var zoneSelect = box.querySelector( '.fdpw-zone' );
		var start = box.getAttribute( 'data-zone' );

		if ( start ) {
			render( box, start, '' );
		}
		if ( ! form ) {
			return;
		}
		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			var zip = zipInput ? zipInput.value : '';
			if ( zip.replace( /\D/g, '' ).length >= 3 ) {
				var zone = zoneForZip( zip );
				if ( zone ) {
					if ( zoneSelect ) {
						zoneSelect.value = zone;
					}
					render( box, zone, str( 'fromZip' ) );
				} else {
					var out = box.querySelector( '.fdpw-result' );
					out.textContent = '';
					out.appendChild( el( 'p', 'fdpw-msg', str( 'zipNotFound' ) ) );
				}
				return;
			}
			if ( zoneSelect && zoneSelect.value ) {
				render( box, zoneSelect.value, '' );
				return;
			}
			var res = box.querySelector( '.fdpw-result' );
			res.textContent = '';
			res.appendChild( el( 'p', 'fdpw-msg', str( 'enterZip' ) ) );
		} );
		if ( zoneSelect ) {
			zoneSelect.addEventListener( 'change', function () {
				if ( zoneSelect.value ) {
					if ( zipInput ) {
						zipInput.value = '';
					}
					render( box, zoneSelect.value, '' );
				}
			} );
		}
	}

	window.FDPW_LOGIC = { compute: compute, zoneForZip: zoneForZip, tasks: TASKS };

	if ( typeof document !== 'undefined' ) {
		var boot = function () {
			var boxes = document.querySelectorAll( '.fdpw' );
			for ( var i = 0; i < boxes.length; i++ ) {
				setup( boxes[ i ] );
			}
		};
		if ( document.readyState === 'loading' ) {
			document.addEventListener( 'DOMContentLoaded', boot );
		} else {
			boot();
		}
	}
} )();
