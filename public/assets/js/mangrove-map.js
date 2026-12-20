/*
 * Mangrove distribution map on the home page (Leaflet).
 * Sites come from window.CT_MANGROVE_SITES (set in elements/mangrove-map).
 */
(function () {
    'use strict';

    function esc(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function popupHtml(s) {
        return '<div class="ct-map-popup">' +
            (s.image ? '<img src="' + esc(s.image) + '" alt="' + esc(s.name) + '">' : '') +
            '<span class="ct-map-status">' + esc(s.status) + '</span>' +
            '<h4>' + esc(s.name) + '</h4>' +
            (s.region ? '<p class="ct-map-region">' + esc(s.region) + '</p>' : '') +
            '<div class="ct-map-count"><strong>' + esc(s.count) + '</strong> mangroves</div>' +
            '<dl>' +
            (s.detail ? '<dt>Location</dt><dd>' + esc(s.detail) + '</dd>' : '') +
            (s.date ? '<dt>Date</dt><dd>' + esc(s.date) + '</dd>' : '') +
            (s.species ? '<dt>Species</dt><dd>' + esc(s.species) + '</dd>' : '') +
            '<dt>Coordinates</dt><dd>' + Number(s.lat).toFixed(4) + ', ' + Number(s.lng).toFixed(4) + '</dd>' +
            '</dl>' +
            (s.description ? '<p class="ct-map-desc">' + esc(s.description) + '</p>' : '') +
            '</div>';
    }

    function init() {
        var el = document.getElementById('ct-mangrove-map');
        var sites = window.CT_MANGROVE_SITES || [];
        if (!el || !window.L || !sites.length) return;

        // No tile provider: Indonesia is drawn from our own GeoJSON (Natural
        // Earth, public domain), styled as an infographic in Coasterra colours.
        var map = L.map(el, {
            scrollWheelZoom: false,
            zoomControl: true,
            attributionControl: true,
            minZoom: 4,
            maxZoom: 9,
            zoomSnap: 0.25,
            maxBounds: [[-16, 88], [12, 147]],
            maxBoundsViscosity: 0.8
        });
        map.attributionControl.setPrefix(false);
        map.attributionControl.addAttribution('Map data: Natural Earth');
        map.fitBounds([[-11.2, 94.8], [6.2, 141.2]]);

        fetch(el.dataset.geo)
            .then(function (r) { return r.json(); })
            .then(function (geo) {
                L.geoJSON(geo, {
                    interactive: false,
                    style: function (f) {
                        return f.properties.focus
                            ? { color: '#4E9A2F', weight: 1, fillColor: '#8CCB5E', fillOpacity: 1 }
                            : { color: '#C9D6D2', weight: 0.8, fillColor: '#E4ECE9', fillOpacity: 1 };
                    }
                }).addTo(map).bringToBack();
            })
            .catch(function () { el.classList.add('is-geo-missing'); });

        var icon = L.divIcon({
            className: 'ct-map-pin',
            html: '<span class="ct-pin-pulse"></span><span class="ct-pin-core"></span>',
            iconSize: [26, 26],
            iconAnchor: [13, 13],
            popupAnchor: [0, -12]
        });

        // Labels of nearby points would collide: put the western half's labels
        // on the left of their point and the eastern half's on the right.
        var lngs = sites.map(function (s) { return Number(s.lng); }).sort(function (a, b) { return a - b; });
        var midLng = lngs[Math.floor((lngs.length - 1) / 2)];

        var markers = sites.map(function (s) {
            var west = sites.length > 1 && Number(s.lng) <= midLng;
            return L.marker([s.lat, s.lng], { icon: icon, title: s.name })
                .addTo(map)
                .bindTooltip(esc(s.name), {
                    permanent: true,
                    direction: west ? 'left' : 'right',
                    offset: [west ? -12 : 12, 0],
                    className: 'ct-map-label'
                })
                .bindPopup(popupHtml(s), { maxWidth: 300, minWidth: 240 });
        });

        document.querySelectorAll('.ct-map-item').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var i = Number(btn.dataset.site);
                document.querySelectorAll('.ct-map-item').forEach(function (b) { b.classList.remove('is-active'); });
                btn.classList.add('is-active');
                map.flyTo([sites[i].lat, sites[i].lng], 7, { duration: 1.2 });
                setTimeout(function () { markers[i].openPopup(); }, 1250);
            });
        });

        // Leaflet measures its box on init; refresh once the section animates in.
        setTimeout(function () { map.invalidateSize(); }, 1200);
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
