/**
 * Application Controller (Simplified Minimalist UI):
 * Connects PHP dataset with the 3D Globe & interactive controls.
 */
(function () {
  'use strict';

  const data = window.ISLAM_WORLD_DATA;
  if (!data) return;

  const countries = data.countries || [];
  const countryMap = new Map(countries.map(c => [c.id, c]));

  let activeCountryId = data.activeCountryId || (countries[0] ? countries[0].id : null);
  let selectedBenua = data.selectedBenua || 'asia';

  const canvas = document.getElementById('globeCanvas');
  const tooltipEl = document.getElementById('globeTooltip');

  const globe = new window.Globe3D(canvas, {
    countries,
    activeCountryId,
    tooltipEl,
    onSelectCountry: (countryId) => {
      selectCountry(countryId, { scrollIntoView: false });
    }
  });
  // Keep all 18 pins visible on the 3D globe so any country can be clicked directly
  globe.setFilterContinent('all');

  function setContinentTabUI(continentId) {
    selectedBenua = continentId;
    document.querySelectorAll('.continent-tab').forEach(btn => {
      btn.classList.toggle('active', btn.dataset.continent === continentId);
    });
    document.querySelectorAll('.country-chip').forEach(chip => {
      chip.classList.toggle('is-hidden', chip.dataset.continent !== continentId);
    });
  }

  function selectCountry(countryId, opts = {}) {
    const country = countryMap.get(countryId);
    if (!country) return;

    activeCountryId = countryId;
    globe.focusCountry(countryId);

    if (country.continent !== selectedBenua) {
      setContinentTabUI(country.continent);
    }

    document.querySelectorAll('.country-chip').forEach(el => {
      el.classList.toggle('active', el.dataset.countryId === countryId);
    });
    document.querySelectorAll('.matrix-country-item').forEach(el => {
      el.classList.toggle('active', el.dataset.countryId === countryId);
    });

    const globeFocusLabel = document.getElementById('globeFocusLabel');
    if (globeFocusLabel) {
      globeFocusLabel.innerHTML = `${country.flag} ${escapeHtml(country.name)} <small id="globeCoordsLabel">(${Number(country.lat).toFixed(2)}&deg;, ${Number(country.lng).toFixed(2)}&deg;)</small>`;
    }

    document.getElementById('detailContinentBadge').textContent = `Benua ${country.continent_name}`;
    document.getElementById('detailEraBadge').textContent = `Masuk: ${country.entry_era}`;
    document.getElementById('detailFlag').textContent = country.flag;
    document.getElementById('detailName').textContent = country.name;
    document.getElementById('detailTagline').textContent = country.tagline;
    document.getElementById('detailCapital').textContent = country.capital;
    document.getElementById('detailPop').textContent = `${country.muslim_pop} (${country.muslim_pct})`;
    document.getElementById('detailSummary').textContent = country.summary;

    document.getElementById('phaseTextMasuk').textContent = country.phases.masuk;
    document.getElementById('phaseTextPerkembangan').textContent = country.phases.perkembangan;
    document.getElementById('phaseTextSekarang').textContent = country.phases.sekarang;

    document.getElementById('detailFigures').textContent = country.figures.join(' • ');
    document.getElementById('detailLandmarks').textContent = country.landmarks.join(' • ');

    const idx = countries.findIndex(c => c.id === countryId);
    const prev = countries[(idx - 1 + countries.length) % countries.length];
    const next = countries[(idx + 1) % countries.length];

    const btnPrev = document.getElementById('btnPrevCountry');
    const btnNext = document.getElementById('btnNextCountry');
    btnPrev.href = `index.php?benua=${encodeURIComponent(prev.continent)}&negara=${encodeURIComponent(prev.id)}`;
    btnPrev.dataset.countryId = prev.id;
    document.getElementById('prevCountryLabel').textContent = prev.name;

    btnNext.href = `index.php?benua=${encodeURIComponent(next.continent)}&negara=${encodeURIComponent(next.id)}`;
    btnNext.dataset.countryId = next.id;
    document.getElementById('nextCountryLabel').textContent = next.name;

    document.getElementById('stepCounter').textContent = `${idx + 1} / ${countries.length}`;

    if (opts.pushUrl !== false) {
      const newUrl = `index.php?benua=${encodeURIComponent(country.continent)}&negara=${encodeURIComponent(country.id)}`;
      window.history.pushState({ countryId: country.id, benua: country.continent }, '', newUrl);
      document.title = `${country.name} — Perkembangan Islam Dunia`;
    }

    if (opts.scrollIntoView) {
      document.querySelector('.stage-grid').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }

  // Continent tabs
  document.querySelectorAll('.continent-tab').forEach(btn => {
    btn.addEventListener('click', () => {
      const continentId = btn.dataset.continent;
      setContinentTabUI(continentId);
      const firstInCont = countries.find(c => c.continent === continentId);
      if (firstInCont) {
        selectCountry(firstInCont.id);
      }
    });
  });

  // Country chips + bottom matrix links
  document.querySelectorAll('.country-chip, .matrix-country-item').forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault();
      const cid = link.dataset.countryId;
      const isMatrix = link.classList.contains('matrix-country-item');
      selectCountry(cid, { scrollIntoView: isMatrix });
    });
  });

  // Prev / Next buttons
  ['btnPrevCountry', 'btnNextCountry'].forEach(id => {
    const btn = document.getElementById(id);
    if (btn) {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        selectCountry(btn.dataset.countryId);
      });
    }
  });

  // Phase tabs
  document.querySelectorAll('.phase-tab').forEach(tab => {
    tab.addEventListener('click', () => {
      const phase = tab.dataset.phase;
      document.querySelectorAll('.phase-tab').forEach(t => {
        const isOn = t === tab;
        t.classList.toggle('active', isOn);
        t.setAttribute('aria-selected', String(isOn));
      });
      document.querySelectorAll('.phase-panel').forEach(panel => {
        panel.classList.toggle('active', panel.dataset.phasePanel === phase);
      });
    });
  });

  // Globe Controls
  const btnAutoRotate = document.getElementById('btnAutoRotate');
  const btnFocusActive = document.getElementById('btnFocusActive');
  const btnZoomIn = document.getElementById('btnZoomIn');
  const btnZoomOut = document.getElementById('btnZoomOut');

  if (btnAutoRotate) {
    btnAutoRotate.addEventListener('click', () => {
      const nextState = !globe.autoRotate;
      globe.setAutoRotate(nextState);
      btnAutoRotate.classList.toggle('active', nextState);
    });
  }

  if (btnFocusActive) {
    btnFocusActive.addEventListener('click', () => {
      globe.focusCountry(activeCountryId);
    });
  }

  if (btnZoomIn) {
    btnZoomIn.addEventListener('click', () => globe.setZoom(0.18));
  }

  if (btnZoomOut) {
    btnZoomOut.addEventListener('click', () => globe.setZoom(-0.18));
  }

  window.addEventListener('popstate', (e) => {
    if (e.state && e.state.countryId) {
      selectCountry(e.state.countryId, { pushUrl: false });
    }
  });

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }
})();
