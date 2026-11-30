{{-- Geographic Distribution Section --}}
<section id="about-distribution-section" class="geo" aria-labelledby="geo-title">
    {{-- Pin glyph used by the map pins and the legend icons --}}
    <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
        <symbol id="geo-pin-glyph" viewBox="0 0 16.6 25.1">
            <path fill="currentColor" d="M16.4976 8.57342C16.4383 10.1875 15.9044 11.7896 14.8841 13.1663L7.69454 22.8861L1.26429 12.6441C-0.847495 9.28549 -0.266181 4.89435 2.65236 2.20034C4.32518 0.657505 6.46072 -0.066427 8.5725 0.00478053C10.6843 0.0759881 12.7605 0.977952 14.3147 2.63946C15.8688 4.30097 16.5925 6.43718 16.5095 8.56154L16.4976 8.57342Z"/>
            <path fill="#fff" d="M8.13382 13.5192C11.043 13.5192 13.4014 11.16 13.4014 8.24983C13.4014 5.33964 11.043 2.98047 8.13382 2.98047C5.2246 2.98047 2.86621 5.33964 2.86621 8.24983C2.86621 11.16 5.2246 13.5192 8.13382 13.5192Z"/>
            <path fill="currentColor" d="M11.6094 22.094C11.028 21.9397 10.3399 21.8211 9.58058 21.7617L9.11791 22.4501C9.96025 22.4976 10.7433 22.6043 11.3721 22.7705C12.3212 23.0197 12.5466 23.2927 12.5585 23.352C12.5585 23.352 12.3093 23.6843 11.3721 23.9336C10.506 24.1591 9.35517 24.2896 8.13318 24.2896C6.91119 24.2896 5.76041 24.1709 4.89434 23.9336C3.94522 23.6843 3.70794 23.4114 3.70794 23.352C3.70794 23.2927 3.94522 23.0197 4.89434 22.7705C5.52313 22.6043 6.30614 22.4976 7.14848 22.4501L6.68577 21.7617C5.92648 21.8211 5.23838 21.9397 4.65704 22.094C3.55369 22.3907 2.99609 22.818 2.99609 23.352C2.99609 23.8861 3.55369 24.3133 4.65704 24.61C5.5943 24.8592 6.82814 25.0017 8.13318 25.0017C9.43822 25.0017 10.6721 24.8592 11.6094 24.61C12.7127 24.3133 13.2703 23.8861 13.2703 23.352C13.2703 22.818 12.7127 22.3907 11.6094 22.094Z"/>
        </symbol>
    </svg>

    {{-- Header: title + World / India switch --}}
    <div class="geo__header">
        <h2 class="geo__title" id="geo-title">Our Geographic Distribution</h2>
        <div class="geo__tabs" role="tablist" aria-label="Choose map">
            <button class="geo__tab geo__tab--world" type="button" role="tab" id="geo-tab-world"
                aria-controls="geo-panel-world" aria-selected="true">World</button>
            <button class="geo__tab geo__tab--india" type="button" role="tab" id="geo-tab-india"
                aria-controls="geo-panel-india" aria-selected="false" tabindex="-1">India</button>
        </div>
    </div>

    {{-- WORLD --}}
    <div class="geo__panel geo__panel--world" id="geo-panel-world" role="tabpanel" aria-labelledby="geo-tab-world">
        <div class="geo__stage">
            <div class="geo__canvas">
                <h3 class="geo__heading">Rooted Locally.<br class="geo__br-desktop"> Respected Globally.</h3>

                <div class="geo__map" data-map="world" aria-label="World map of locations"></div>

                <ul class="geo__legend" aria-label="Legend">
                    <li class="geo__legend-item">
                        <svg class="geo__legend-icon geo__legend-icon--global" aria-hidden="true"><use href="#geo-pin-glyph"/></svg>
                        <span class="geo__legend-text geo__legend-text--global">Global footprint spanning<br> over 60 countries</span>
                    </li>
                    <li class="geo__legend-item">
                        <svg class="geo__legend-icon geo__legend-icon--hub" aria-hidden="true"><use href="#geo-pin-glyph"/></svg>
                        <span class="geo__legend-text geo__legend-text--hub">India: Our<br class="geo__br-desktop"> Manufacturing Hub</span>
                    </li>
                </ul>

                <p class="geo__note">Locations shown may represent the facilities and presence of Polyplex, TechNova or Polyplex DigiPrint. Each site will be identified by the entity it belongs to.</p>
            </div>
        </div>
    </div>

    {{-- INDIA --}}
    <div class="geo__panel geo__panel--india" id="geo-panel-india" role="tabpanel" aria-labelledby="geo-tab-india" hidden>
        <div class="geo__stage">
            <div class="geo__canvas">
                <h3 class="geo__heading">National Scale.<br class="geo__br-desktop"> Regional Strength.</h3>

                <div class="geo__map" data-map="india" aria-label="Map of locations in India"></div>

                <div class="geo__info">
                    <div class="geo__info-intro">
                        <h4 class="geo__info-title">India: Our Manufacturing Hub</h4>
                        <p class="geo__info-text">We’re present across India, with more than<br> 700 regional partners.</p>
                    </div>
                    <ul class="geo__stats">
                        <li class="geo__stat">
                            <svg class="geo__legend-icon geo__legend-icon--global" aria-hidden="true"><use href="#geo-pin-glyph"/></svg>
                            <span>9 Manufacturing Locations</span>
                        </li>
                        <li class="geo__stat">
                            <svg class="geo__legend-icon geo__legend-icon--hub" aria-hidden="true"><use href="#geo-pin-glyph"/></svg>
                            <span>2 R&amp;D Facilities</span>
                        </li>
                        <li class="geo__stat">
                            <svg class="geo__legend-icon geo__legend-icon--distribution" aria-hidden="true"><use href="#geo-pin-glyph"/></svg>
                            <span>12 Distribution &amp; Conversion Centres</span>
                        </li>
                    </ul>
                </div>

                <p class="geo__note">Locations shown may represent the facilities and presence of Polyplex, TechNova or Polyplex DigiPrint. Each site will be identified by the entity it belongs to.</p>
            </div>
        </div>
    </div>
</section>
