/**
 * Interactive 3D Spherical Globe Engine (Canvas 2D High-DPI)
 * Zero external CDN dependencies - works smoothly online & offline.
 * Features:
 * - True 3D spherical rotation + smooth quaternion-style ease-out flight to [lat, lng]
 * - Horizon-clipped world landmass polygons + lat/lng graticule
 * - Animated 3D Great-Circle spread arc from Makkah to the active country
 * - Pulsing 3D beacon pin for the active country ("titik negara yang sedang dibahas")
 * - Drag-to-rotate with inertia, zoom controls, hover tooltips & direct pin click selection
 */
(function (global) {
  'use strict';

  const DEG2RAD = Math.PI / 180;
  const MAKKAH = { lat: 21.4225, lng: 39.8262, name: 'Makkah' };

  function clamp(val, min, max) {
    return Math.max(min, Math.min(max, val));
  }

  // Convert lat/lng (degrees) into 3D unit sphere vector (x right, y up, z toward viewer at lat=0,lng=0)
  function latLngToVec3(lat, lng) {
    const phi = lat * DEG2RAD;
    const lambda = lng * DEG2RAD;
    const cosPhi = Math.cos(phi);
    return {
      x: cosPhi * Math.sin(lambda),
      y: Math.sin(phi),
      z: cosPhi * Math.cos(lambda)
    };
  }

  // Rotate vector by yaw (around Y) then pitch (around X)
  function rotateVec3(v, yaw, pitch) {
    // Rotate around Y by -yaw so that target lng faces +Z
    const cosY = Math.cos(-yaw);
    const sinY = Math.sin(-yaw);
    const x1 = v.x * cosY + v.z * sinY;
    const z1 = -v.x * sinY + v.z * cosY;
    const y1 = v.y;

    // Rotate around X by pitch so that target lat faces +Z
    const cosP = Math.cos(pitch);
    const sinP = Math.sin(pitch);
    const y2 = y1 * cosP - z1 * sinP;
    const z2 = y1 * sinP + z1 * cosP;

    return { x: x1, y: y2, z: z2 };
  }

  // Interpolate shortest angle difference
  function shortestAngleDiff(from, to) {
    let diff = (to - from) % (Math.PI * 2);
    if (diff > Math.PI) diff -= Math.PI * 2;
    if (diff < -Math.PI) diff += Math.PI * 2;
    return diff;
  }

  // Spherical linear interpolation between two lat/lng points for great-circle arcs
  function slerpLatLng(a, b, t) {
    const v1 = latLngToVec3(a.lat, a.lng);
    const v2 = latLngToVec3(b.lat, b.lng);
    const dot = clamp(v1.x * v2.x + v1.y * v2.y + v1.z * v2.z, -1, 1);
    const omega = Math.acos(dot);
    if (omega < 0.0001) return v1;
    const sinOmega = Math.sin(omega);
    const s1 = Math.sin((1 - t) * omega) / sinOmega;
    const s2 = Math.sin(t * omega) / sinOmega;
    return {
      x: s1 * v1.x + s2 * v2.x,
      y: s1 * v1.y + s2 * v2.y,
      z: s1 * v1.z + s2 * v2.z
    };
  }

  class Globe3D {
    constructor(canvas, options = {}) {
      this.canvas = canvas;
      this.ctx = canvas.getContext('2d');
      this.countries = options.countries || [];
      this.onSelectCountry = options.onSelectCountry || function () {};
      this.tooltipEl = options.tooltipEl || null;

      this.activeCountryId = options.activeCountryId || (this.countries[0] ? this.countries[0].id : null);
      this.filterContinent = 'all';

      // Camera spherical angles (radians)
      this.yaw = 39.8 * DEG2RAD;
      this.pitch = 21.4 * DEG2RAD;
      this.targetYaw = this.yaw;
      this.targetPitch = this.pitch;
      this.isFlying = false;

      // Zoom & interaction
      this.zoom = 1.0;
      this.targetZoom = 1.0;
      this.autoRotate = false;
      this.isDragging = false;
      this.dragMoved = false;
      this.lastPointer = { x: 0, y: 0 };
      this.velocity = { yaw: 0, pitch: 0 };
      this.hoveredCountry = null;

      // Stars & animation clock
      this.stars = this._generateStars(150);
      this.projectedPins = [];
      this.time = 0;

      // Pre-subdivide & convert landmasses into 3D vectors so horizon rims curve smoothly
      this.landPolygons3D = (global.WORLD_LAND_POLYGONS || []).map(poly =>
        this._subdividePoly(poly, 6).map(([lng, lat]) => latLngToVec3(lat, lng))
      );

      this._bindEvents();
      this.resize();
      if (this.activeCountryId) {
        this.focusCountry(this.activeCountryId, true);
      }
      this._animate();
    }

    _subdividePoly(poly, maxStepDeg) {
      const out = [];
      for (let i = 0; i < poly.length; i++) {
        const a = poly[i];
        const b = poly[(i + 1) % poly.length];
        out.push(a);
        const dlng = b[0] - a[0];
        const dlat = b[1] - a[1];
        const dist = Math.hypot(dlng, dlat);
        if (dist > maxStepDeg && dist < 160) {
          const steps = Math.ceil(dist / maxStepDeg);
          for (let s = 1; s < steps; s++) {
            const t = s / steps;
            out.push([a[0] + dlng * t, a[1] + dlat * t]);
          }
        }
      }
      return out;
    }

    _generateStars(count) {
      const stars = [];
      for (let i = 0; i < count; i++) {
        stars.push({
          x: Math.random(),
          y: Math.random(),
          r: 0.5 + Math.random() * 1.4,
          alpha: 0.2 + Math.random() * 0.65,
          phase: Math.random() * Math.PI * 2
        });
      }
      return stars;
    }

    resize() {
      const rect = this.canvas.parentElement.getBoundingClientRect();
      const dpr = Math.min(window.devicePixelRatio || 1, 2);
      this.width = Math.max(280, rect.width);
      this.height = Math.max(320, rect.height);
      this.canvas.width = Math.round(this.width * dpr);
      this.canvas.height = Math.round(this.height * dpr);
      this.ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    setFilterContinent(continentId) {
      this.filterContinent = continentId || 'all';
    }

    setAutoRotate(enabled) {
      this.autoRotate = Boolean(enabled);
    }

    setZoom(delta) {
      this.targetZoom = clamp(this.targetZoom + delta, 0.78, 1.85);
    }

    resetZoom() {
      this.targetZoom = 1.0;
    }

    focusLatLng(lat, lng, instant = false) {
      const yaw = lng * DEG2RAD;
      const pitch = clamp(lat * DEG2RAD, -72 * DEG2RAD, 72 * DEG2RAD);
      if (instant) {
        this.yaw = yaw;
        this.pitch = pitch;
        this.targetYaw = yaw;
        this.targetPitch = pitch;
        this.isFlying = false;
      } else {
        this.targetYaw = yaw;
        this.targetPitch = pitch;
        this.isFlying = true;
        this.velocity.yaw = 0;
        this.velocity.pitch = 0;
      }
    }

    focusCountry(countryId, instant = false) {
      this.activeCountryId = countryId;
      const country = this.countries.find(c => c.id === countryId);
      if (country) {
        this.focusLatLng(country.lat, country.lng, instant);
      }
    }

    _bindEvents() {
      window.addEventListener('resize', () => this.resize());

      const getPos = (e) => {
        const rect = this.canvas.getBoundingClientRect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;
        return { x: clientX - rect.left, y: clientY - rect.top };
      };

      const onDown = (e) => {
        const pos = getPos(e);
        this.isDragging = true;
        this.dragMoved = false;
        this.isFlying = false;
        this.lastPointer = pos;
        this.velocity = { yaw: 0, pitch: 0 };
        this.canvas.style.cursor = 'grabbing';
      };

      const onMove = (e) => {
        const pos = getPos(e);
        if (this.isDragging) {
          const dx = pos.x - this.lastPointer.x;
          const dy = pos.y - this.lastPointer.y;
          if (Math.abs(dx) > 2 || Math.abs(dy) > 2) {
            this.dragMoved = true;
          }
          const sensitivity = 0.0055 / this.zoom;
          this.yaw -= dx * sensitivity;
          this.pitch = clamp(this.pitch + dy * sensitivity, -78 * DEG2RAD, 78 * DEG2RAD);
          this.velocity.yaw = -dx * sensitivity * 0.55;
          this.velocity.pitch = dy * sensitivity * 0.55;
          this.lastPointer = pos;
          this._hideTooltip();
        } else {
          this._updateHover(pos.x, pos.y);
        }
      };

      const onUp = (e) => {
        if (!this.isDragging) return;
        this.isDragging = false;
        this.canvas.style.cursor = this.hoveredCountry ? 'pointer' : 'grab';
        if (!this.dragMoved) {
          const rect = this.canvas.getBoundingClientRect();
          const cx = (e.changedTouches ? e.changedTouches[0].clientX : e.clientX) - rect.left;
          const cy = (e.changedTouches ? e.changedTouches[0].clientY : e.clientY) - rect.top;
          const hit = this._hitTestPin(cx, cy);
          if (hit) {
            this.onSelectCountry(hit.id);
          }
        }
      };

      this.canvas.addEventListener('mousedown', onDown);
      window.addEventListener('mousemove', onMove);
      window.addEventListener('mouseup', onUp);

      this.canvas.addEventListener('touchstart', onDown, { passive: true });
      window.addEventListener('touchmove', onMove, { passive: true });
      window.addEventListener('touchend', onUp);

      this.canvas.addEventListener('mouseleave', () => {
        if (!this.isDragging) {
          this.hoveredCountry = null;
          this._hideTooltip();
        }
      });

      this.canvas.addEventListener('wheel', (e) => {
        e.preventDefault();
        this.setZoom(e.deltaY > 0 ? -0.1 : 0.1);
      }, { passive: false });
    }

    _hitTestPin(x, y) {
      let best = null;
      let minDist = 20;
      for (const pin of this.projectedPins) {
        const dx = pin.x - x;
        const dy = pin.y - y;
        const dist = Math.hypot(dx, dy);
        if (dist < minDist) {
          minDist = dist;
          best = pin.country;
        }
      }
      return best;
    }

    _updateHover(x, y) {
      const hit = this._hitTestPin(x, y);
      this.hoveredCountry = hit;
      this.canvas.style.cursor = hit ? 'pointer' : 'grab';
      if (hit && this.tooltipEl) {
        this.tooltipEl.innerHTML = `
          <div class="globe-tip-title">${hit.flag} ${hit.name}</div>
          <div class="globe-tip-sub">${hit.continent_name} • ${hit.entry_era}</div>
        `;
        this.tooltipEl.style.left = `${clamp(x + 14, 10, this.width - 210)}px`;
        this.tooltipEl.style.top = `${clamp(y - 18, 10, this.height - 64)}px`;
        this.tooltipEl.classList.add('visible');
      } else {
        this._hideTooltip();
      }
    }

    _hideTooltip() {
      if (this.tooltipEl) {
        this.tooltipEl.classList.remove('visible');
      }
    }

    _animate() {
      this.time += 0.016;

      // Smooth zoom
      this.zoom += (this.targetZoom - this.zoom) * 0.12;

      // Smooth flight or inertia or auto-rotate
      if (this.isFlying) {
        const dyaw = shortestAngleDiff(this.yaw, this.targetYaw);
        const dpitch = this.targetPitch - this.pitch;
        this.yaw += dyaw * 0.095;
        this.pitch += dpitch * 0.095;
        if (Math.abs(dyaw) < 0.002 && Math.abs(dpitch) < 0.002) {
          this.yaw = this.targetYaw;
          this.pitch = this.targetPitch;
          this.isFlying = false;
        }
      } else if (!this.isDragging) {
        if (Math.abs(this.velocity.yaw) > 0.0001 || Math.abs(this.velocity.pitch) > 0.0001) {
          this.yaw += this.velocity.yaw;
          this.pitch = clamp(this.pitch + this.velocity.pitch, -78 * DEG2RAD, 78 * DEG2RAD);
          this.velocity.yaw *= 0.92;
          this.velocity.pitch *= 0.92;
        } else if (this.autoRotate) {
          this.yaw += 0.0032;
        }
      }

      this._draw();
      requestAnimationFrame(() => this._animate());
    }

    _draw() {
      const ctx = this.ctx;
      const w = this.width;
      const h = this.height;
      const cx = w * 0.5;
      const cy = h * 0.5;
      const radius = Math.min(w, h) * 0.37 * this.zoom;

      ctx.clearRect(0, 0, w, h);

      // 1. Subtle starfield
      for (const s of this.stars) {
        const twinkle = 0.65 + 0.35 * Math.sin(this.time * 1.4 + s.phase);
        ctx.fillStyle = `rgba(226, 232, 240, ${(s.alpha * twinkle).toFixed(3)})`;
        ctx.beginPath();
        ctx.arc(s.x * w, s.y * h, s.r, 0, Math.PI * 2);
        ctx.fill();
      }

      // 2. Outer atmospheric halo
      const halo = ctx.createRadialGradient(cx, cy, radius * 0.92, cx, cy, radius * 1.28);
      halo.addColorStop(0, 'rgba(16, 185, 129, 0.22)');
      halo.addColorStop(0.45, 'rgba(234, 179, 8, 0.08)');
      halo.addColorStop(1, 'rgba(2, 6, 23, 0)');
      ctx.fillStyle = halo;
      ctx.beginPath();
      ctx.arc(cx, cy, radius * 1.28, 0, Math.PI * 2);
      ctx.fill();

      // 3. Ocean sphere with 3D lighting
      const oceanGrad = ctx.createRadialGradient(
        cx - radius * 0.34,
        cy - radius * 0.34,
        radius * 0.12,
        cx,
        cy,
        radius
      );
      oceanGrad.addColorStop(0, '#134e4a');
      oceanGrad.addColorStop(0.42, '#0b2938');
      oceanGrad.addColorStop(0.82, '#061523');
      oceanGrad.addColorStop(1, '#020813');

      ctx.save();
      ctx.beginPath();
      ctx.arc(cx, cy, radius, 0, Math.PI * 2);
      ctx.fillStyle = oceanGrad;
      ctx.fill();
      ctx.clip(); // Clip graticule and land cleanly inside the sphere

      // 4. Lat/Lng Graticule lines
      ctx.strokeStyle = 'rgba(148, 163, 184, 0.12)';
      ctx.lineWidth = 0.8;

      // Parallels (latitude)
      for (let lat = -60; lat <= 60; lat += 30) {
        ctx.beginPath();
        let drawing = false;
        for (let lng = -180; lng <= 180; lng += 6) {
          const r = rotateVec3(latLngToVec3(lat, lng), this.yaw, this.pitch);
          if (r.z > 0) {
            const px = cx + r.x * radius;
            const py = cy - r.y * radius;
            if (!drawing) {
              ctx.moveTo(px, py);
              drawing = true;
            } else {
              ctx.lineTo(px, py);
            }
          } else {
            drawing = false;
          }
        }
        ctx.stroke();
      }

      // Meridians (longitude)
      for (let lng = -180; lng < 180; lng += 30) {
        ctx.beginPath();
        let drawing = false;
        for (let lat = -84; lat <= 84; lat += 6) {
          const r = rotateVec3(latLngToVec3(lat, lng), this.yaw, this.pitch);
          if (r.z > 0) {
            const px = cx + r.x * radius;
            const py = cy - r.y * radius;
            if (!drawing) {
              ctx.moveTo(px, py);
              drawing = true;
            } else {
              ctx.lineTo(px, py);
            }
          } else {
            drawing = false;
          }
        }
        ctx.stroke();
      }

      // Equator highlight
      ctx.strokeStyle = 'rgba(234, 179, 8, 0.22)';
      ctx.lineWidth = 1;
      ctx.beginPath();
      let eqDrawing = false;
      for (let lng = -180; lng <= 180; lng += 4) {
        const r = rotateVec3(latLngToVec3(0, lng), this.yaw, this.pitch);
        if (r.z > 0) {
          const px = cx + r.x * radius;
          const py = cy - r.y * radius;
          if (!eqDrawing) {
            ctx.moveTo(px, py);
            eqDrawing = true;
          } else {
            ctx.lineTo(px, py);
          }
        } else {
          eqDrawing = false;
        }
      }
      ctx.stroke();

      // 5. Landmass polygons with horizon-aware projection
      ctx.fillStyle = 'rgba(22, 78, 63, 0.88)';
      ctx.strokeStyle = 'rgba(212, 175, 55, 0.55)';
      ctx.lineWidth = 1.05;

      for (const poly of this.landPolygons3D) {
        const rotated = poly.map(v => rotateVec3(v, this.yaw, this.pitch));
        if (!rotated.some(p => p.z > -0.08)) continue;

        ctx.beginPath();
        let started = false;
        for (let i = 0; i < rotated.length; i++) {
          const curr = rotated[i];
          const prev = rotated[(i - 1 + rotated.length) % rotated.length];

          // Project point onto sphere rim if slightly behind horizon for smooth filled polygons
          const projectRim = (pt) => {
            if (pt.z >= 0) {
              return { x: cx + pt.x * radius, y: cy - pt.y * radius };
            }
            const mag = Math.hypot(pt.x, pt.y) || 1;
            return { x: cx + (pt.x / mag) * radius, y: cy - (pt.y / mag) * radius };
          };

          if (curr.z >= -0.02 || prev.z >= -0.02) {
            const p = projectRim(curr);
            if (!started) {
              ctx.moveTo(p.x, p.y);
              started = true;
            } else {
              ctx.lineTo(p.x, p.y);
            }
          } else {
            const p = projectRim(curr);
            if (!started) {
              ctx.moveTo(p.x, p.y);
              started = true;
            } else {
              ctx.lineTo(p.x, p.y);
            }
          }
        }
        ctx.closePath();
        ctx.fill();
        ctx.stroke();
      }

      // Subtle inner rim vignette on sphere
      const rim = ctx.createRadialGradient(cx, cy, radius * 0.72, cx, cy, radius);
      rim.addColorStop(0, 'rgba(0, 0, 0, 0)');
      rim.addColorStop(1, 'rgba(2, 6, 23, 0.58)');
      ctx.fillStyle = rim;
      ctx.fillRect(cx - radius, cy - radius, radius * 2, radius * 2);

      ctx.restore();

      // Globe crisp rim ring
      ctx.strokeStyle = 'rgba(234, 179, 8, 0.35)';
      ctx.lineWidth = 1.4;
      ctx.beginPath();
      ctx.arc(cx, cy, radius, 0, Math.PI * 2);
      ctx.stroke();

      // 6. Animated 3D Great-Circle Spread Arc from Makkah to Active Country
      const activeCountry = this.countries.find(c => c.id === this.activeCountryId);
      if (activeCountry && activeCountry.id !== 'arab-saudi') {
        this._drawSpreadArc(ctx, cx, cy, radius, MAKKAH, activeCountry);
      }

      // 7. Draw Makkah reference marker subtly if active country is elsewhere
      if (activeCountry && activeCountry.id !== 'arab-saudi') {
        const rm = rotateVec3(latLngToVec3(MAKKAH.lat, MAKKAH.lng), this.yaw, this.pitch);
        if (rm.z > 0.05) {
          const mx = cx + rm.x * radius;
          const my = cy - rm.y * radius;
          ctx.fillStyle = 'rgba(234, 179, 8, 0.9)';
          ctx.beginPath();
          ctx.arc(mx, my, 3.2, 0, Math.PI * 2);
          ctx.fill();
        }
      }

      // 8. Project & Draw all 18 Country Pins (depth-sorted)
      this.projectedPins = [];
      const visibleItems = [];

      for (const country of this.countries) {
        const v = latLngToVec3(country.lat, country.lng);
        const r = rotateVec3(v, this.yaw, this.pitch);
        if (r.z > 0.04) {
          const isMatchFilter = this.filterContinent === 'all' || country.continent === this.filterContinent;
          const isActive = country.id === this.activeCountryId;
          if (!isMatchFilter && !isActive) continue;
          visibleItems.push({
            country,
            r,
            x: cx + r.x * radius,
            y: cy - r.y * radius,
            isActive
          });
        }
      }

      visibleItems.sort((a, b) => a.r.z - b.r.z);

      for (const item of visibleItems) {
        const { country, x, y, r, isActive } = item;
        const isHovered = this.hoveredCountry && this.hoveredCountry.id === country.id;
        const color = country.continent_color || '#eab308';

        this.projectedPins.push({ country, x, y });

        if (isActive) {
          // Animated pulsing surface rings
          const pulse1 = (this.time * 0.9) % 1;
          const pulse2 = (this.time * 0.9 + 0.5) % 1;

          [pulse1, pulse2].forEach(p => {
            ctx.strokeStyle = `rgba(250, 204, 21, ${(1 - p) * 0.85})`;
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.arc(x, y, 6 + p * 22, 0, Math.PI * 2);
            ctx.stroke();
          });

          // Elevated 3D pin stem along normal vector
          const stemLen = 22 * this.zoom;
          const tipX = x + r.x * stemLen;
          const tipY = y - r.y * stemLen;

          ctx.strokeStyle = '#fef08a';
          ctx.lineWidth = 2.4;
          ctx.beginPath();
          ctx.moveTo(x, y);
          ctx.lineTo(tipX, tipY);
          ctx.stroke();

          // Base dot
          ctx.fillStyle = '#fde047';
          ctx.beginPath();
          ctx.arc(x, y, 4.5, 0, Math.PI * 2);
          ctx.fill();

          // Glowing head
          ctx.shadowColor = '#facc15';
          ctx.shadowBlur = 16;
          ctx.fillStyle = '#facc15';
          ctx.beginPath();
          ctx.arc(tipX, tipY, 7.5, 0, Math.PI * 2);
          ctx.fill();
          ctx.shadowBlur = 0;

          ctx.strokeStyle = '#0f172a';
          ctx.lineWidth = 1.8;
          ctx.stroke();

          // Floating callout label for the active country
          const labelText = `${country.name}`;
          ctx.font = '600 12px "Plus Jakarta Sans", "Segoe UI", sans-serif';
          const textW = ctx.measureText(labelText).width;
          const boxW = textW + 20;
          const boxH = 26;
          const lx = clamp(tipX - boxW / 2, 10, w - boxW - 10);
          const ly = clamp(tipY - 38, 10, h - boxH - 10);

          ctx.fillStyle = 'rgba(15, 23, 42, 0.92)';
          ctx.strokeStyle = 'rgba(250, 204, 21, 0.85)';
          ctx.lineWidth = 1.2;
          this._roundRect(ctx, lx, ly, boxW, boxH, 8);
          ctx.fill();
          ctx.stroke();

          ctx.fillStyle = '#fef08a';
          ctx.textBaseline = 'middle';
          ctx.fillText(labelText, lx + 10, ly + boxH / 2 + 0.5);
        } else {
          // Regular country pin
          const dotRadius = isHovered ? 6.5 : 4.8;
          ctx.fillStyle = color;
          ctx.shadowColor = color;
          ctx.shadowBlur = isHovered ? 12 : 6;
          ctx.beginPath();
          ctx.arc(x, y, dotRadius, 0, Math.PI * 2);
          ctx.fill();
          ctx.shadowBlur = 0;

          ctx.strokeStyle = '#020617';
          ctx.lineWidth = 1.4;
          ctx.stroke();

          // Subtle city label if zoomed in or hovered
          if (isHovered || this.zoom > 1.22) {
            ctx.font = '500 11px "Plus Jakarta Sans", "Segoe UI", sans-serif';
            ctx.fillStyle = 'rgba(248, 250, 252, 0.88)';
            ctx.textBaseline = 'middle';
            ctx.fillText(country.name, x + 9, y);
          }
        }
      }
    }

    _drawSpreadArc(ctx, cx, cy, radius, from, to) {
      const steps = 48;
      const points = [];
      for (let i = 0; i <= steps; i++) {
        const t = i / steps;
        const sv = slerpLatLng(from, to, t);
        const r = rotateVec3(sv, this.yaw, this.pitch);
        const arcLift = Math.sin(t * Math.PI) * 0.22;
        const alt = 1 + arcLift;
        points.push({
          x: cx + r.x * radius * alt,
          y: cy - r.y * radius * alt,
          z: r.z
        });
      }

      ctx.save();
      ctx.lineWidth = 2;
      ctx.setLineDash([5, 5]);
      ctx.lineDashOffset = -this.time * 28;
      ctx.strokeStyle = 'rgba(250, 204, 21, 0.72)';

      ctx.beginPath();
      let started = false;
      for (const pt of points) {
        if (pt.z > -0.05) {
          if (!started) {
            ctx.moveTo(pt.x, pt.y);
            started = true;
          } else {
            ctx.lineTo(pt.x, pt.y);
          }
        } else {
          started = false;
        }
      }
      ctx.stroke();
      ctx.restore();

      // Moving light particle along the arc
      const pT = (this.time * 0.35) % 1;
      const pv = slerpLatLng(from, to, pT);
      const pr = rotateVec3(pv, this.yaw, this.pitch);
      if (pr.z > 0) {
        const alt = 1 + Math.sin(pT * Math.PI) * 0.22;
        const px = cx + pr.x * radius * alt;
        const py = cy - pr.y * radius * alt;
        ctx.fillStyle = '#fef9c3';
        ctx.shadowColor = '#facc15';
        ctx.shadowBlur = 10;
        ctx.beginPath();
        ctx.arc(px, py, 3.2, 0, Math.PI * 2);
        ctx.fill();
        ctx.shadowBlur = 0;
      }
    }

    _roundRect(ctx, x, y, w, h, r) {
      ctx.beginPath();
      ctx.moveTo(x + r, y);
      ctx.lineTo(x + w - r, y);
      ctx.quadraticCurveTo(x + w, y, x + w, y + r);
      ctx.lineTo(x + w, y + h - r);
      ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
      ctx.lineTo(x + r, y + h);
      ctx.quadraticCurveTo(x, y + h, x, y + h - r);
      ctx.lineTo(x, y + r);
      ctx.quadraticCurveTo(x, y, x + r, y);
      ctx.closePath();
    }
  }

  global.Globe3D = Globe3D;
})(window);
