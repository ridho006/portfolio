<?php

namespace App\Support;

use App\Models\Item;
use App\Models\Profile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortfolioPresenter
{
    public static function uploadUrl(?string $path): ?string
    {
        if (! filled($path)) {
            return null;
        }

        return Storage::disk((string) config('filesystems.uploads_disk', 'public'))->url($path);
    }

    /**
     * Resolve SVG icon URL (data URI) and light-invert flag for a technology name.
     *
     * @return array{src: ?string, isLight: bool}
     */
    public static function techIcon(string $name): array
    {
        $normalized = Str::lower(trim($name));

        $aliases = [
            'html' => 'html5',
            'css' => 'css3',
            'js' => 'javascript',
            'vscode' => 'vs code',
            'visual studio code' => 'vs code',
            'tailwind' => 'tailwindcss',
            'tailwind css' => 'tailwindcss',
            'nodejs' => 'node.js',
            'node' => 'node.js',
            'ts' => 'typescript',
            'nextjs' => 'next.js',
            'vuejs' => 'vue',
            'postgres' => 'postgresql',
        ];

        $key = $aliases[$normalized] ?? $normalized;

        $lightIcons = ['github', 'vercel', 'next.js'];

        $svgs = [
            'react' => '<svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="16" cy="16" r="2.7" fill="#53C1DE"/><ellipse cx="16" cy="16" rx="13.5" ry="5.2" stroke="#53C1DE" stroke-width="1.4"/><ellipse cx="16" cy="16" rx="13.5" ry="5.2" transform="rotate(60 16 16)" stroke="#53C1DE" stroke-width="1.4"/><ellipse cx="16" cy="16" rx="13.5" ry="5.2" transform="rotate(120 16 16)" stroke="#53C1DE" stroke-width="1.4"/></svg>',
            'javascript' => '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="2" width="28" height="28" rx="3" fill="#F5DE19"/><path d="M20.8 23.9c.4.8 1.2 1.6 2.6 1.6 1.1 0 1.8-.5 1.8-1.3 0-.9-.7-1.2-1.9-1.7l-.7-.3c-1.9-.8-3.2-1.8-3.2-4 0-2 1.5-3.5 3.9-3.5 1.7 0 2.9.6 3.7 2.1l-2 1.3c-.4-.8-.9-1.1-1.7-1.1-.8 0-1.3.5-1.3 1.1 0 .8.5 1.1 1.6 1.6l.7.3c2.2 1 3.5 1.9 3.5 4.1 0 2.4-1.9 3.7-4.4 3.7-2.4 0-4-1.1-4.8-2.7l2.2-1.1zm-9.3.2c.4.7.8 1.4 1.7 1.4.9 0 1.4-.3 1.4-1.7v-9h2.6v9c0 2.7-1.6 4-3.9 4-2.1 0-3.3-1.1-3.9-2.4l2.1-1.3z" fill="#111"/></svg>',
            'typescript' => '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="2" width="28" height="28" rx="4" fill="#3178C6"/><path d="M18.6 17.6h2.8v2h-2.8V27h-2.3v-7.4h-2.8v-2h5.1zm7.7 7c.6.4 1.3.6 2.1.6.9 0 1.4-.4 1.4-1 0-.6-.4-.9-1.6-1.3-1.7-.6-2.7-1.4-2.7-2.9 0-1.7 1.4-2.9 3.6-2.9 1.1 0 2.1.2 2.9.7l-.7 1.8c-.6-.4-1.3-.6-2-.6-.9 0-1.3.4-1.3.9 0 .6.5.9 1.7 1.3 1.8.6 2.7 1.4 2.7 3 0 1.8-1.4 3-3.9 3-1.2 0-2.4-.3-3.2-.8l.7-1.8z" transform="translate(-3.5 0)" fill="#fff"/></svg>',
            'html5' => '<svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 28L4 3h24l-2 25-10 3-10-3z" fill="#E44D26"/><path d="M26 5H16v24.5l8-2.5L26 5z" fill="#F16529"/><path d="M9.5 17.5L8.5 8H24l-.5 3h-12l.5 3.5H23L22 24l-6 2-6-2-.5-5h3l.5 2.5 3 1 3-1 .5-4h-10z" fill="#fff"/></svg>',
            'css3' => '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><polygon points="5.9,27.2 3.7,2 28.3,2 26.1,27.2 16,30" fill="#1572B6"/><polygon points="16,27.9 24.2,25.6 26.1,4.1 16,4.1" fill="#33A9DC"/><path d="M16 13.2h4.1l.3-3.2H16V6.9h7.8l-.8 9.4H16v-3.1zm0 8v3.2l6.3-1.8.6-6.5h-3l-.4 4.1-3.5 1z" fill="#fff"/><path d="M16 6.9v3.1H8.6l-.3-3.1H16zm0 6.3v3.1h-3.4l-.3-3.1H16zm0 8v3.2l-6.3-1.8-.4-4.8h3l.2 2.5 3.5.9z" fill="#EBEBEB"/></svg>',
            'laravel' => '<svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 5.5L8.2 2.5L13.4 5.5V17.5L18.6 14.5V8.5L23.8 5.5L29 8.5V14.5L23.8 17.5V23.5L13.4 29.5L3 23.5ZM3 5.5L8.2 8.5L13.4 5.5M8.2 8.5V20.5L13.4 17.5M8.2 20.5L13.4 23.5L23.8 17.5M13.4 23.5V29.5M18.6 8.5L23.8 11.5L29 8.5M23.8 11.5V17.5L18.6 14.5" stroke="#FF2D20" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round"/></svg>',            'php' => '<svg viewBox="0 0 256 135" xmlns="http://www.w3.org/2000/svg"><ellipse cx="128" cy="67.5" rx="124" ry="63" fill="#6181B6" stroke="#CBD5E1" stroke-width="5"/><text x="128" y="88" text-anchor="middle" font-family="Arial, sans-serif" font-weight="900" font-style="italic" font-size="68" fill="#0B1220" stroke="#FFFFFF" stroke-width="2">php</text></svg>',
            'python' => '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><path d="M15.9 3C9.3 3 9.7 5.9 9.7 5.9v3h6.3v.9H7.2S3 9.3 3 16s3.7 6.5 3.7 6.5h2.2v-3.1s-.1-3.7 3.7-3.7h6.3s3.5.1 3.5-3.4V6.6S22.9 3 15.9 3zm-3.5 2c.6 0 1.1.5 1.1 1.1s-.5 1.1-1.1 1.1-1.1-.5-1.1-1.1.5-1.1 1.1-1.1z" fill="#387EB8"/><path d="M16.1 29c6.6 0 6.2-2.9 6.2-2.9v-3H16v-.9h8.8s4.2.5 4.2-6.2-3.7-6.5-3.7-6.5h-2.2v3.1s.1 3.7-3.7 3.7h-6.3s-3.5-.1-3.5 3.4v5.7S9.1 29 16.1 29zm3.5-2c-.6 0-1.1-.5-1.1-1.1s.5-1.1 1.1-1.1 1.1.5 1.1 1.1-.5 1.1-1.1 1.1z" fill="#FFC331"/></svg>',
            'mysql' => '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><path d="M19 5.7c.3-.5 1.3-.4 2.1.2 2.7.5 5.1 2.4 6.2 5.3.3.8.6 1.4.9 1.6 1.1.4 2 1.2 2.6 2.1-.7.1-1.4.2-1.9.4 1 .6 1.7 1.4 2.3 2.3-.9-.7-2.1-1.2-2.8-1.9-.3-.3-.3-.7 0-.8.6-.2 1.2-.3 1.6-.3-.6-.6-1.4-1.1-2.3-1.4-.3-.2-.6-.8-.9-1.6-1.1-2.7-3.3-4.5-5.9-5-.6-.5-1.3-.7-1.5-.5-.1.2.3.7.7 1.3.3.8.5 1.7 1 2.4-.5 1.2-.5 2.9.1 3.9.2.3.6.3.7-.1.1-.5.1-1.1.2-1.5.6 1.2 1.3 2.3 2.2 3.1-.8-1-1.6-2.4-2.2-3.9-.3.7-.4 1.5-.5 2-.5-.8-.5-2.2-.1-3.4-.5-.8-.7-1.7-1-2.6-.5-.8-1.2-1.2-1.5-1.6zm2.2 1.7c.4-.1.7.2.6.6-.2-.2-.4-.4-.6-.6zM1 24.3l.4-7h1.2l2 4.8 2-4.8h1.2l.4 7H7.1l-.3-5.3-1.9 4.4h-.6l-1.9-4.4-.3 5.3H1zm8.9-5.1l1.2 3.6 1.1-3.6h1.1l-1.6 4.7c-.6 1.6-1.3 2.3-2.5 2.3-.3 0-.5-.1-.6-.1l.2-.9c.1 0 .3.1.5.1.6 0 1-.4 1.3-1.2l-1.8-4.9h1.1z" fill="#00758F"/><path d="M14.2 23.1c.5.3 1.1.5 1.8.5.8 0 1.2-.4 1.2-1 0-.6-.4-.9-1.3-1.3-1.2-.5-1.9-1.1-1.9-2.2 0-1.2 1-2 2.4-2 .7 0 1.2.2 1.6.4l-.3.9c-.3-.2-.8-.4-1.4-.4-.8 0-1.2.5-1.2 1 0 .6.4.9 1.4 1.3 1.2.5 1.8 1.1 1.8 2.2 0 1.1-.9 2-2.4 2-.8 0-1.5-.2-2-.5l.3-.9zm7.6-6c1.8 0 2.9 1.4 2.9 3.6 0 1.7-.7 2.9-1.8 3.4l1.9 1-.6.8-2.5-1.4c-1.8-.1-2.8-1.5-2.8-3.7 0-2.2 1.2-3.7 2.9-3.7zm0 .9c-1.2 0-1.8 1.2-1.8 2.8s.6 2.8 1.8 2.8 1.8-1.2 1.8-2.8-.6-2.8-1.8-2.8zm3.7-.7h1.1v6.1h2.1v.9h-3.2v-7zm3.7 6.2h.8v.2h-.3v.6h-.2v-.6h-.3v-.2zm.9.8v-.8h.2l.25.5.25-.5h.2v.8h-.18v-.5l-.22.45h-.1l-.22-.45v.5h-.18z" fill="#F29111"/></svg>',            'postgresql' => '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><path d="M22.8 7.6c-2-1.4-4.7-1.8-6.8-.9-2.1-.9-4.8-.5-6.8.9-2.8 2-3.8 5.9-2.4 9.6 1 2.7 3 5.2 5.4 6.5.9.5 1.7.7 2.2.7v3.3c0 1 .8 1.8 1.8 1.8s1.8-.8 1.8-1.8v-3.3c.5 0 1.3-.2 2.2-.7 2.4-1.3 4.4-3.8 5.4-6.5 1.4-3.7.4-7.6-2.8-9.6z" fill="#336791"/><circle cx="13" cy="13.5" r="1.3" fill="#fff"/><circle cx="19" cy="13.5" r="1.3" fill="#fff"/></svg>',
            'supabase' => '<svg viewBox="0 0 256 263" xmlns="http://www.w3.org/2000/svg"><path d="M149.6 258.6c-6.7 8.4-20.3 3.8-20.5-7L126.7 93.6H233c19.2 0 30 22.2 18 37.3L149.6 258.6z" fill="#249361"/><path d="M106.4 4.4c6.7-8.5 20.3-3.8 20.5 7l1 158H23c-19.2 0-30-22.3-18-37.3L106.4 4.4z" fill="#3ECF8E"/></svg>',
            'firebase' => '<svg viewBox="0 0 256 322" xmlns="http://www.w3.org/2000/svg"><path d="M80.2 312.3c13.4 5.4 28 8.6 43.4 9.2 20.7.7 40.4-3.6 58.1-11.7-21.2-8.3-40.3-20.5-56.7-35.6-10.6 17-26.2 30.4-44.8 38.1z" fill="#FF9100"/><path d="M125 274.2C87.7 239.7 65.1 189.7 67 135c0-1.8.2-3.6.3-5.3-6.7-1.8-13.7-2.8-20.9-3.1-10.3-.3-20.2.9-29.6 3.6-10 17.4-16 37.4-16.7 58.9-1.9 55.3 31.5 103.6 80.1 123.2 18.6-7.7 34.2-21.1 44.8-38.1z" fill="#FFC400"/><path d="M134.8 0c-24.5 19.6-43.8 45.4-55.5 75.1-6.6 17.1-10.8 35.4-12.1 54.6 42.9 11 73.9 50.7 72.3 96.8-.6 17.5-5.9 33.8-14.5 47.7 16.3 15.1 35.5 27.3 56.6 35.6 42.5-19.6 72.6-61.9 74.3-111.8 1.2-32.4-11.3-61.2-28.8-85.5C208.5 86.7 134.8 0 134.8 0z" fill="#DD2C00"/></svg>',
            'xampp' => '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="26" height="26" rx="6" fill="#FB7A24"/><path d="M10.2 10.2l5.8 5.8-5.8 5.8m11.6-11.6L16 16l5.8 5.8" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg>',
            'git' => '<svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.6 17.4c-.8-.8-.8-2 0-2.8L14.6 2.6c.8-.8 2-.8 2.8 0l12 12c.8.8.8 2 0 2.8l-12 12c-.8.8-2 .8-2.8 0l-12-12z" fill="#EE513B"/><path d="M12.1 5.1l-1.2 1.2 3.2 3.1c-.2.3-.2.6-.2.9 0 .9.6 1.7 1.4 2v7.7c-.8.3-1.4 1.1-1.4 2 0 1.2 1 2.1 2.1 2.1 1.2 0 2.1-.9 2.1-2.1 0-.8-.5-1.5-1.2-1.9v-7.8l3 3c-.1.3-.2.6-.2.9 0 1.2 1 2.1 2.1 2.1 1.2 0 2.1-.9 2.1-2.1 0-1.2-.9-2.1-2.1-2.1-.2 0-.4 0-.7.1L18 10.9c.1-.2.1-.4.1-.6 0-1.2-.9-2.1-2.1-2.1-.2 0-.4 0-.6.1L12.1 5.1z" fill="#fff"/></svg>',
            'github' => '<svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><path fill="#000" d="M24 1.9a21.6 21.6 0 00-6.8 42.2c1 .2 1.8-.9 1.8-1.8v-2.9c-6 1.3-7.9-2.9-7.9-2.9a6.5 6.5 0 00-2.2-3.2C6.9 31.9 9 32 9 32a4.3 4.3 0 013.3 2c1.7 2.9 5.5 2.6 6.7 2.1a5.4 5.4 0 01.5-2.9C12.7 32 9 28 9 22.6A10.7 10.7 0 0111.9 15a6.2 6.2 0 01.3-6.4 8.9 8.9 0 016.4 2.9 15.1 15.1 0 015.4-.8 17.1 17.1 0 015.4.7 9 9 0 016.4-2.8 6.5 6.5 0 01.4 6.4A10.7 10.7 0 0139 22.6C39 28 35.3 32 28.5 33.2a5.4 5.4 0 01.5 2.9v6.2a1.8 1.8 0 001.9 1.8A21.7 21.7 0 0024 1.9z"/></svg>',
            'vite' => '<svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M29.9 6.1L16.7 29.6c-.3.5-1 .5-1.2 0L2.1 6.1c-.3-.5.1-1.2.7-1.1l13.2 2.4c.1 0 .2 0 .3 0L29.1 5c.6-.1 1 .5.8 1.1z" fill="url(#va)"/><path d="M22.3 2l-9.7 1.9c-.2 0-.3.2-.3.3l-.6 10.1c0 .2.2.4.4.4l2.7-.6c.3-.1.5.2.4.4l-.8 3.9c-.1.3.2.5.5.4l1.7-.5c.3-.1.5.1.5.4L15.8 25c-.1.4.4.6.6.3l.1-.2L24.4 9.2c.1-.3-.1-.6-.4-.5l-2.8.5c-.3.1-.5-.2-.4-.4L22.6 2.5c.1-.3-.1-.5-.3-.5z" fill="url(#vb)"/><defs><linearGradient id="va" x1="2" y1="4" x2="18" y2="26" gradientUnits="userSpaceOnUse"><stop stop-color="#41D1FF"/><stop offset="1" stop-color="#BD34FE"/></linearGradient><linearGradient id="vb" x1="15" y1="3" x2="18" y2="23" gradientUnits="userSpaceOnUse"><stop stop-color="#FFEA83"/><stop offset=".1" stop-color="#FFDD35"/><stop offset="1" stop-color="#FFA800"/></linearGradient></defs></svg>',
            'vercel' => '<svg viewBox="0 0 256 222" xmlns="http://www.w3.org/2000/svg"><polygon fill="#000" points="128,0 256,222 0,222"/></svg>',
            'tailwindcss' => '<svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16 7c-4.3 0-7 2.1-8 6.4 1.6-2.1 3.5-2.9 5.6-2.4 1.2.3 2.1 1.2 3 2.2 1.6 1.6 3.4 3.4 7.4 3.4 4.3 0 7-2.1 8-6.4-1.6 2.1-3.5 2.9-5.6 2.4-1.2-.3-2.1-1.2-3-2.2-1.6-1.6-3.4-3.4-7.4-3.4zM8 16.6c-4.3 0-7 2.1-8 6.4 1.6-2.1 3.5-2.9 5.6-2.4 1.2.3 2.1 1.2 3 2.2 1.6 1.6 3.4 3.4 7.4 3.4 4.3 0 7-2.1 8-6.4-1.6 2.1-3.5 2.9-5.6 2.4-1.2-.3-2.1-1.2-3-2.2-1.6-1.6-3.4-3.4-7.4-3.4z" fill="#38BDF8"/></svg>',
            'font awesome' => '<svg viewBox="0 0 256 258" xmlns="http://www.w3.org/2000/svg"><path d="M103.9 9.2c18.2 0 30.6 4.6 43 9.2l5.1 1.9c10.7 3.9 21.8 7.3 37.4 7.3 15.2 0 26.2-3.2 36.4-7l11.6-4.4c5.9-2.2 12-4.3 18.6-5.4v183.9c-7.7 1.5-14.3 3.8-20.8 6.2l-11.1 4.1c-10.9 4.1-22.4 7.9-38.7 7.9-15.4 0-26.4-3.3-37-7.1l-10.2-3.7c-10.8-3.9-22.2-7.3-37.7-7.3-12.9 0-22.7 2.3-31.6 5.3v-36.8c8.9-3 18.7-5.3 31.6-5.3 16.7 0 28.5 3.9 39.9 8.1l10.2 3.8c10 3.5 20.5 6.5 35.1 6.5 12.7 0 22.4-2.3 31.3-5.2V59.2c-8.8 2.9-18.6 5.2-31.3 5.2-15.4 0-26.5-3.3-37.1-7.1l-10.1-3.7C130.3 49.3 119.1 46 103.9 46c-15.3 0-26.2 3.2-36.5 7L58.1 56.5c-11 4.1-22.4 7.9-38.8 7.9H18.4V27.6h.9c16.4 0 27.8-3.8 38.8-7.9l9.3-3.5C77.5 12.7 88.7 9.2 103.9 9.2z" fill="#528DD7"/><rect x="0" y="0" width="36.8" height="257.4" rx="18.4" fill="#193154"/></svg>',
            'vs code' => '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><path d="M29 5l-5.8-2.8a1.7 1.7 0 00-2 .3L2.4 19.8a1.2 1.2 0 000 1.7l1.5 1.4a1.2 1.2 0 001.5.1L28.1 5.8A1.2 1.2 0 0130 6.7v-.1A1.7 1.7 0 0029 5z" fill="#0065A9"/><path d="M29 27l-5.8 2.8a1.7 1.7 0 01-2-.3L2.4 12.2a1.2 1.2 0 010-1.7l1.5-1.4a1.2 1.2 0 011.5-.1L28.1 26.2a1.2 1.2 0 001.9-.9v.1A1.7 1.7 0 0129 27z" fill="#007ACC"/><path d="M23.2 29.7a1.7 1.7 0 01-2-.3A1 1 0 0023 28.7V3.3a1 1 0 00-1.7-.7 1.7 1.7 0 012-.3L29 5a1.7 1.7 0 011 1.6v18.8a1.7 1.7 0 01-1 1.6l-5.8 2.7z" fill="#1F9CF0"/></svg>',
            'capacitor' => '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><path d="M29.7 17.8c.3.3.3.5 0 .8l-3.3 3.2c-.2.2-.3.3-.6.1L16 12.1l-5.9-6c-.2-.2-.2-.3 0-.5l3.5-3.5c.2-.2.3-.2.5 0l4.3 4.3 1.2 1.1c.2.1.3.4.5.4L25.9 2c.2-.2.4-.2.6 0l3.4 3.3c.3.3.3.4 0 .7l-5.4 5.4c-.4.4-.3.5 0 .9l5.2 5.5zM15.9 20l-9.7-9.8c-.2-.2-.4-.2-.6 0l-3.3 3.3c-.3.3-.3.5 0 .8l5.3 5.3c.4.4.4.5 0 .9l-5.4 5.4c-.3.3-.3.4 0 .7l3.3 3.3c.3.3.4.3.7 0l5.9-5.9 1.6 1.6 4.3 4.3c.2.2.3.2.5 0l3.5-3.5c.2-.2.2-.3 0-.5l-6.1-5.9z" fill="#56B1FC"/></svg>',
            'android studio' => '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><circle cx="16" cy="16" r="13" fill="#202C3D" stroke="#3DDC84" stroke-width="2"/><path d="M16 7l-6 17h3l1.2-3.5h3.6L19 24h3L16 7zm-1 10.5l1-3.2 1 3.2h-2z" fill="#3DDC84"/></svg>',
            'docker' => '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><path d="M29.4 13.7c-.7-.5-2.3-.7-3.5-.4-.2-1.2-.9-2.3-2-3.1l-.4-.3-.3.4c-.6.8-.9 2-.8 3 .1.7.3 1.5.8 2.1-.5.3-1.2.5-2.2.5H2.8l-.1.6c-.2 2 .2 4 1.3 5.8 1.5 2.4 3.9 3.6 7.1 3.6 6.8 0 11.9-3.1 14.3-8.8.9 0 2.9 0 3.9-2 .1-.1.3-.6.4-.8l-.3-.6z" fill="#2496ED"/><g fill="#2496ED"><rect x="6" y="12" width="3" height="2.7"/><rect x="10" y="12" width="3" height="2.7"/><rect x="14" y="12" width="3" height="2.7"/><rect x="10" y="8.6" width="3" height="2.7"/><rect x="14" y="8.6" width="3" height="2.7"/><rect x="18" y="12" width="3" height="2.7"/></g></svg>',
            'node.js' => '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><path d="M16 2.5l11.5 6.6v13.8L16 29.5 4.5 22.9V9.1L16 2.5z" fill="#539E43"/></svg>',
            'vue' => '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><path d="M2 5h5.5L16 19.8 24.5 5H30L16 29 2 5z" fill="#41B883"/><path d="M7.5 5h5.1L16 11.2 19.4 5h5.1L16 19.8 7.5 5z" fill="#35495E"/></svg>',
            'next.js' => '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><circle cx="16" cy="16" r="14" fill="#000"/><path d="M11 21V11h1.8l8.8 11.4-1.3 1L12.6 13v8H11zm8.4-10h1.6v7.4l-1.6-2V11z" fill="#fff"/></svg>',
            'figma' => '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><path d="M11 16a3.5 3.5 0 113.5-3.5V16H11zm0 7a3.5 3.5 0 113.5-3.5V23A3.5 3.5 0 0111 23z" fill="#0ACF83"/><path d="M11 9a3.5 3.5 0 113.5-3.5V9H11z" fill="#F24E1E"/><path d="M14.5 2h3.5a3.5 3.5 0 110 7h-3.5V2z" fill="#FF7262"/><path d="M14.5 9H18a3.5 3.5 0 110 7h-3.5V9z" fill="#A259FF"/><circle cx="18" cy="19.5" r="3.5" fill="#1ABCFE"/></svg>',
            'gemini' => '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="g" x1="3" y1="21" x2="21" y2="3" gradientUnits="userSpaceOnUse"><stop stop-color="#4285F4"/><stop offset=".52" stop-color="#9B72CB"/><stop offset="1" stop-color="#D96570"/></linearGradient></defs><path fill="url(#g)" d="M12 2c.9 4.5 2.5 7.1 4.1 8.3C17.8 11.6 19.7 12 22 12c-4.5.9-7.1 2.5-8.3 4.1C12.4 17.8 12 19.7 12 22c-.9-4.5-2.5-7.1-4.1-8.3C6.2 12.4 4.3 12 2 12c4.5-.9 7.1-2.5 8.3-4.1C11.6 6.2 12 4.3 12 2z"/></svg>',
            'chromium' => '<svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path fill="#a2c2fa" d="M256 140h228a256 256 0 01-240 371.7"/><path fill="#6199f6" d="M357 314L244 511.7A256 256 0 0140 118"/><path fill="#396bd7" d="M256 140h228a256 256 0 00-444-22l115 196"/><circle cx="256" cy="256" r="105" fill="#4687f4" stroke="#f1f1f1" stroke-width="24"/></svg>',
        ];

        $svg = $svgs[$key] ?? null;

        return [
            'src' => $svg ? 'data:image/svg+xml,'.rawurlencode($svg) : null,
            'isLight' => in_array($key, $lightIcons, true),
        ];
    }

    /**
     * Extract clean display brand name from profile.
     */
    public static function brandName(Profile $profile): string
    {
        if (filled($profile->brand_name)) {
            return (string) $profile->brand_name;
        }

        $firstWord = Str::of($profile->name)->trim()->explode(' ')->first() ?: 'Portfolio';

        return Str::ucfirst(Str::lower($firstWord)).'.dev';
    }

    /**
     * Extract handle or readable subtitle from social URL.
     */
    public static function socialHandle(?string $url, string $fallback): string
    {
        if (! filled($url)) {
            return $fallback;
        }

        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');
        if ($path === '') {
            return $fallback;
        }

        $segment = Str::afterLast($path, '/');

        return Str::startsWith($segment, '@') ? $segment : '@'.$segment;
    }

    /**
     * Convert a Spotify URL into an open URL and embed URL.
     *
     * @return array{openUrl: string, embedUrl: string}
     */
    public static function spotifyLinks(?string $spotifyUrl): array
    {
        $defaultId = '3XXwLc91K6JYhtotQO98S4';
        $openUrl = "https://open.spotify.com/playlist/{$defaultId}";
        $embedUrl = "https://open.spotify.com/embed/playlist/{$defaultId}?utm_source=generator&theme=0";

        if (filled($spotifyUrl) && preg_match('#open\.spotify\.com/(playlist|album|track|artist)/([A-Za-z0-9]+)#', $spotifyUrl, $matches)) {
            $type = $matches[1];
            $id = $matches[2];
            $openUrl = "https://open.spotify.com/{$type}/{$id}";
            $embedUrl = "https://open.spotify.com/embed/{$type}/{$id}?utm_source=generator&theme=0";
        }

        return [
            'openUrl' => $openUrl,
            'embedUrl' => $embedUrl,
        ];
    }

    /**
     * Split project subtitle string into trimmed tag names.
     *
     * @return list<string>
     */
    public static function parseTags(?string $subtitle): array
    {
        if (! filled($subtitle)) {
            return [];
        }

        return collect(preg_split('/\s*[,;|]\s*/', $subtitle) ?: [])
            ->map(fn (string $tag): string => trim($tag))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Build fallback showcase items if a category has no records in database yet.
     *
     * @return array<string, Collection<int, Item>>
     */
    public static function showcaseFallbacks(Collection $groupedItems): array
    {
        $makeItem = static function (array $attributes): Item {
            $item = new Item($attributes);
            $item->id = $attributes['id'];

            return $item;
        };

        $defaults = [
            'skills' => collect([
                ['id' => -1, 'title' => 'React', 'subtitle' => 'Frontend Development'],
                ['id' => -2, 'title' => 'JavaScript', 'subtitle' => 'Frontend Development'],
                ['id' => -3, 'title' => 'HTML5', 'subtitle' => 'Frontend Development'],
                ['id' => -4, 'title' => 'CSS3', 'subtitle' => 'Frontend Development'],
                ['id' => -5, 'title' => 'Tailwind CSS', 'subtitle' => 'Frontend Development'],
                ['id' => -6, 'title' => 'Python', 'subtitle' => 'Backend & Database'],
                ['id' => -7, 'title' => 'PHP', 'subtitle' => 'Backend & Database'],
                ['id' => -8, 'title' => 'Laravel', 'subtitle' => 'Backend & Database'],
                ['id' => -9, 'title' => 'MySQL', 'subtitle' => 'Backend & Database'],
                ['id' => -10, 'title' => 'Supabase', 'subtitle' => 'Backend & Database'],
                ['id' => -11, 'title' => 'Firebase', 'subtitle' => 'Backend & Database'],
                ['id' => -12, 'title' => 'XAMPP', 'subtitle' => 'Backend & Database'],
                ['id' => -13, 'title' => 'Git', 'subtitle' => 'Tools & DevOps'],
                ['id' => -14, 'title' => 'GitHub', 'subtitle' => 'Tools & DevOps'],
                ['id' => -15, 'title' => 'Vite', 'subtitle' => 'Tools & DevOps'],
                ['id' => -16, 'title' => 'Vercel', 'subtitle' => 'Tools & DevOps'],
            ])->map($makeItem),
        ];

        return $defaults;
    }
}
