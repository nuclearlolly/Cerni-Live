@if (Auth::check() && Auth::user()->hasPower('edit_data'))
    <div class="card-body" style="padding-bottom:40px;">
        <a data-toggle="tooltip" title="[ADMIN] Edit {{ __('volumes.volume') }}" href="{{ url('admin/data/volumes/edit/') . '/' . $volume->id }}" class="mb-2 float-right"><i class="fas fa-crown"></i></a>
    </div>
@endif
<div id="wrapper" style="padding-left:15px;padding-right:15px;">
    <div id="container">
        <section class="open-book" style="padding-bottom:10px;">
            <div class="card-body" style="padding:0px;">
                <div class="world-entry">
                    <div class="{{ $volume->imageUrl ? '' : '' }}">
                        <div class="card-body text-center" style="padding-top:0px;">
                            <h3 style="margin-bottom:0px;">{!! $volume->volumeName(Auth::user() ?? null, $isAdmin ?? false) !!}
                                @include('world.volumes._volume_icons', ['volume' => $volume])
                            </h3>
                            @if ($volume->book)
                                <div>
                                    <strong>In {{ __('volumes.book') }}: {!! $volume->book->displayName !!}</strong>
                                </div>
                            @endif
                        </div>
                        <article>
                            <div class="world-entry-text" style="padding-left:10px; padding-right:10px;">
                                {!! $volume->volumeDesc(Auth::user() ?? null, $isAdmin ?? false) !!}
                            </div>
                        </article>
                    </div>
                </div>
            </div>
            <div class="row">
                @if ($volume->prevNextVolume('previous'))
                    <div class="col md-1 text-left">
                        <div class="text-left img-fluid btn">
                            <a href="{{ $volume->prevNextVolume('previous')->idUrl }}"><img src="{{ $volume->book->nextImageUrl }}" alt="previous page" style="max-width: 70px;" /></a>
                        </div>
                    </div>
                @endif
                @if ($volume->prevNextVolume('next'))
                    <div class="col md-1 text-right">
                        <div class="text-right img-fluid btn">
                            <a href="{{ $volume->prevNextVolume('next')->idUrl }}"><img src="{{ $volume->book->nextImageUrl }}" alt="next page" style="max-width: 70px;" /></a>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
<!-- BOOK PAGE TURN (v4): replace the earlier version with this, at the very end of your volume template.
     Only the paper turns, the next page swaps in without reloading,
     and every page of the same book is stretched to the height of its tallest page.
     Phones and other narrow screens (where the book becomes a single scroll) are left exactly as before:
     none of this runs there. -->
<style>
    .bt-stage {
        position: absolute;
        pointer-events: none;
        z-index: 50;
        perspective: 3000px
    }

    .bt-new,
    .bt-leaf,
    .bt-face {
        position: absolute;
        top: 0;
        height: 100%
    }

    .bt-new {
        overflow: hidden
    }

    .bt-new,
    .bt-face {
        isolation: isolate
    }

    .bt-leaf {
        transform-style: preserve-3d
    }

    .bt-face {
        left: 0;
        width: 100%;
        overflow: hidden;
        backface-visibility: hidden;
        box-shadow: 0 0 18px rgba(40, 11, 0, .4)
    }

    .bt-back {
        transform: rotateY(180deg)
    }

    .open-book.bt-stretch {
        display: flex;
        flex-direction: column
    }

    .open-book.bt-stretch>.row {
        margin-top: auto
    }
</style>
<script>
    (function() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !document.querySelector('.open-book') ||
            !window.matchMedia('(min-width: 50em)').matches) return; // 50em = where your CSS turns the scroll into a book
        var book, box, links, cache = {},
            busy = false,
            crawling = false,
            shown = location.pathname + location.search;

        // Load a page in the background (kept in memory so the turn can start at once).
        function fetchDoc(url, low) {
            return fetch(url, low ? {
                    credentials: 'same-origin',
                    priority: 'low'
                } : {
                    credentials: 'same-origin'
                })
                .then(function(r) {
                    if (!r.ok) throw 0;
                    return r.text();
                })
                .then(function(t) {
                    var d = new DOMParser().parseFromString(t, 'text/html');
                    if (!d.querySelector('.open-book')) throw 0;
                    return d;
                });
        }

        function load(url) {
            return cache[url] || (cache[url] = fetchDoc(url));
        }

        // The previous / next links of a page (live document or a loaded one).
        function nbr(root) {
            var o = {};
            [].forEach.call(root.querySelectorAll('.open-book > .row a'), function(a) {
                o[a.closest('.text-right') ? 'next' : 'prev'] = a.href;
            });
            return o;
        }

        // ---- Same height for every page of a book ----
        // The first time a book is opened, its other pages are measured in the background (one request
        // each). The tallest height is remembered for 12 hours, and every page of the book gets it.
        var DAY = 12 * 3600e3;

        function read(b) {
            try {
                return JSON.parse(localStorage.getItem('bt-heights:' + b)) || {};
            } catch (e) {
                return {};
            }
        }

        function write(b, o) {
            try {
                localStorage.setItem('bt-heights:' + b, JSON.stringify(o));
            } catch (e) {}
        }

        function stretch(h) {
            var cs = getComputedStyle(book),
                extra = cs.boxSizing === 'border-box' ? 0 :
                parseFloat(cs.paddingTop) + parseFloat(cs.paddingBottom) + parseFloat(cs.borderTopWidth) + parseFloat(cs.borderBottomWidth);
            book.style.minHeight = Math.max(0, h - extra) + 'px';
        }
        // How tall a book would be at width W (waits for its images to load).
        function measure(src, W) {
            var m = src.cloneNode(true),
                host = document.querySelector('.main-content') || document.body;
            [].forEach.call(m.querySelectorAll('[id]'), function(n) {
                n.removeAttribute('id');
            });
            [].forEach.call(m.querySelectorAll('script'), function(n) {
                n.remove();
            });
            m.classList.add('bt-stretch');
            var st = m.style;
            st.position = 'absolute';
            st.visibility = 'hidden';
            st.pointerEvents = 'none';
            st.top = '0';
            st.left = '0';
            st.margin = '0';
            st.minHeight = '0';
            st.boxSizing = 'border-box';
            st.height = '';
            st.width = W + 'px';
            host.appendChild(m);
            var wait = [].filter.call(m.querySelectorAll('img'), function(i) {
                return !i.complete;
            }).map(function(i) {
                return new Promise(function(ok) {
                    i.addEventListener('load', ok);
                    i.addEventListener('error', ok);
                });
            });
            return Promise.race([Promise.all(wait), new Promise(function(ok) {
                setTimeout(ok, 2500);
            })]).then(function() {
                var h = m.offsetHeight;
                m.remove();
                return h;
            });
        }

        function crawl(src, nb, W, bucket, path) {
            var seen = {},
                rows = [],
                start = path;
            seen[path] = 1;

            function chain(dir, href, n) {
                if (!href || n > 100) return Promise.resolve();
                var p = new URL(href, location.href).pathname;
                if (seen[p]) return Promise.resolve();
                seen[p] = 1;
                return fetchDoc(href, true).then(function(d) {
                    return measure(d.querySelector('.open-book'), W).then(function(h) {
                        rows.push([p, h]);
                        if (dir === 'prev') start = p;
                        return chain(dir, nbr(d)[dir], n + 1);
                    });
                });
            }
            measure(src, W).then(function(h) {
                    rows.push([path, h]);
                })
                .then(function() {
                    return chain('prev', nb.prev, 0).catch(function() {});
                })
                .then(function() {
                    return chain('next', nb.next, 0).catch(function() {});
                })
                .then(function() {
                    var all = read(bucket);
                    rows.forEach(function(r) {
                        all[r[0]] = [r[1], start, Date.now()];
                    });
                    write(bucket, all);
                })
                .catch(function() {})
                .then(function() {
                    crawling = false;
                    settle();
                });
        }

        function settle() {
            var W = Math.round(book.getBoundingClientRect().width),
                bucket = Math.round(W / 40) * 40,
                path = location.pathname;
            var all = read(bucket),
                me = all[path];
            if (me) {
                var top = 0;
                Object.keys(all).forEach(function(k) {
                    if (all[k][1] === me[1]) top = Math.max(top, all[k][0]);
                });
                stretch(top);
            }
            if ((!me || Date.now() - me[2] > DAY) && !crawling) {
                crawling = true;
                var src = book,
                    nb = nbr(document);
                setTimeout(function() {
                    crawl(src, nb, W, bucket, path);
                }, 1500);
            }
        }

        // Find the book on screen, hook up its two buttons, and load its neighbours.
        function init(delay) {
            book = document.querySelector('.open-book');
            if (!book) return;
            box = book.parentNode;
            book.classList.add('bt-stretch');
            links = book.querySelectorAll(':scope > .row a');
            var keep = {};
            [].forEach.call(links, function(a) {
                keep[a.href] = 1;
                a.addEventListener('click', click);
            });
            Object.keys(cache).forEach(function(k) {
                if (!keep[k]) delete cache[k];
            });
            setTimeout(function() {
                [].forEach.call(links, function(a) {
                    load(a.href).catch(function() {});
                });
            }, delay);
            settle();
        }

        function click(e) {
            var a = e.currentTarget;
            if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || e.button) return;
            if (!window.matchMedia('(min-width: 50em)').matches) return; // window shrunk to phone size: normal link
            e.preventDefault();
            if (busy) return;
            busy = true;
            var next = !!a.closest('.text-right'),
                href = a.href;
            document.body.style.cursor = 'progress';
            Promise.race([load(href), new Promise(function(_, no) {
                    setTimeout(no, 3000);
                })])
                .then(function(doc) {
                    turn(next, doc, href);
                })
                .catch(function() {
                    location.href = href;
                }); // anything goes wrong: just open the page
        }

        // Swap the page's content in place (no reload), then refresh the title and buttons.
        function swap(doc) {
            var region = book.closest('.main-content'),
                fresh = doc.querySelector('.main-content');
            document.title = doc.title;
            region.replaceChildren.apply(region, [].slice.call(document.importNode(fresh, true).childNodes));
            shown = location.pathname + location.search;
            busy = false;
            document.body.style.cursor = '';
            if (window.jQuery && jQuery.fn.tooltip) jQuery('[data-toggle="tooltip"]').tooltip();
            init(0);
            var r = book.getBoundingClientRect();
            if (r.top < 0) window.scrollTo(0, window.pageYOffset + r.top - 80);
        }

        function finish(doc, href) {
            try {
                // Pages with scripts, videos or spoilers inside the book get a normal page load instead.
                if (!book.closest('.main-content') || !doc.querySelector('.main-content') ||
                    doc.querySelector('.open-book').querySelector('script, iframe, .spoiler-toggle')) throw 0;
                history.pushState(null, '', href);
                swap(doc);
            } catch (err) {
                location.href = href;
            }
        }

        function div(cls, x, w) {
            var d = document.createElement('div');
            d.className = cls;
            if (w != null) {
                d.style.left = x + 'px';
                d.style.width = w + 'px';
            }
            return d;
        }
        // A copy of a book, shifted so only the wanted half shows (left = 0 or -W/2).
        function paper(src, W, H, left) {
            var p = src.cloneNode(true);
            p.classList.add('bt-stretch');
            [].forEach.call(p.querySelectorAll('[id]'), function(n) {
                n.removeAttribute('id');
            });
            [].forEach.call(p.querySelectorAll('script'), function(n) {
                n.remove();
            });
            var st = p.style; // set one by one so the book's own inline styles (like padding-bottom) are kept
            st.position = 'absolute';
            st.top = '0';
            st.margin = '0';
            st.boxSizing = 'border-box';
            st.minHeight = '';
            st.width = W + 'px';
            st.height = H + 'px';
            st.left = left + 'px';
            return p;
        }

        function holder(cls, x, w, kid) {
            var d = div(cls, x, w);
            d.appendChild(kid);
            return d;
        }

        function turn(next, doc, href) {
            var fresh = document.importNode(doc.querySelector('.open-book'), true);
            var b = book.getBoundingClientRect(),
                c = box.getBoundingClientRect(),
                W = b.width,
                H = b.height;
            var half = W / 2;
            if (getComputedStyle(box).position === 'static') box.style.position = 'relative';
            var stage = div('bt-stage');
            stage.style.cssText += ';left:' + (b.left - c.left - box.clientLeft) + 'px;top:' + (b.top - c.top - box.clientTop) + 'px;width:' + W + 'px;height:' + H + 'px';
            box.appendChild(stage);

            // one half of the paper turns over the spine
            var under = holder('bt-new', next ? half : 0, half, paper(fresh, W, H, next ? -half : 0));
            var leaf = div('bt-leaf', next ? half : 0, half);
            leaf.appendChild(holder('bt-face', 0, null, paper(book, W, H, next ? -half : 0)));
            leaf.appendChild(holder('bt-face bt-back', 0, null, paper(fresh, W, H, next ? 0 : -half)));
            leaf.style.transformOrigin = next ? 'left center' : 'right center';
            stage.appendChild(under);
            stage.appendChild(leaf);

            var done = false;

            function go() {
                if (!done) {
                    done = true;
                    finish(doc, href);
                }
            }
            var deg = next ? -180 : 180;
            leaf.animate([{
                transform: 'rotateY(0deg)'
            }, {
                transform: 'rotateY(' + deg + 'deg)'
            }], {
                duration: 850,
                easing: 'ease-in-out',
                fill: 'forwards'
            }).finished.then(go, go);
            setTimeout(go, 1500);
        }

        init(document.readyState === 'complete' ? 300 : 800);

        // Back / Forward between pages we swapped in place.
        window.addEventListener('popstate', function() {
            if (location.pathname + location.search === shown) return;
            load(location.href).then(swap).catch(function() {
                location.reload();
            });
        });
        // Back button restoring this page from memory: remove any leftover turn.
        window.addEventListener('pageshow', function(e) {
            if (!e.persisted) return;
            [].forEach.call(document.querySelectorAll('.bt-stage'), function(s) {
                s.remove();
            });
            document.body.style.cursor = '';
            busy = false;
        });
    })();
</script>
