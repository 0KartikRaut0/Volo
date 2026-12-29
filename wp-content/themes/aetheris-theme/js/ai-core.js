/**
 * Aetheris AI Core Interactions
 * Level 2: Voice, 3D Tilt, Thought Log, and Real LLM Support
 */

document.addEventListener('DOMContentLoaded', () => {
    const nebula = document.querySelector('.aetheris-nebula');
    const aiInput = document.querySelector('#aetheris-ai-input');
    const aiBar = document.querySelector('.ai-command-bar');
    const thoughtLog = document.querySelector('#aetheris-thought-log');
    const micBtn = document.querySelector('#aetheris-mic-btn');
    const cards = document.querySelectorAll('.card');

    // 1. Initial Animations
    gsap.from('.card', { duration: 1.2, y: 40, opacity: 0, stagger: 0.1, ease: 'power3.out' });
    if (nebula) {
        gsap.to(nebula, { duration: 40, scale: 1.3, rotate: 15, repeat: -1, yoyo: true, ease: 'sine.inOut' });
    }

    // 2. 3D Magnetic Tilt Effect
    cards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = (y - centerY) / 10;
            const rotateY = (centerX - x) / 10;

            gsap.to(card, {
                rotateX: rotateX,
                rotateY: rotateY,
                transformPerspective: 1000,
                duration: 0.1,
                ease: 'none'
            });
        });

        card.addEventListener('mouseleave', () => {
            gsap.to(card, { rotateX: 0, rotateY: 0, duration: 0.5, ease: 'power2.out' });
        });
    });

    // 3. Thought Log Logic
    const addLog = (message) => {
        if (!thoughtLog) return;
        const logItem = document.createElement('div');
        logItem.innerText = `> ${message.toUpperCase()}`;
        thoughtLog.prepend(logItem);
        gsap.to(logItem, { opacity: 0.7, y: 5, duration: 0.3 });
        
        // Remove old logs
        if (thoughtLog.children.length > 12) {
            thoughtLog.removeChild(thoughtLog.lastChild);
        }
    };

    // 4. Voice Command Interface
    if ('webkitSpeechRecognition' in window && micBtn) {
        const recognition = new webkitSpeechRecognition();
        recognition.continuous = false;
        recognition.interimResults = false;

        micBtn.addEventListener('click', () => {
            recognition.start();
            micBtn.classList.add('active');
            addLog('Voice module activated. Listening...');
        });

        recognition.onresult = (event) => {
            const transcript = event.results[0][0].transcript;
            aiInput.value = transcript;
            micBtn.classList.remove('active');
            processQuery(transcript);
        };

        recognition.onerror = () => {
            micBtn.classList.remove('active');
            addLog('Voice module error.');
        };
    }

    // 5. Query Processing
    const processQuery = async (query) => {
        if (!query || query.includes('...')) return;

        aiInput.value = 'THINKING...';
        addLog(`Analyzing intent: "${query}"`);
        
        gsap.to(aiBar, { borderColor: '#9d50bb', boxShadow: '0 0 40px rgba(157, 80, 187, 0.8)', duration: 0.4 });

        try {
            const response = await fetch(aetherisVars.restUrl + '/query', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': aetherisVars.nonce },
                body: JSON.stringify({ query })
            });

            const data = await response.json();
            
            // Log reasoning
            if (data.reasoning) {
                data.reasoning.forEach((reason, index) => {
                    setTimeout(() => addLog(reason), index * 400);
                });
            }

            // Typing effect for answer
            aiInput.value = '';
            let i = 0;
            const typeText = () => {
                if (i < data.answer.length) {
                    aiInput.value += data.answer.charAt(i);
                    i++;
                    setTimeout(typeText, 15);
                }
            };
            setTimeout(typeText, data.reasoning ? data.reasoning.length * 400 : 0);

            // Visuals
            if (data.color) {
                const hue = getHueShift(data.color);
                gsap.to(aiBar, { borderColor: data.color, boxShadow: `0 0 50px ${data.color}aa`, duration: 0.8 });
                if (nebula) {
                    gsap.to(nebula, { filter: `blur(80px) hue-rotate(${hue}deg) saturate(2)`, duration: 2.5 });
                }
            }

            // Navigation
            if (data.action === 'scroll_to') {
                setTimeout(() => {
                    const target = document.querySelector(data.target);
                    if (target) {
                        gsap.to(window, { duration: 1.5, scrollTo: { y: target, offsetY: 130 }, ease: 'power3.inOut' });
                        gsap.fromTo(target, { outline: `0px solid ${data.color}00` }, { outline: `4px solid ${data.color}ff`, scale: 1.04, duration: 0.5, yoyo: true, repeat: 1 });
                    }
                }, 1000);
            }
        } catch (error) {
            aiInput.value = 'ERROR: SYSTEM_DISCONNECT';
            addLog('Critical connection error.');
        }
    };

    const getHueShift = (color) => {
        const c = color.toLowerCase();
        if (c === '#ff4b2b') return 160;
        if (c === '#32cd32') return 100;
        if (c === '#9d50bb') return 290;
        return 0;
    };

    if (aiInput) {
        aiInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') processQuery(aiInput.value);
        });
    }

    addLog('Aetheris Core initialized.');
    addLog('All systems nominal.');
});
