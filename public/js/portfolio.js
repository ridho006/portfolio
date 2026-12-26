(() => {
    'use strict';

    // ------------------------------------------------------------------
    // 1. Welcome Preloader Screen (first visit in session)
    // ------------------------------------------------------------------
    const welcomeRoot = document.getElementById('welcome-screen');
    if (welcomeRoot) {
        const alreadyVisited = sessionStorage.getItem('portfolio-intro-finished') === 'true';
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (alreadyVisited || prefersReduced) {
            welcomeRoot.remove();
        } else {
            const numberEl = welcomeRoot.querySelector('.welcome-loader-number-val');
            const barEl = welcomeRoot.querySelector('.welcome-progress-track span');
            let progress = 1;
            const step = () => {
                progress = Math.min(100, progress + Math.ceil(Math.random() * 14 + 8));
                if (numberEl) numberEl.textContent = String(progress);
                if (barEl) barEl.style.transform = `scaleX(${progress / 100})`;
                if (progress < 100) {
                    setTimeout(() => requestAnimationFrame(step), 38);
                } else {
                    sessionStorage.setItem('portfolio-intro-finished', 'true');
                    setTimeout(() => {
                        welcomeRoot.classList.add('is-leaving');
                        setTimeout(() => welcomeRoot.remove(), 750);
                    }, 120);
                }
            };
            requestAnimationFrame(step);
        }
    }

    // ------------------------------------------------------------------
    // 2. Animated Topographic Isobar Contour Canvas (Alfari background)
    // ------------------------------------------------------------------
    const initIsobarBackground = () => {
        const container = document.getElementById('isobar-bg');
        if (!container) return;

        const canvas = document.createElement('canvas');
        canvas.setAttribute('aria-hidden', 'true');
        container.appendChild(canvas);
        const ctx = canvas.getContext('2d');
        if (!ctx) return;

        const bgFill = '#010205';
        const desktopStroke = '#47435c';
        const mobileStroke = '#615d71';
        const levels = 16;
        const cellSize = 14;
        const speed = 1.4;
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // Seeded Perlin-like 2D value noise
        const perm = new Uint8Array(512);
        const vals = new Float32Array(256);
        let seed = 7;
        const rand = () => ((seed = (seed * 16807) % 2147483647) / 2147483647);
        const idx = Array.from({ length: 256 }, (_, i) => i);
        for (let i = idx.length - 1; i > 0; i--) {
            const j = Math.floor(rand() * (i + 1));
            [idx[i], idx[j]] = [idx[j], idx[i]];
        }
        for (let i = 0; i < 512; i++) perm[i] = idx[i & 255];
        for (let i = 0; i < 256; i++) vals[i] = rand();
        const smooth = (t) => t * t * (3 - 2 * t);
        const noise2D = (x, y) => {
            const xi = Math.floor(x);
            const yi = Math.floor(y);
            const xf = x - xi;
            const yf = y - yi;
            const n00 = vals[perm[(xi & 255) + perm[yi & 255]]];
            const n10 = vals[perm[((xi + 1) & 255) + perm[yi & 255]]];
            const n01 = vals[perm[(xi & 255) + perm[(yi + 1) & 255]]];
            const n11 = vals[perm[((xi + 1) & 255) + perm[(yi + 1) & 255]]];
            const u = smooth(xf);
            const v = smooth(yf);
            return n00 + (n10 - n00) * u + (n01 - n00) * v + (n00 - n10 - n01 + n11) * u * v;
        };

        let w = 1, h = 1, cols = 0, rows = 0;
        let field = new Float32Array(0);
        const start = performance.now();
        let rafId = 0;
        let strokeColor = window.matchMedia('(max-width: 767px)').matches ? mobileStroke : desktopStroke;

        const resize = () => {
            const rect = container.getBoundingClientRect();
            w = Math.max(1, rect.width);
            h = Math.max(1, rect.height);
            canvas.width = Math.round(w);
            canvas.height = Math.round(h);
            cols = Math.ceil(w / cellSize) + 1;
            rows = Math.ceil(h / cellSize) + 1;
            field = new Float32Array(cols * rows);
            strokeColor = window.matchMedia('(max-width: 767px)').matches ? mobileStroke : desktopStroke;
        };

        const render = (now) => {
            const t = (reducedMotion ? 30 : (now - start) / 1000) * speed;
            let minV = Infinity;
            let maxV = -Infinity;

            for (let r = 0; r < rows; r++) {
                for (let c = 0; c < cols; c++) {
                    const x = c * cellSize;
                    const y = r * cellSize;
                    const val =
                        noise2D(x * 0.0032 + t * 0.018, y * 0.0032 - t * 0.011) * 0.62 +
                        noise2D(x * 0.00672 - t * 0.02, y * 0.00672 + 40) * 0.28 +
                        noise2D(x * 0.01376, y * 0.01376 + t * 0.03) * 0.1;
                    field[r * cols + c] = val;
                    if (val < minV) minV = val;
                    if (val > maxV) maxV = val;
                }
            }

            ctx.fillStyle = bgFill;
            ctx.fillRect(0, 0, w, h);
            ctx.lineCap = 'round';
            ctx.strokeStyle = strokeColor;

            for (let lvl = 1; lvl < levels; lvl++) {
                const threshold = minV + ((maxV - minV) * lvl) / levels;
                const major = lvl % 5 === 0;
                ctx.globalAlpha = major ? 0.3 : 0.18;
                ctx.lineWidth = major ? 1 : 0.7;
                ctx.beginPath();

                for (let r = 0; r < rows - 1; r++) {
                    for (let c = 0; c < cols - 1; c++) {
                        const i = r * cols + c;
                        const a = field[i];
                        const b = field[i + 1];
                        const d = field[i + cols + 1];
                        const e = field[i + cols];
                        const state = (a > threshold ? 8 : 0) | (b > threshold ? 4 : 0) | (d > threshold ? 2 : 0) | (e > threshold ? 1 : 0);
                        if (state === 0 || state === 15) continue;

                        const px = c * cellSize;
                        const py = r * cellSize;
                        const interp = (v1, v2) => (threshold - v1) / (v2 - v1 || 1e-6);
                        const top = [px + cellSize * interp(a, b), py];
                        const right = [px + cellSize, py + cellSize * interp(b, d)];
                        const bottom = [px + cellSize * interp(e, d), py + cellSize];
                        const left = [px, py + cellSize * interp(a, e)];

                        const seg = (p1, p2) => {
                            ctx.moveTo(p1[0], p1[1]);
                            ctx.lineTo(p2[0], p2[1]);
                        };

                        switch (state) {
                            case 1: case 14: seg(left, bottom); break;
                            case 2: case 13: seg(bottom, right); break;
                            case 3: case 12: seg(left, right); break;
                            case 4: case 11: seg(top, right); break;
                            case 6: case 9: seg(top, bottom); break;
                            case 7: case 8: seg(left, top); break;
                            case 5: seg(left, top); seg(bottom, right); break;
                            case 10: seg(top, right); seg(left, bottom); break;
                        }
                    }
                }
                ctx.stroke();
            }
        };

        const loop = (now) => {
            render(now);
            if (!reducedMotion && !document.hidden) {
                rafId = requestAnimationFrame(loop);
            }
        };

        resize();
        render(performance.now());
        if (!reducedMotion) {
            rafId = requestAnimationFrame(loop);
        }
        window.addEventListener('resize', () => {
            resize();
            render(performance.now());
        });
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden && !reducedMotion) {
                cancelAnimationFrame(rafId);
                rafId = requestAnimationFrame(loop);
            }
        });
    };
    initIsobarBackground();

    // ------------------------------------------------------------------
    // 2.5. SVG Displacement Liquid Glass Surface (backdrop-filter + feDisplacementMap)
    // ------------------------------------------------------------------
    const initGlassSurfaces = () => {
        const supportsSvgBackdrop = (filterId) => {
            const isSafari = /Safari/.test(navigator.userAgent) && !/Chrome/.test(navigator.userAgent);
            const isFirefox = /Firefox/.test(navigator.userAgent);
            if (isSafari || isFirefox) return false;
            const probe = document.createElement('div');
            probe.style.backdropFilter = `url(#${filterId})`;
            return probe.style.backdropFilter !== '';
        };

        document.querySelectorAll('.glass-surface[data-glass-filter]').forEach((surface) => {
            const filterId = surface.dataset.glassFilter || 'glass-filter-nav';
            if (!supportsSvgBackdrop(filterId)) return;

            const radius = Number(surface.dataset.glassRadius ?? 999);
            const borderWidth = Number(surface.dataset.glassBorder ?? 0.07);
            const brightness = Number(surface.dataset.glassBrightness ?? 50);
            const opacity = Number(surface.dataset.glassOpacity ?? 0.93);
            const blur = Number(surface.dataset.glassBlur ?? 14);
            const displace = Number(surface.dataset.glassDisplace ?? 0.25);
            const distortionScale = Number(surface.dataset.glassDistortion ?? -70);
            const greenOffset = Number(surface.dataset.glassGreenOffset ?? 4);
            const blueOffset = Number(surface.dataset.glassBlueOffset ?? 8);

            const feImage = surface.querySelector('.glass-filter-map');
            const dispR = surface.querySelector('.glass-disp-r');
            const dispG = surface.querySelector('.glass-disp-g');
            const dispB = surface.querySelector('.glass-disp-b');
            const dispBlur = surface.querySelector('.glass-disp-blur');
            if (!feImage) return;

            surface.classList.remove('glass-surface--fallback');
            surface.classList.add('glass-surface--svg');

            if (dispR) dispR.setAttribute('scale', String(distortionScale));
            if (dispG) dispG.setAttribute('scale', String(distortionScale + greenOffset));
            if (dispB) dispB.setAttribute('scale', String(distortionScale + blueOffset));
            if (dispBlur) dispBlur.setAttribute('stdDeviation', String(displace));

            const updateDisplacementMap = () => {
                const rect = surface.getBoundingClientRect();
                const w = Math.max(40, Math.round(rect.width || surface.offsetWidth || 400));
                const h = Math.max(24, Math.round(rect.height || surface.offsetHeight || 64));
                const edge = borderWidth * 0.5 * Math.min(w, h);
                const innerW = Math.max(1, w - edge * 2);
                const innerH = Math.max(1, h - edge * 2);
                const rx = Math.min(radius, h / 2);

                const mapSvg = `<svg width="${w}" height="${h}" viewBox="0 0 ${w} ${h}" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="${filterId}-r" x1="100%" y1="0%" x2="0%" y2="0%"><stop offset="0%" stop-color="#0000"/><stop offset="100%" stop-color="red"/></linearGradient><linearGradient id="${filterId}-b" x1="0%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="#0000"/><stop offset="100%" stop-color="blue"/></linearGradient><filter id="${filterId}-soft" filterUnits="userSpaceOnUse" x="0" y="0" width="${w}" height="${h}" color-interpolation-filters="sRGB"><feGaussianBlur stdDeviation="${blur}"/></filter></defs><rect x="0" y="0" width="${w}" height="${h}" fill="black"/><rect x="0" y="0" width="${w}" height="${h}" rx="${rx}" fill="url(#${filterId}-r)"/><rect x="0" y="0" width="${w}" height="${h}" rx="${rx}" fill="url(#${filterId}-b)" style="mix-blend-mode:difference"/><rect x="${edge}" y="${edge}" width="${innerW}" height="${innerH}" rx="${rx}" fill="hsl(0 0% ${brightness}% / ${opacity})" filter="url(#${filterId}-soft)"/></svg>`;
                feImage.setAttribute('href', `data:image/svg+xml,${encodeURIComponent(mapSvg)}`);
            };

            updateDisplacementMap();
            if (typeof ResizeObserver !== 'undefined') {
                const ro = new ResizeObserver(updateDisplacementMap);
                ro.observe(surface);
            }
            window.addEventListener('resize', updateDisplacementMap);
        });
    };
    initGlassSurfaces();

    // ------------------------------------------------------------------
    // 3. Web Audio Click SFX + Navbar Toggle + Scroll Active Spy
    // ------------------------------------------------------------------
    let audioCtx = null;
    let soundEnabled = localStorage.getItem('portfolio-sound') !== 'disabled';
    const soundBtn = document.getElementById('sound-toggle-btn');

    const playClickSfx = () => {
        if (!soundEnabled) return;
        try {
            const Ctx = window.AudioContext || window.webkitAudioContext;
            if (!Ctx) return;
            if (!audioCtx) audioCtx = new Ctx();
            if (audioCtx.state === 'suspended') audioCtx.resume();

            const now = audioCtx.currentTime;
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(640, now);
            osc.frequency.exponentialRampToValueAtTime(320, now + 0.035);
            gain.gain.setValueAtTime(0.05, now);
            gain.gain.exponentialRampToValueAtTime(0.001, now + 0.035);
            osc.connect(gain);
            gain.connect(audioCtx.destination);
            osc.start(now);
            osc.stop(now + 0.04);
        } catch {
            // Audio unavailable
        }
    };

    const syncSoundIcon = () => {
        if (!soundBtn) return;
        soundBtn.classList.toggle('is-active', soundEnabled);
        soundBtn.setAttribute('aria-pressed', String(soundEnabled));
        soundBtn.title = soundEnabled ? 'Matikan Suara SFX' : 'Nyalakan Suara SFX';
        const iconOn = soundBtn.querySelector('.icon-sound-on');
        const iconOff = soundBtn.querySelector('.icon-sound-off');
        if (iconOn) iconOn.style.display = soundEnabled ? 'block' : 'none';
        if (iconOff) iconOff.style.display = soundEnabled ? 'none' : 'block';
    };

    if (soundBtn) {
        syncSoundIcon();
        soundBtn.addEventListener('click', () => {
            soundEnabled = !soundEnabled;
            localStorage.setItem('portfolio-sound', soundEnabled ? 'enabled' : 'disabled');
            syncSoundIcon();
            if (soundEnabled) playClickSfx();
        });
    }

    document.addEventListener('click', (event) => {
        const clickable = event.target.closest('button, a, [role="button"]');
        if (clickable && clickable !== soundBtn) playClickSfx();
    });

    // Mobile drawer toggle
    const mobileToggle = document.getElementById('navbar-mobile-toggle');
    const mobileMenu = document.getElementById('navbar-mobile-menu');
    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', () => {
            const isOpen = mobileMenu.classList.toggle('is-open');
            const openIcon = mobileToggle.querySelector('.icon-menu-open');
            const closeIcon = mobileToggle.querySelector('.icon-menu-close');
            if (openIcon) openIcon.style.display = isOpen ? 'none' : 'block';
            if (closeIcon) closeIcon.style.display = isOpen ? 'block' : 'none';
        });
        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobileMenu.classList.remove('is-open');
                const openIcon = mobileToggle.querySelector('.icon-menu-open');
                const closeIcon = mobileToggle.querySelector('.icon-menu-close');
                if (openIcon) openIcon.style.display = 'block';
                if (closeIcon) closeIcon.style.display = 'none';
            });
        });
    }

    // Active section scroll spy + navbar scrolled state
    const navbarRoot = document.querySelector('.navbar-root');
    const sections = ['Home', 'About', 'Portofolio', 'Contact'];
    const updateActiveNav = () => {
        if (navbarRoot) {
            navbarRoot.classList.toggle('navbar-scrolled', window.scrollY > 40);
        }
        const threshold = window.innerHeight * 0.38;
        let current = sections[0];
        sections.forEach((id) => {
            const el = document.getElementById(id);
            if (el && el.getBoundingClientRect().top <= threshold) {
                current = id;
            }
        });
        document.querySelectorAll('[data-nav-target]').forEach((link) => {
            link.classList.toggle('is-active', link.getAttribute('data-nav-target') === current);
        });
    };
    window.addEventListener('scroll', updateActiveNav, { passive: true });
    window.addEventListener('resize', updateActiveNav);
    updateActiveNav();

    // ------------------------------------------------------------------
    // 4. Hero Typewriter Effect
    // ------------------------------------------------------------------
    const typewriterEl = document.getElementById('hero-typewriter');
    if (typewriterEl) {
        let phrases = [];
        try {
            phrases = JSON.parse(typewriterEl.dataset.phrases || '[]');
        } catch {
            phrases = ['Fullstack Developer', 'Web Developer', 'Creative Developer'];
        }
        if (!phrases.length) phrases = ['Web Developer'];

        let pIdx = 0;
        let charIdx = 0;
        let deleting = false;

        const tickTypewriter = () => {
            const phrase = phrases[pIdx] || '';
            if (!deleting) {
                charIdx++;
                typewriterEl.textContent = phrase.slice(0, charIdx);
                if (charIdx >= phrase.length) {
                    deleting = true;
                    setTimeout(tickTypewriter, 2000);
                    return;
                }
                setTimeout(tickTypewriter, 85);
            } else {
                charIdx--;
                typewriterEl.textContent = phrase.slice(0, charIdx);
                if (charIdx <= 0) {
                    deleting = false;
                    pIdx = (pIdx + 1) % phrases.length;
                    setTimeout(tickTypewriter, 280);
                    return;
                }
                setTimeout(tickTypewriter, 45);
            }
        };
        tickTypewriter();
    }

    // ------------------------------------------------------------------
    // 5. Interactive Glass Folders (Stats) — (3D Lanyard handled by React + Rapier)
    // ------------------------------------------------------------------
    document.querySelectorAll('.gf-root').forEach((folder) => {
        const hitBtn = folder.querySelector('.gf-hit');
        const moreBtn = folder.querySelector('.gf-key--more');
        const menu = folder.querySelector('.gf-menu');
        const toggleLabel = folder.querySelector('[data-folder-toggle-label]');
        const targetTab = folder.dataset.folderTab;

        const setOpen = (open) => {
            if (open) {
                folder.setAttribute('data-open', 'true');
            } else {
                folder.removeAttribute('data-open');
            }
            if (toggleLabel) toggleLabel.textContent = open ? 'Close folder' : 'Open folder';
        };

        if (hitBtn) {
            hitBtn.addEventListener('click', () => {
                if (menu) menu.removeAttribute('data-open');
                setOpen(!folder.hasAttribute('data-open'));
            });
        }

        if (moreBtn && menu) {
            moreBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (menu.hasAttribute('data-open')) {
                    menu.removeAttribute('data-open');
                } else {
                    menu.setAttribute('data-open', 'true');
                }
            });
        }

        folder.querySelectorAll('[data-folder-action]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (menu) menu.removeAttribute('data-open');
                const action = btn.dataset.folderAction;
                if (action === 'toggle') {
                    setOpen(!folder.hasAttribute('data-open'));
                } else if (action === 'goto' && targetTab) {
                    const portfolioEl = document.getElementById('Portofolio');
                    const tabBtn = document.querySelector(`.portfolio-tab-btn[data-tab="${targetTab}"]`);
                    if (portfolioEl) portfolioEl.scrollIntoView({ behavior: 'smooth' });
                    if (tabBtn) tabBtn.click();
                }
            });
        });

        folder.addEventListener('pointermove', (e) => {
            if (e.pointerType === 'touch') return;
            const rect = folder.getBoundingClientRect();
            const px = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            const py = ((e.clientY - rect.top) / rect.height) * 2 - 1;
            folder.style.setProperty('--gf-px', px.toFixed(3));
            folder.style.setProperty('--gf-py', py.toFixed(3));
        });
        folder.addEventListener('pointerleave', () => {
            folder.style.setProperty('--gf-px', '0');
            folder.style.setProperty('--gf-py', '0');
        });
    });

    document.addEventListener('pointerdown', (e) => {
        document.querySelectorAll('.gf-root').forEach((folder) => {
            if (!folder.contains(e.target)) {
                folder.removeAttribute('data-open');
                const menu = folder.querySelector('.gf-menu');
                if (menu) menu.removeAttribute('data-open');
            }
        });
    });

    // ------------------------------------------------------------------
    // 7. Portfolio 4-Tab Bar with Sliding Blue Indicator
    // ------------------------------------------------------------------
    const tabBar = document.querySelector('.portfolio-tab-bar');
    const tabIndicator = document.querySelector('.portfolio-tab-indicator');
    const tabBtns = document.querySelectorAll('.portfolio-tab-btn');
    const tabPanels = document.querySelectorAll('.portfolio-tab-panel');

    const moveIndicator = () => {
        const activeBtn = tabBar?.querySelector('.portfolio-tab-btn.is-active');
        if (activeBtn && tabIndicator) {
            tabIndicator.style.left = `${activeBtn.offsetLeft}px`;
            tabIndicator.style.top = `${activeBtn.offsetTop}px`;
            tabIndicator.style.width = `${activeBtn.offsetWidth}px`;
            tabIndicator.style.height = `${activeBtn.offsetHeight}px`;
        }
    };

    if (tabBar && tabBtns.length) {
        tabBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.tab;
                tabBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-selected', String(active));
                });
                tabPanels.forEach((panel) => {
                    panel.classList.toggle('is-active', panel.dataset.tabPanel === target);
                });
                moveIndicator();
            });
        });
        window.addEventListener('resize', moveIndicator);
        requestAnimationFrame(moveIndicator);
    }

    // ------------------------------------------------------------------
    // 8. Cursor-Reactive Border Glow Cards & Tech Chips
    // ------------------------------------------------------------------
    document.querySelectorAll('.border-glow-card').forEach((card) => {
        card.addEventListener('pointermove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const cx = rect.width / 2;
            const cy = rect.height / 2;
            const dx = x - cx;
            const dy = y - cy;
            const kx = dx === 0 ? Infinity : cx / Math.abs(dx);
            const ky = dy === 0 ? Infinity : cy / Math.abs(dy);
            const prox = Math.min(Math.max(1 / Math.min(kx, ky), 0), 1);
            const angle = dx === 0 && dy === 0 ? 0 : ((180 / Math.PI) * Math.atan2(dy, dx) + 450) % 360;
            card.style.setProperty('--edge-proximity', (prox * 100).toFixed(2));
            card.style.setProperty('--cursor-angle', `${angle.toFixed(2)}deg`);
        });
    });

    if (document.querySelector('.project-detail-tech-chip')) {
        window.addEventListener('pointermove', (e) => {
            const root = document.documentElement;
            root.style.setProperty('--tech-glow-x', `${e.clientX.toFixed(1)}px`);
            root.style.setProperty('--tech-glow-y', `${e.clientY.toFixed(1)}px`);
            root.style.setProperty('--tech-glow-hue', String(210 + (e.clientX / window.innerWidth) * 100));
        }, { passive: true });
    }

    // ------------------------------------------------------------------
    // 9. Certificate / Achievement Lightbox Viewer Modal
    // ------------------------------------------------------------------
    const certBackdrop = document.getElementById('cert-lightbox');
    const certImg = document.getElementById('cert-lightbox-img');
    const certTitle = document.getElementById('cert-lightbox-title');
    const certLink = document.getElementById('cert-lightbox-link');
    const certClose = document.getElementById('cert-lightbox-close');

    const closeCertViewer = () => {
        if (!certBackdrop) return;
        certBackdrop.classList.remove('is-open');
        document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-cert-src]').forEach((card) => {
        card.addEventListener('click', () => {
            if (!certBackdrop || !certImg) return;
            const src = card.dataset.certSrc || '';
            const title = card.dataset.certTitle || '';
            const url = card.dataset.certUrl || '';
            const isPdf = card.dataset.certPdf === '1';

            if (isPdf && url) {
                window.open(url, '_blank', 'noopener');
                return;
            }
            if (isPdf && src) {
                window.open(src, '_blank', 'noopener');
                return;
            }

            certImg.src = src;
            certImg.alt = title;
            if (certTitle) certTitle.textContent = title;
            if (certLink) {
                if (url) {
                    certLink.href = url;
                    certLink.style.display = 'inline-flex';
                } else {
                    certLink.style.display = 'none';
                }
            }
            certBackdrop.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        });
    });

    if (certClose) certClose.addEventListener('click', closeCertViewer);
    if (certBackdrop) {
        certBackdrop.addEventListener('click', (e) => {
            if (e.target === certBackdrop) closeCertViewer();
        });
    }
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeCertViewer();
    });

    // ------------------------------------------------------------------
    // 10. Copy Email, Comment Avatar Filename & Like Interaction
    // ------------------------------------------------------------------
    const copyEmailBtn = document.getElementById('copy-email-btn');
    if (copyEmailBtn) {
        copyEmailBtn.addEventListener('click', async () => {
            const email = copyEmailBtn.dataset.email || '';
            if (!email) return;
            try {
                await navigator.clipboard.writeText(email);
                const label = copyEmailBtn.querySelector('span');
                if (label) {
                    const orig = label.textContent;
                    label.textContent = 'Tersalin!';
                    setTimeout(() => { label.textContent = orig; }, 1800);
                }
            } catch {
                // Ignore clipboard errors
            }
        });
    }

    const photoInput = document.getElementById('comment-photo');
    const photoLabel = document.getElementById('comment-photo-label');
    if (photoInput && photoLabel) {
        photoInput.addEventListener('change', () => {
            const file = photoInput.files?.[0];
            photoLabel.textContent = file ? file.name : 'Pilih Foto Profil';
        });
    }

    // AJAX comment likes
    document.querySelectorAll('.contact-comment-like').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const url = btn.dataset.likeUrl;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (!url || !csrf) return;
            btn.disabled = true;
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                    },
                });
                if (!res.ok) return;
                const data = await res.json();
                btn.classList.toggle('is-liked', Boolean(data.liked));
                const countEl = btn.querySelector('.like-count');
                if (countEl) countEl.textContent = String(data.likes_count ?? 0);
            } finally {
                btn.disabled = false;
            }
        });
    });

    // Back to top smooth action
    const backToTopBtn = document.getElementById('footer-back-to-top');
    if (backToTopBtn) {
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
})();
