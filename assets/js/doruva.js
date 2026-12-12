/**
 * Doruva Thema – small progressive enhancements (no dependencies).
 * Scroll reveal, header scroll state, counters, marquee, carousels, tabs,
 * price toggles and share links. Everything works without JavaScript;
 * motion is skipped when the visitor prefers reduced motion.
 */
( function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var io = 'IntersectionObserver' in window;

	root.classList.add( 'doruva-js' );

	function each( selector, fn, scope ) {
		Array.prototype.forEach.call( ( scope || doc ).querySelectorAll( selector ), fn );
	}

	/*
	 * Motion principle (2.0): content is never hidden while waiting for an
	 * observer. An entrance animation is only started shortly *before* an
	 * element scrolls into view; elements already on screen are left alone,
	 * and if an observer never fires the element simply stays as it is.
	 */
	function inViewport( el ) {
		var r = el.getBoundingClientRect();
		return r.top < ( window.innerHeight || root.clientHeight ) && r.bottom > 0;
	}

	function onView( el, fn ) {
		if ( ! io || inViewport( el ) ) {
			return false;
		}
		var obs = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					obs.disconnect();
					// After a fast jump the element is already well inside the
					// viewport (or taller than it): animating now would blank
					// visible content, so leave it as it is.
					var vh = window.innerHeight || root.clientHeight;
					var r = entry.boundingClientRect;
					if ( r.top < vh * 0.85 || r.height > vh * 0.9 ) {
						return;
					}
					fn( entry.target );
				}
			} );
		}, { rootMargin: '0px 0px 12% 0px' } );
		obs.observe( el );
		return true;
	}

	function replay( el, cls ) {
		el.classList.remove( cls );
		void el.offsetWidth; // Restart the animation from its first frame.
		el.classList.add( cls );
	}

	/* Header state ------------------------------------------------------ */
	var header = doc.querySelector( '.wp-site-blocks > header' );
	if ( header ) {
		var ticking = false;
		var update = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > 24 );
			ticking = false;
		};
		window.addEventListener( 'scroll', function () {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( update );
			}
		}, { passive: true } );
		update();
	}

	/* Scroll reveal ----------------------------------------------------- */
	if ( ! reduce && io ) {
		var sel = [
			'.wp-block-post-content > .alignfull:not(:first-child) > *',
			'.wp-block-post-content .is-layout-grid > *',
			'.wp-block-post-content .wp-block-columns > .wp-block-column',
			'.doruva-reveal'
		].join( ',' );
		each( sel, function ( el ) {
			if ( el.closest( '.doruva-carousel, .doruva-marquee, .doruva-no-reveal, .doruva-hscroll, .doruva-stack-cards' ) || el.classList.contains( 'doruva-r' ) || el.classList.contains( 'doruva-split' ) || el.classList.contains( 'doruva-clip' ) ) {
				return;
			}
			var index = Array.prototype.indexOf.call( el.parentNode.children, el );
			el.style.setProperty( '--doruva-delay', Math.min( index, 6 ) * 80 + 'ms' );
			onView( el, function ( t ) {
				t.classList.add( 'doruva-r' );
				replay( t, 'is-in' );
			} );
		} );
	}

	/* Counters: animate the first number in the text -------------------- */
	each( '.doruva-counter', function ( el ) {
		var text = el.textContent;
		var match = text.match( /\d+(?:[.,]\d+)?/ );
		if ( ! match || reduce ) {
			return;
		}
		var raw = match[ 0 ];
		var sep = raw.indexOf( ',' ) > -1 ? ',' : '.';
		var decimals = raw.indexOf( sep ) > -1 && raw.split( sep )[ 1 ].length < 3 ? raw.split( sep )[ 1 ].length : 0;
		var target = decimals ? parseFloat( raw.replace( ',', '.' ) ) : parseInt( raw.replace( /[.,]/g, '' ), 10 );
		var thousands = ! decimals && raw.length > 3;
		var fmt = function ( v ) {
			var s = decimals ? v.toFixed( decimals ).replace( '.', sep ) : String( Math.round( v ) );
			if ( thousands ) {
				s = s.replace( /\B(?=(\d{3})+(?!\d))/g, sep === ',' ? ',' : '.' );
			}
			return text.replace( raw, s );
		};
		onView( el, function () {
			el.textContent = fmt( 0 );
			var start = null;
			var step = function ( ts ) {
				start = start || ts;
				var p = Math.min( ( ts - start ) / 1400, 1 );
				el.textContent = fmt( target * ( 1 - Math.pow( 1 - p, 3 ) ) );
				if ( p < 1 ) {
					window.requestAnimationFrame( step );
				} else {
					el.textContent = text;
				}
			};
			window.requestAnimationFrame( step );
		} );
	} );

	/* Marquee: duplicate items for a seamless loop ---------------------- */
	each( '.doruva-marquee', function ( el ) {
		var track = doc.createElement( 'div' );
		track.className = 'doruva-marquee__track';
		while ( el.firstChild ) {
			track.appendChild( el.firstChild );
		}
		var copy = track.cloneNode( true );
		copy.setAttribute( 'aria-hidden', 'true' );
		each( 'a', function ( a ) {
			a.setAttribute( 'tabindex', '-1' );
		}, copy );
		var wrap = doc.createElement( 'div' );
		wrap.className = 'doruva-marquee__inner';
		wrap.appendChild( track );
		wrap.appendChild( copy );
		el.appendChild( wrap );
	} );

	/* Carousel ---------------------------------------------------------- */
	var labels = window.doruvaThema || { prev: 'Previous', next: 'Next', slide: 'Slide %1$s of %2$s' };
	each( '.doruva-carousel', function ( el ) {
		var slides = Array.prototype.slice.call( el.children );
		if ( slides.length < 2 ) {
			return;
		}
		el.setAttribute( 'tabindex', '0' );
		el.setAttribute( 'role', 'region' );
		el.setAttribute( 'aria-roledescription', 'carousel' );
		slides.forEach( function ( s, i ) {
			s.setAttribute( 'role', 'group' );
			s.setAttribute( 'aria-roledescription', 'slide' );
			s.setAttribute( 'aria-label', labels.slide.replace( '%1$s', i + 1 ).replace( '%2$s', slides.length ) );
		} );
		var nav = doc.createElement( 'div' );
		nav.className = 'doruva-carousel__nav';
		var go = function ( dir ) {
			var w = slides[ 0 ].getBoundingClientRect().width + 24;
			var atEnd = el.scrollLeft + el.clientWidth >= el.scrollWidth - 8;
			if ( dir > 0 && atEnd ) {
				el.scrollTo( { left: 0, behavior: reduce ? 'auto' : 'smooth' } );
			} else {
				el.scrollBy( { left: dir * w, behavior: reduce ? 'auto' : 'smooth' } );
			}
		};
		[ [ -1, labels.prev ], [ 1, labels.next ] ].forEach( function ( b ) {
			var btn = doc.createElement( 'button' );
			btn.type = 'button';
			btn.className = 'doruva-carousel__btn doruva-carousel__btn--' + ( b[ 0 ] < 0 ? 'prev' : 'next' );
			btn.setAttribute( 'aria-label', b[ 1 ] );
			btn.addEventListener( 'click', function () {
				go( b[ 0 ] );
			} );
			nav.appendChild( btn );
		} );
		el.parentNode.insertBefore( nav, el.nextSibling );
		if ( ! reduce ) {
			var paused = false;
			var pause = function () {
				paused = true;
			};
			var resume = function () {
				paused = false;
			};
			[ el, nav ].forEach( function ( n ) {
				n.addEventListener( 'mouseenter', pause );
				n.addEventListener( 'mouseleave', resume );
				n.addEventListener( 'focusin', pause );
				n.addEventListener( 'focusout', resume );
			} );
			window.setInterval( function () {
				if ( ! paused && ! doc.hidden ) {
					go( 1 );
				}
			}, 6000 );
		}
	} );

	/* Tabs: each .doruva-tab panel starts with a heading used as its label */
	var tabCount = 0;
	each( '.doruva-tabs', function ( el ) {
		var panels = Array.prototype.filter.call( el.children, function ( c ) {
			return c.classList.contains( 'doruva-tab' );
		} );
		if ( panels.length < 2 ) {
			return;
		}
		var list = doc.createElement( 'div' );
		list.className = 'doruva-tabs__list';
		list.setAttribute( 'role', 'tablist' );
		var buttons = panels.map( function ( panel, i ) {
			var id = 'doruva-tab-' + ( ++tabCount );
			var heading = panel.querySelector( 'h2, h3, h4' );
			var btn = doc.createElement( 'button' );
			btn.type = 'button';
			btn.id = id;
			btn.setAttribute( 'role', 'tab' );
			btn.textContent = heading ? heading.textContent : String( i + 1 );
			panel.id = panel.id || id + '-panel';
			panel.setAttribute( 'role', 'tabpanel' );
			panel.setAttribute( 'aria-labelledby', id );
			btn.setAttribute( 'aria-controls', panel.id );
			list.appendChild( btn );
			return btn;
		} );
		var select = function ( i, focus ) {
			buttons.forEach( function ( b, k ) {
				b.setAttribute( 'aria-selected', k === i ? 'true' : 'false' );
				b.tabIndex = k === i ? 0 : -1;
				panels[ k ].hidden = k !== i;
			} );
			if ( focus ) {
				buttons[ i ].focus();
			}
		};
		list.addEventListener( 'click', function ( e ) {
			var i = buttons.indexOf( e.target );
			if ( i > -1 ) {
				select( i );
			}
		} );
		list.addEventListener( 'keydown', function ( e ) {
			var i = buttons.indexOf( doc.activeElement );
			if ( 'ArrowRight' === e.key || 'ArrowLeft' === e.key ) {
				e.preventDefault();
				select( ( i + ( 'ArrowRight' === e.key ? 1 : -1 ) + buttons.length ) % buttons.length, true );
			}
		} );
		el.insertBefore( list, el.firstChild );
		el.classList.add( 'is-ready' );
		select( 0 );
	} );

	/* Price toggle: two buttons inside .doruva-toggle switch .is-alt ------ */
	each( '.doruva-toggle', function ( el ) {
		var scope = el.closest( '.doruva-pricing' ) || el.parentNode;
		var links = el.querySelectorAll( 'a' );
		if ( links.length !== 2 ) {
			return;
		}
		Array.prototype.forEach.call( links, function ( a, i ) {
			a.setAttribute( 'role', 'button' );
			a.setAttribute( 'aria-pressed', i === 0 ? 'true' : 'false' );
			a.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				scope.classList.toggle( 'is-alt', i === 1 );
				links[ 0 ].setAttribute( 'aria-pressed', i === 0 ? 'true' : 'false' );
				links[ 1 ].setAttribute( 'aria-pressed', i === 1 ? 'true' : 'false' );
			} );
		} );
		scope.classList.add( 'has-toggle' );
	} );

	/* Share links -------------------------------------------------------- */
	each( '.doruva-share a', function ( a ) {
		var url = encodeURIComponent( window.location.href );
		var title = encodeURIComponent( doc.title );
		var map = {
			x: 'https://x.com/intent/post?url=' + url + '&text=' + title,
			linkedin: 'https://www.linkedin.com/sharing/share-offsite/?url=' + url,
			whatsapp: 'https://wa.me/?text=' + title + '%20' + url,
			mail: 'mailto:?subject=' + title + '&body=' + url
		};
		map.eposta = map.email = map.mail;
		var key = ( a.textContent || '' ).trim().toLowerCase().replace( /[^a-z]/g, '' );
		if ( map[ key ] ) {
			a.href = map[ key ];
			a.rel = 'noopener';
			if ( 0 !== a.href.indexOf( 'mailto:' ) ) {
				a.target = '_blank';
			}
		}
	} );

	/* Split-text headings: words rise one after another ------------------ */
	if ( ! reduce && io ) {
		each( '.doruva-split', function ( el ) {
			var n = 0;
			var wrap = function ( node ) {
				Array.prototype.slice.call( node.childNodes ).forEach( function ( child ) {
					if ( 3 === child.nodeType ) {
						var frag = doc.createDocumentFragment();
						child.textContent.split( /(\s+)/ ).forEach( function ( part ) {
							if ( ! part ) {
								return;
							}
							if ( /^\s+$/.test( part ) ) {
								frag.appendChild( doc.createTextNode( part ) );
								return;
							}
							var outer = doc.createElement( 'span' );
							var inner = doc.createElement( 'span' );
							outer.className = 'doruva-w';
							inner.textContent = part;
							inner.style.setProperty( '--i', n++ );
							outer.appendChild( inner );
							frag.appendChild( outer );
						} );
						node.replaceChild( frag, child );
					} else if ( 1 === child.nodeType && ! /^(BR|SVG)$/.test( child.nodeName ) ) {
						wrap( child );
					}
				} );
			};
			onView( el, function ( t ) {
				wrap( t );
				t.classList.add( 'is-split' );
				replay( t, 'is-in' );
			} );
		} );

		/* Clip-path wipe for images */
		each( '.doruva-clip', function ( el ) {
			onView( el, function ( t ) {
				t.classList.add( 'is-armed' );
				replay( t, 'is-in' );
			} );
		} );
	}

	/* Light parallax: images inside .doruva-parallax drift a little ------- */
	var para = doc.querySelectorAll( '.doruva-parallax img' );
	if ( para.length && ! reduce ) {
		var tickP = false;
		var runP = function () {
			var vh = window.innerHeight;
			Array.prototype.forEach.call( para, function ( img ) {
				var r = img.parentNode.getBoundingClientRect();
				if ( r.bottom < 0 || r.top > vh ) {
					return;
				}
				var p = ( r.top + r.height / 2 - vh / 2 ) / vh;
				img.style.transform = 'translate3d(0,' + ( p * -48 ).toFixed( 1 ) + 'px,0) scale(1.12)';
			} );
			tickP = false;
		};
		window.addEventListener( 'scroll', function () {
			if ( ! tickP ) {
				tickP = true;
				window.requestAnimationFrame( runP );
			}
		}, { passive: true } );
		runP();
	}

	/* Horizontal scroll: a sticky stage whose track moves with vertical scroll */
	var hs = doc.querySelectorAll( '.doruva-hscroll' );
	if ( hs.length && ! reduce ) {
		var wide = window.matchMedia( '(min-width: 900px)' );
		var setup = function () {
			Array.prototype.forEach.call( hs, function ( el ) {
				var track = el.querySelector( '.doruva-hscroll__track' );
				if ( ! track ) {
					return;
				}
				if ( ! wide.matches ) {
					el.classList.remove( 'is-pinned' );
					el.style.height = '';
					track.style.transform = '';
					return;
				}
				el.classList.add( 'is-pinned' );
				var dist = track.scrollWidth - track.clientWidth;
				el.style.height = ( window.innerHeight + Math.max( dist, 0 ) ) + 'px';
				el.doruvaDist = Math.max( dist, 0 );
			} );
		};
		var move = function () {
			Array.prototype.forEach.call( hs, function ( el ) {
				if ( ! el.classList.contains( 'is-pinned' ) ) {
					return;
				}
				var r = el.getBoundingClientRect();
				var p = Math.min( Math.max( -r.top / Math.max( el.offsetHeight - window.innerHeight, 1 ), 0 ), 1 );
				el.querySelector( '.doruva-hscroll__track' ).style.transform = 'translate3d(' + ( -p * el.doruvaDist ).toFixed( 1 ) + 'px,0,0)';
			} );
		};
		setup();
		move();
		window.addEventListener( 'resize', function () {
			setup();
			move();
		} );
		window.addEventListener( 'load', setup );
		window.addEventListener( 'scroll', function () {
			window.requestAnimationFrame( move );
		}, { passive: true } );
	}

	/* Custom cursor ring (pointer: fine only; the system cursor stays) ---- */
	if ( doc.querySelector( '.doruva-cursor-on' ) && ! reduce && window.matchMedia( '(pointer: fine)' ).matches ) {
		var ring = doc.createElement( 'div' );
		ring.className = 'doruva-cursor';
		ring.setAttribute( 'aria-hidden', 'true' );
		doc.body.appendChild( ring );
		var cx = 0;
		var cy = 0;
		var tx = 0;
		var ty = 0;
		doc.addEventListener( 'mousemove', function ( e ) {
			tx = e.clientX;
			ty = e.clientY;
			ring.classList.add( 'is-on' );
			ring.classList.toggle( 'is-link', !! e.target.closest( 'a, button, .doruva-carousel, .doruva-lightbox figure' ) );
		}, { passive: true } );
		doc.addEventListener( 'mouseleave', function () {
			ring.classList.remove( 'is-on' );
		} );
		var loop = function () {
			cx += ( tx - cx ) * 0.2;
			cy += ( ty - cy ) * 0.2;
			ring.style.transform = 'translate3d(' + cx.toFixed( 1 ) + 'px,' + cy.toFixed( 1 ) + 'px,0)';
			window.requestAnimationFrame( loop );
		};
		loop();
	}

	/* Magnetic buttons ---------------------------------------------------- */
	if ( ! reduce && window.matchMedia( '(pointer: fine)' ).matches ) {
		each( '.doruva-magnetic .wp-block-button__link', function ( b ) {
			b.addEventListener( 'mousemove', function ( e ) {
				var r = b.getBoundingClientRect();
				b.style.transform = 'translate(' + ( ( e.clientX - r.left - r.width / 2 ) * 0.25 ).toFixed( 1 ) + 'px,' + ( ( e.clientY - r.top - r.height / 2 ) * 0.35 ).toFixed( 1 ) + 'px)';
			} );
			b.addEventListener( 'mouseleave', function () {
				b.style.transform = '';
			} );
		} );
	}

	/* Lightbox for galleries marked .doruva-lightbox ---------------------- */
	var boxes = doc.querySelectorAll( '.doruva-lightbox' );
	if ( boxes.length && 'HTMLDialogElement' in window ) {
		var dlg = doc.createElement( 'dialog' );
		dlg.className = 'doruva-lb';
		dlg.setAttribute( 'aria-label', labels.gallery || 'Gallery' );
		dlg.innerHTML = '<figure class="doruva-lb__fig"><img alt=""><figcaption></figcaption></figure><button type="button" class="doruva-lb__btn doruva-lb__prev"></button><button type="button" class="doruva-lb__btn doruva-lb__next"></button><button type="button" class="doruva-lb__btn doruva-lb__close"></button><p class="doruva-lb__count" aria-live="polite"></p>';
		doc.body.appendChild( dlg );
		var lbImg = dlg.querySelector( 'img' );
		var lbCap = dlg.querySelector( 'figcaption' );
		var lbCount = dlg.querySelector( '.doruva-lb__count' );
		dlg.querySelector( '.doruva-lb__prev' ).setAttribute( 'aria-label', labels.prev );
		dlg.querySelector( '.doruva-lb__next' ).setAttribute( 'aria-label', labels.next );
		dlg.querySelector( '.doruva-lb__close' ).setAttribute( 'aria-label', labels.close || 'Close' );
		var list = [];
		var idx = 0;
		var opener = null;
		var largest = function ( img ) {
			var best = img.currentSrc || img.src;
			var max = 0;
			( img.getAttribute( 'srcset' ) || '' ).split( ',' ).forEach( function ( c ) {
				var p = c.trim().split( /\s+/ );
				var w = parseInt( p[ 1 ], 10 ) || 0;
				if ( w > max && w <= 1600 ) {
					max = w;
					best = p[ 0 ];
				}
			} );
			return best;
		};
		var show = function ( i ) {
			idx = ( i + list.length ) % list.length;
			var img = list[ idx ];
			lbImg.src = largest( img );
			lbImg.alt = img.alt;
			var cap = img.closest( 'figure' ) && img.closest( 'figure' ).querySelector( 'figcaption' );
			lbCap.textContent = cap ? cap.textContent : '';
			lbCount.textContent = ( idx + 1 ) + ' / ' + list.length;
		};
		Array.prototype.forEach.call( boxes, function ( box ) {
			Array.prototype.forEach.call( box.querySelectorAll( 'figure img' ), function ( img ) {
				var i = list.push( img ) - 1;
				img.setAttribute( 'tabindex', '0' );
				img.setAttribute( 'role', 'button' );
				img.setAttribute( 'aria-haspopup', 'dialog' );
				var open = function () {
					opener = img;
					show( i );
					dlg.showModal();
				};
				img.addEventListener( 'click', open );
				img.addEventListener( 'keydown', function ( e ) {
					if ( 'Enter' === e.key || ' ' === e.key ) {
						e.preventDefault();
						open();
					}
				} );
			} );
		} );
		dlg.querySelector( '.doruva-lb__prev' ).addEventListener( 'click', function () {
			show( idx - 1 );
		} );
		dlg.querySelector( '.doruva-lb__next' ).addEventListener( 'click', function () {
			show( idx + 1 );
		} );
		dlg.querySelector( '.doruva-lb__close' ).addEventListener( 'click', function () {
			dlg.close();
		} );
		dlg.addEventListener( 'click', function ( e ) {
			if ( e.target === dlg ) {
				dlg.close();
			}
		} );
		dlg.addEventListener( 'keydown', function ( e ) {
			if ( 'ArrowRight' === e.key ) {
				show( idx + 1 );
			} else if ( 'ArrowLeft' === e.key ) {
				show( idx - 1 );
			}
		} );
		dlg.addEventListener( 'close', function () {
			if ( opener ) {
				opener.focus();
			}
		} );
	}

	/* Magnetic primary buttons (fine pointers only, max 8px) ------------ */
	if ( ! reduce && window.matchMedia && window.matchMedia( '(pointer: fine)' ).matches ) {
		each( '.doruva-masthead__cta .wp-block-button__link, .doruva-blocks-hero .wp-block-button__link, .doruva-magnetic .wp-block-button__link', function ( btn ) {
			var frame = 0;
			btn.classList.add( 'doruva-magnetic-target' );
			btn.addEventListener( 'pointermove', function ( e ) {
				var r = btn.getBoundingClientRect();
				var x = ( e.clientX - r.left - r.width / 2 ) / r.width;
				var y = ( e.clientY - r.top - r.height / 2 ) / r.height;
				window.cancelAnimationFrame( frame );
				frame = window.requestAnimationFrame( function () {
					btn.style.transform = 'translate(' + ( x * 8 ).toFixed( 2 ) + 'px,' + ( y * 6 ).toFixed( 2 ) + 'px)';
				} );
			} );
			btn.addEventListener( 'pointerleave', function () {
				window.cancelAnimationFrame( frame );
				btn.style.transform = '';
			} );
		} );
	}
}() );
