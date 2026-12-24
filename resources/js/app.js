import React from 'react';
import { createRoot } from 'react-dom/client';

const escapeXml = (value) => String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&apos;');

const asSvgDataUri = (svg) => `data:image/svg+xml;charset=utf-8,${encodeURIComponent(svg)}`;

const createCardArtwork = (profile) => {
    const name = escapeXml(profile.name || 'Portfolio');
    const brand = escapeXml(profile.brand || 'Portfolio');
    const headline = escapeXml(profile.headline || 'Web Developer');
    const location = escapeXml(profile.location || 'Indonesia');
    const initials = escapeXml(profile.initials || 'ID');
    const projectCount = Number(profile.projectsCount || 0);
    const photo = profile.photo
        ? `<image href="${escapeXml(profile.photo)}" x="104" y="400" width="816" height="610" preserveAspectRatio="xMidYMid slice"/>`
        : `<text x="512" y="735" text-anchor="middle" class="initials">${initials}</text>`;

    const front = asSvgDataUri(`
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1440">
            <defs>
                <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#071126"/><stop offset="1" stop-color="#122d57"/></linearGradient>
                <linearGradient id="photo" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#36a6dc"/><stop offset="1" stop-color="#102a5b"/></linearGradient>
                <style>.label{font:700 29px Arial,sans-serif;letter-spacing:5px;fill:#9edcff}.title{font:800 82px Arial,sans-serif;letter-spacing:-3px;fill:#fff}.meta{font:600 30px Arial,sans-serif;fill:#c9d9ef}.initials{font:800 220px Arial,sans-serif;fill:#d5edff}.name{font:800 54px Arial,sans-serif;fill:#071126}</style>
            </defs>
            <rect width="1024" height="1440" fill="url(#bg)"/>
            <path d="M0 260H1024M0 1140H1024" stroke="#65c7ff" stroke-opacity=".38" stroke-width="4"/>
            <text x="74" y="122" class="label">${brand.toUpperCase()}</text>
            <text x="74" y="235" class="title">DEVELOPER</text>
            <text x="76" y="304" class="meta">${headline}</text>
            <rect x="70" y="365" width="884" height="700" rx="34" fill="url(#photo)"/>
            <clipPath id="portrait"><rect x="104" y="400" width="816" height="610" rx="22"/></clipPath>
            <g clip-path="url(#portrait)">${photo}</g>
            <rect x="92" y="970" width="840" height="124" rx="18" fill="#f7fbff"/>
            <text x="512" y="1050" text-anchor="middle" class="name">${name.toUpperCase()}</text>
            <text x="74" y="1238" class="label">${location.toUpperCase()}</text>
            <text x="74" y="1305" class="meta">PORTFOLIO / ${projectCount} PROJECTS</text>
            <circle cx="901" cy="1265" r="48" fill="#4fd1ff"/><path d="M881 1265h40M901 1245v40" stroke="#071126" stroke-width="8"/>
        </svg>
    `);
    const back = asSvgDataUri(`
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1440">
            <defs><pattern id="grid" width="48" height="48" patternUnits="userSpaceOnUse"><path d="M48 0H0V48" fill="none" stroke="#1e4976" stroke-opacity=".42" stroke-width="2"/></pattern><style>.small{font:700 28px Arial,sans-serif;letter-spacing:4px;fill:#99c6ee}.name{font:800 70px Arial,sans-serif;fill:#fff}.role{font:500 38px Arial,sans-serif;fill:#d8e8f8}</style></defs>
            <rect width="1024" height="1440" fill="#071126"/><rect width="1024" height="1440" fill="url(#grid)"/>
            <text x="74" y="126" class="small">PORTFOLIO ID / ACTIVE</text><text x="74" y="246" class="name">${name.toUpperCase()}</text><text x="74" y="314" class="role">${headline}</text>
            <rect x="74" y="410" width="876" height="2" fill="#61c8ff"/><text x="74" y="500" class="small">LOCATION</text><text x="74" y="558" class="role">${location}</text>
            <text x="74" y="700" class="small">CONNECT</text><text x="74" y="758" class="role">${brand}</text>
            <g fill="#d8f3ff">${Array.from({ length: 81 }, (_, index) => `<rect x="${112 + (index % 9) * 40}" y="${860 + Math.floor(index / 9) * 40}" width="${(index * 17) % 3 ? 28 : 0}" height="28"/>`).join('')}</g>
            <text x="74" y="1300" class="small">INTERACTIVE CARD — TAP TO FLIP</text>
        </svg>
    `);

    return { front, back };
};

const mountLanyard = async () => {
    const container = document.getElementById('lanyard-react-root');
    if (!container) return;

    let profileData = {};
    try {
        profileData = JSON.parse(container.dataset.profile || '{}');
    } catch {
        profileData = {};
    }

    const { default: Lanyard } = await import('./components/Lanyard.jsx');
    const artwork = createCardArtwork(profileData);
    const root = createRoot(container);
    root.render(React.createElement(Lanyard, {
        frontImage: artwork.front,
        backImage: artwork.back,
        imageFit: 'cover',
        cardColor: '#eaf6ff',
        orientation: 'portrait',
        finish: 'glossy',
        cornerRadius: 0.3,
        size: 0.67,
        anchor: 'right',
        strapLength: 0.55,
        strapColor: '#08162f',
        strapWidth: 0.72,
        metal: 'silver',
        gravity: 1,
        damping: 0.58,
        elasticity: 0.46,
        breeze: 0.22,
        interactive: true,
        intro: true,
        className: 'lanyard-viewport',
    }));
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountLanyard);
} else {
    mountLanyard();
}
