import hljs from 'highlight.js/lib/core';
import javascript from 'highlight.js/lib/languages/javascript';
import typescript from 'highlight.js/lib/languages/typescript';
import xml from 'highlight.js/lib/languages/xml'; // HTML, XML, SVG
import css from 'highlight.js/lib/languages/css';
import php from 'highlight.js/lib/languages/php';
import bash from 'highlight.js/lib/languages/bash';
import json from 'highlight.js/lib/languages/json';
import yaml from 'highlight.js/lib/languages/yaml';
import markdown from 'highlight.js/lib/languages/markdown';
import sql from 'highlight.js/lib/languages/sql';
import diff from 'highlight.js/lib/languages/diff';
import ini from 'highlight.js/lib/languages/ini'; // .env config
import plaintext from 'highlight.js/lib/languages/plaintext';
import '../../css/vibe/highlightjs.css';

// Register standard web development languages
hljs.registerLanguage('javascript', javascript);
hljs.registerLanguage('js', javascript);
hljs.registerLanguage('typescript', typescript);
hljs.registerLanguage('ts', typescript);
hljs.registerLanguage('xml', xml);
hljs.registerLanguage('html', xml);
hljs.registerLanguage('svg', xml);
hljs.registerLanguage('css', css);
hljs.registerLanguage('php', php);
hljs.registerLanguage('bash', bash);
hljs.registerLanguage('sh', bash);
hljs.registerLanguage('shell', bash);
hljs.registerLanguage('zsh', bash);
hljs.registerLanguage('json', json);
hljs.registerLanguage('yaml', yaml);
hljs.registerLanguage('yml', yaml);
hljs.registerLanguage('markdown', markdown);
hljs.registerLanguage('md', markdown);
hljs.registerLanguage('sql', sql);
hljs.registerLanguage('diff', diff);
hljs.registerLanguage('ini', ini);
hljs.registerLanguage('env', ini);
hljs.registerLanguage('plaintext', plaintext);
hljs.registerLanguage('text', plaintext);
hljs.registerLanguage('txt', plaintext);
hljs.registerLanguage('none', plaintext);

// Configure highlight.js to suppress unescaped HTML warnings
hljs.configure({ ignoreUnescapedHTML: true });

// Register Blade language support
hljs.registerLanguage('blade', function(hljs) {
    return {
        name: 'Blade',
        aliases: ['blade.php', 'blade', 'html.blade'],
        case_insensitive: true,
        subLanguage: 'xml',
        contains: [
            hljs.COMMENT(/\{\{--/, /--\}\}/),
            {
                className: 'template-variable',
                begin: /\{\{\{?/,
                end: /\}\}\}?/,
                contains: [
                    {
                        subLanguage: 'php',
                        begin: /\S/,
                        end: /(?=\}\}\}?)/,
                    }
                ]
            },
            {
                className: 'keyword',
                begin: /@\b(if|else|elseif|endif|unless|endunless|isset|endisset|empty|endempty|auth|endauth|guest|endguest|switch|case|break|default|endswitch|for|endfor|foreach|endforeach|forelse|endforelse|while|endwhile|continue|include|includeIf|includeWhen|includeFirst|each|extends|section|endsection|yield|show|parent|stack|push|pushOnce|endpush|endpushOnce|prepend|endprepend|component|endcomponent|slot|endslot|props|aware|wire|livewireStyles|livewireScripts|vibeStyles|vibeScripts|vite|session|csrf|method)\b/,
                starts: {
                    end: /(?=\n|$)/,
                    subLanguage: 'php'
                }
            },
            {
                className: 'keyword',
                begin: /@[a-zA-Z0-9_-]+/
            }
        ]
    };
});

window.hljs = hljs;

export function decodeBase64(str) {
    if (!str) return '';
    try {
        const binString = atob(str);
        const bytes = Uint8Array.from(binString, (m) => m.codePointAt(0));
        return new TextDecoder().decode(bytes);
    } catch {
        try {
            return atob(str);
        } catch {
            return str;
        }
    }
}

function decodeHtmlEntities(str) {
    if (!str) return '';
    return str
        .replace(/&lt;/g, '<')
        .replace(/&gt;/g, '>')
        .replace(/&quot;/g, '"')
        .replace(/&#039;/g, "'")
        .replace(/&amp;/g, '&');
}

export function cleanAndUnindent(raw) {
    if (!raw) return '';
    // Normalize custom vibe tags
    raw = raw.replace(/<x-vibe::([a-zA-Z0-9\-\.]+)/g, '<vibe:$1')
             .replace(/<\/x-vibe::([a-zA-Z0-9\-\.]+)/g, '</vibe:$1');
    
    // Normalize line endings
    raw = raw.replace(/\r\n|\r/g, '\n');
    
    // Trim initial and trailing empty/whitespace-only lines
    raw = raw.replace(/^(\s*\n)+/, '').replace(/(\n\s*)+$/, '');
    
    const lines = raw.split('\n');
    if (lines.length <= 1) return raw.trim();

    let allMinIndent = null;
    for (const line of lines) {
        if (!line.trim()) continue;
        const indent = line.match(/^(\s*)/)[1].length;
        if (allMinIndent === null || indent < allMinIndent) allMinIndent = indent;
    }

    if (allMinIndent !== null && allMinIndent > 0) {
        return lines.map(l => l.replace(new RegExp('^\\s{' + allMinIndent + '}'), '')).join('\n');
    }

    // If first line was trimmed by Blade/Blaze to 0 indent, check common indent of remaining lines
    if (allMinIndent === 0 && lines.length > 1) {
        let subMinIndent = null;
        for (let i = 1; i < lines.length; i++) {
            const line = lines[i];
            if (!line.trim()) continue;
            const indent = line.match(/^(\s*)/)[1].length;
            if (subMinIndent === null || indent < subMinIndent) subMinIndent = indent;
        }
        if (subMinIndent !== null && subMinIndent > 0) {
            for (let i = 1; i < lines.length; i++) {
                lines[i] = lines[i].replace(new RegExp('^\\s{' + subMinIndent + '}'), '');
            }
            return lines.join('\n');
        }
    }

    return raw;
}

export function highlightElement(el) {
    if (!el || el.dataset.highlighted === 'yes') return;
    try {
        // Extract raw code: prefer untouched base64 payload if available
        let rawCode = '';
        const rawCodeBase64 = el.getAttribute('vibe:highlight:raw-code-base64');
        const existingRawCode = el.getAttribute('vibe:highlight:raw-code');
        if (rawCodeBase64) {
            rawCode = decodeBase64(rawCodeBase64);
        } else if (existingRawCode) {
            rawCode = existingRawCode;
        } else {
            rawCode = cleanAndUnindent(decodeHtmlEntities(el.innerHTML));
        }
        
        // Save clean raw code for copy button and gutter
        el.setAttribute('vibe:highlight:raw-code', rawCode);
        
        // Detect language from class e.g. language-blade
        let lang = null;
        const langMatch = el.className.match(/\blanguage-([a-zA-Z0-9_-]+)\b/);
        if (langMatch) {
            lang = langMatch[1].toLowerCase();
        }
        
        // Compute and update line numbers in gutter
        const totalLines = rawCode ? rawCode.split('\n').length : 1;
        const card = el.closest('.group\\/highlight') || el.closest('.vibe-preview-code, [vibe\\:preview\\:code]') || el.parentElement?.parentElement;
        if (card) {
            const gutter = card.querySelector('.vibe-highlight-gutter');
            if (gutter) {
                let gutterHtml = '';
                for (let i = 1; i <= totalLines; i++) {
                    gutterHtml += `<div>${i}</div>`;
                }
                gutter.innerHTML = gutterHtml;
            }
        }
        
        // Highlight with highlight.js
        let highlighted = '';
        if (lang && hljs.getLanguage(lang)) {
            highlighted = hljs.highlight(rawCode, { language: lang }).value;
        } else {
            highlighted = hljs.highlightAuto(rawCode).value;
        }
        
        el.innerHTML = highlighted;
        el.dataset.highlighted = 'yes';
    } catch (e) {
        console.warn('[VibeHighlight] Highlight error:', e);
    }
}

let _highlightObserver = null;

function yieldToMain() {
    if (typeof window !== 'undefined' && 'scheduler' in window && typeof window.scheduler?.yield === 'function') {
        return window.scheduler.yield();
    }
    return new Promise((resolve) => setTimeout(resolve, 0));
}

function getHighlightObserver() {
    if (typeof IntersectionObserver === 'undefined') return null;
    if (!_highlightObserver) {
        _highlightObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                observer.unobserve(el);
                if (el.dataset.highlighted !== 'yes') {
                    highlightElement(el);
                }
            });
        }, { rootMargin: '250px' });
    }
    return _highlightObserver;
}

export function highlightAll() {
    const run = async () => {
        const blocks = Array.from(
            document.querySelectorAll('code.highlight-code:not([data-highlighted="yes"]), code[vibe\\:highlight]:not([data-highlighted="yes"])')
        );
        if (blocks.length === 0) return;

        const observer = getHighlightObserver();
        const immediate = [];
        const vh = typeof window !== 'undefined' ? (window.innerHeight || 800) : 800;

        for (const el of blocks) {
            // Skip hidden blocks (e.g. inactive <vibe:preview> Code tabs); highlighted on demand when revealed
            if (el.offsetParent === null) continue;

            if (observer) {
                const rect = el.getBoundingClientRect();
                if (rect.top > vh + 250 || rect.bottom < -250) {
                    observer.observe(el);
                    continue;
                }
            }
            immediate.push(el);
        }

        // Break up highlighting work with a 50ms budget to avoid blocking INP/main thread
        let deadline = (typeof performance !== 'undefined' ? performance.now() : 0) + 50;
        for (const el of immediate) {
            if (!el.isConnected || el.dataset.highlighted === 'yes') continue;
            highlightElement(el);
            if (typeof performance !== 'undefined' && performance.now() >= deadline) {
                await yieldToMain();
                deadline = performance.now() + 50;
            }
        }
    };

    if (typeof requestAnimationFrame !== 'undefined') {
        requestAnimationFrame(() => { run(); });
    } else {
        run();
    }
}

window.VibeHighlight = {
    highlightElement,
    highlightAll,
    cleanAndUnindent,
    decodeBase64,
    highlightAuto(code) {
        return hljs.highlightAuto(code).value;
    },
    highlight(code, language) {
        if (language && hljs.getLanguage(language)) {
            return hljs.highlight(code, { language }).value;
        }
        return hljs.highlightAuto(code).value;
    }
};

// Highlight all blocks immediately
highlightAll();

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', highlightAll);
}
document.addEventListener('livewire:navigating', () => {
    if (_highlightObserver) {
        _highlightObserver.disconnect();
    }
});
document.addEventListener('livewire:navigated', highlightAll);
window.addEventListener('vibe-highlight-ready', highlightAll);

// Dispatch global ready event
window.dispatchEvent(new CustomEvent('vibe-highlight-ready'));
