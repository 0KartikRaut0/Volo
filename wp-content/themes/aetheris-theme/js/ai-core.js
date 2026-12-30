/**
 * Aetheris AI Core Interactions
 * Version 4.3.0: Nav submenu bridge + click toggle
 */

document.addEventListener('DOMContentLoaded', () => {
    // Nav: click/tap submenus (Company # links, mobile)
    const navParents = document.querySelectorAll('.aetheris-nav-list > li.menu-item-has-children');
    navParents.forEach((li) => {
        const link = li.querySelector(':scope > a');
        if (!link) return;
        link.setAttribute('aria-haspopup', 'true');
        link.setAttribute('aria-expanded', 'false');
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href') || '';
            const isPlaceholder = href === '#' || href.endsWith('#');
            const narrow = window.matchMedia('(max-width: 900px)').matches;
            if (!isPlaceholder && !narrow) return;
            e.preventDefault();
            const wasOpen = li.classList.contains('is-open');
            navParents.forEach((other) => {
                if (other !== li) {
                    other.classList.remove('is-open');
                    const a = other.querySelector(':scope > a');
                    if (a) a.setAttribute('aria-expanded', 'false');
                }
            });
            li.classList.toggle('is-open', !wasOpen);
            link.setAttribute('aria-expanded', String(!wasOpen));
        });
    });
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.aetheris-nav')) {
            navParents.forEach((li) => {
                li.classList.remove('is-open');
                const a = li.querySelector(':scope > a');
                if (a) a.setAttribute('aria-expanded', 'false');
            });
        }
    });
    // 0. Safety: Check if Control Center variables exist
    const control = window.aetherisControl || { showLog: true, voiceEnabled: true, colorShiftEnabled: true };

    const nebula = document.querySelector('.aetheris-nebula');
    const aiInput = document.querySelector('#aetheris-ai-input');
    const aiBar = document.querySelector('.ai-command-bar');
    const thoughtLog = document.querySelector('#aetheris-thought-log');
    const micBtn = document.querySelector('#aetheris-mic-btn');
    const root = document.documentElement;

    // Handle Log Visibility
    if (thoughtLog && !control.showLog) {
        thoughtLog.style.display = 'none';
    }

    // Handle Mic Visibility
    if (micBtn && !control.voiceEnabled) {
        micBtn.style.display = 'none';
    }

    // 1. Initial Animations
    gsap.from('.home-prompt-row, .home-mosaic > .card', {
        duration: 1.2,
        y: 30,
        stagger: 0.08,
        ease: 'power3.out',
        clearProps: 'transform',
    });
    if (nebula) {
        gsap.to(nebula, { duration: 40, scale: 1.2, rotate: 10, repeat: -1, yoyo: true, ease: 'sine.inOut' });
    }

    // 2. Thought Log Logic
    const addLog = (message) => {
        if (!thoughtLog || !control.showLog) return;
        const logItem = document.createElement('div');
        logItem.innerText = `> ${message.toUpperCase()}`;
        logItem.style.opacity = "0.7";
        thoughtLog.prepend(logItem);
        if (thoughtLog.children.length > 12) thoughtLog.removeChild(thoughtLog.lastChild);
    };

    // 3. Helper: Map Intent Colors
    const getNebulaColors = (hex) => {
        const h = hex.toLowerCase();
        if (h.includes('32cd32')) return { c1: 'rgba(50, 205, 50, 0.4)', c2: 'rgba(34, 139, 34, 0.3)' }; 
        if (h.includes('9d50bb')) return { c1: 'rgba(157, 80, 187, 0.4)', c2: 'rgba(112, 0, 255, 0.3)' }; 
        if (h.includes('ff4b2b')) return { c1: 'rgba(255, 75, 43, 0.4)', c2: 'rgba(255, 0, 0, 0.3)' }; 
        return { c1: 'rgba(0, 210, 255, 0.25)', c2: 'rgba(157, 80, 187, 0.25)' }; 
    };

    // 4. Query Processing
    const processQuery = async (query) => {
        if (!query || query.includes('...')) return;

        if (aiInput) aiInput.value = 'THINKING...';
        addLog(`Analyzing intent: "${query}"`);
        
        if (aiBar) {
            gsap.to(aiBar, { borderColor: '#9d50bb', boxShadow: '0 0 60px rgba(157, 80, 187, 0.4)', duration: 0.4 });
        }

        try {
            const response = await fetch(aetherisVars.restUrl + '/query', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': aetherisVars.nonce },
                body: JSON.stringify({ query })
            });

            const data = await response.json();

            if (!response.ok || data.code || !data.answer) {
                const msg = (data.message && typeof data.message === 'string')
                    ? data.message
                    : 'Could not get an answer. Try pricing, services, or contact.';
                if (aiInput) aiInput.value = msg;
                addLog('Query failed or empty response.');
                return;
            }
            
            if (data.reasoning && Array.isArray(data.reasoning)) {
                data.reasoning.forEach((reason, index) => {
                    setTimeout(() => addLog(reason), index * 300);
                });
            }

            if (aiInput) {
                aiInput.value = '';
                const answer = String(data.answer);
                let i = 0;
                const typeText = () => {
                    if (i < answer.length) {
                        aiInput.value += answer.charAt(i);
                        i++;
                        setTimeout(typeText, 15);
                    }
                };
                setTimeout(typeText, data.reasoning && data.reasoning.length ? data.reasoning.length * 300 : 0);
            }

            // COLOR TRANSITION (Respects Feature Flag)
            if (data.color && control.colorShiftEnabled) {
                const colors = getNebulaColors(data.color);
                gsap.to(root, { '--nebula-1': colors.c1, '--nebula-2': colors.c2, duration: 2, ease: 'power2.out' });
                if (aiBar) {
                    gsap.to(aiBar, { borderColor: data.color, boxShadow: `0 0 60px ${data.color}88`, duration: 0.8 });
                }
                gsap.to(root, { '--accent': data.color, duration: 0.8 });
            }

            if (data.action === 'scroll_to') {
                setTimeout(() => {
                    const target = document.querySelector(data.target);
                    if (target) {
                        gsap.to(window, { duration: 1.5, scrollTo: { y: target, offsetY: 130 }, ease: 'power3.inOut' });
                        gsap.fromTo(target, { outline: `0px solid ${data.color}00` }, { outline: `4px solid ${data.color}ff`, scale: 1.02, duration: 0.5, yoyo: true, repeat: 1 });
                    }
                }, 1000);
            }

            // NEW: URL Navigation
            if (data.action === 'navigate' && data.url) {
                setTimeout(() => {
                    window.location.href = data.url;
                }, 2000); // Small delay to read the AI answer first
            }
        } catch (error) {
            if (aiInput) aiInput.value = 'ERROR: SYSTEM_DISCONNECT';
            addLog('Critical connection error.');
        }
    };

    // Voice Interface (Respects Feature Flag)
    if ('webkitSpeechRecognition' in window && micBtn && control.voiceEnabled) {
        const recognition = new webkitSpeechRecognition();
        recognition.onresult = (e) => {
            const t = e.results[0][0].transcript;
            if (aiInput) aiInput.value = t;
            processQuery(t);
        };
        micBtn.addEventListener('click', () => {
            recognition.start();
            addLog('Mic active...');
        });
    }

    if (aiInput) {
        aiInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') processQuery(aiInput.value);
        });
        const params = new URLSearchParams(window.location.search);
        const prompt = params.get('prompt');
        if (prompt) {
            aiInput.value = prompt;
            setTimeout(() => processQuery(prompt), 400);
        }
    }

    document.querySelectorAll('.contact-prompts .home-chip[data-query]').forEach((chip) => {
        chip.addEventListener('click', () => {
            const q = chip.getAttribute('data-query');
            if (!q || !window.aetherisVars?.homeUrl) return;
            window.location.href = `${aetherisVars.homeUrl}?prompt=${encodeURIComponent(q)}`;
        });
    });

    // Home prompt chips → command bar
    const processQueryRef = processQuery;
    document.querySelectorAll('.home-chip[data-query]').forEach((chip) => {
        chip.addEventListener('click', () => {
            const q = chip.getAttribute('data-query');
            if (!q || !aiInput) return;
            aiInput.focus();
            aiInput.value = q;
            gsap.fromTo(aiBar, { scale: 1 }, { scale: 1.02, duration: 0.15, yoyo: true, repeat: 1 });
            processQueryRef(q);
        });
    });

    // Delivery process steps
    const processCopy = [
        'Weekly check-ins, transparent budget, one team from prototype to production.',
        'Workshops, UX flows, and content hierarchy before we write production code.',
        'Sprint demos, automated tests, and staging URLs you can share with stakeholders.',
        'Production deploy, handoff docs, editor training, and optional retainer support.',
    ];
    const processSteps = document.querySelectorAll('.process-step');
    const readout = document.querySelector('#home-process-readout');
    processSteps.forEach((step) => {
        step.addEventListener('click', () => {
            const idx = parseInt(step.getAttribute('data-step'), 10) || 0;
            processSteps.forEach((s) => {
                s.classList.remove('is-active');
                s.setAttribute('aria-selected', 'false');
            });
            step.classList.add('is-active');
            step.setAttribute('aria-selected', 'true');
            if (readout && processCopy[idx]) {
                readout.textContent = processCopy[idx];
                gsap.fromTo(readout, { opacity: 0.4 }, { opacity: 1, duration: 0.35 });
            }
        });
    });

    // Scroll reveal for lower sections
    const sections = document.querySelectorAll('.home-section');
    if (sections.length && 'IntersectionObserver' in window) {
        const io = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('reveal-in');
                        io.unobserve(entry.target);
                    }
                });
            },
            { rootMargin: '0px 0px -8% 0px', threshold: 0.12 }
        );
        sections.forEach((sec) => io.observe(sec));
    }

    // Tech stack pills
    const stackReadout = document.querySelector('#home-stack-readout');
    document.querySelectorAll('.stack-pill').forEach((pill) => {
        const activate = () => {
            document.querySelectorAll('.stack-pill').forEach((p) => p.classList.remove('is-active'));
            pill.classList.add('is-active');
            if (stackReadout) {
                stackReadout.textContent = pill.getAttribute('data-stack') || pill.textContent;
            }
        };
        pill.addEventListener('mouseenter', activate);
        pill.addEventListener('focus', activate);
        pill.addEventListener('click', activate);
    });

    // Testimonials rotation
    const testimonialCards = document.querySelectorAll('.testimonial-card');
    const testimonialDots = document.querySelectorAll('.testimonial-dot');
    let testimonialIndex = 0;
    const setTestimonial = (idx) => {
        testimonialIndex = idx;
        testimonialCards.forEach((card, i) => card.classList.toggle('is-active', i === idx));
        testimonialDots.forEach((dot, i) => {
            dot.classList.toggle('is-active', i === idx);
        });
    };
    testimonialDots.forEach((dot) => {
        dot.addEventListener('click', () => setTestimonial(parseInt(dot.getAttribute('data-index'), 10) || 0));
    });
    if (testimonialCards.length > 1) {
        setInterval(() => {
            setTestimonial((testimonialIndex + 1) % testimonialCards.length);
        }, 7000);
    }

    // Contact form
    const contactForm = document.querySelector('#aetheris-contact-form');
    const contactNote = document.querySelector('.contact-form-note--js');
    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (contactNote) {
                contactNote.hidden = false;
                contactNote.classList.remove('is-error');
                contactNote.textContent = 'Sending…';
            }
            const data = Object.fromEntries(new FormData(contactForm).entries());
            try {
                const response = await fetch(aetherisVars.restUrl + '/contact', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-WP-Nonce': aetherisVars.nonce,
                    },
                    body: JSON.stringify(data),
                });
                const json = await response.json();
                if (!response.ok) {
                    const errMsg = json.message || json?.data?.message || 'Send failed';
                    throw new Error(errMsg);
                }
                if (contactNote) {
                    contactNote.textContent = json.message || 'Message sent.';
                }
                contactForm.reset();
            } catch (err) {
                if (contactNote) {
                    contactNote.classList.add('is-error');
                    contactNote.textContent = err.message || 'Could not send. Try the mailto link.';
                }
            }
        });
    }

    addLog('Aetheris Master Control online.');
});
