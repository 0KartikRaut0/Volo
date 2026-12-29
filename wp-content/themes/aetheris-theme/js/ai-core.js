/**
 * Aetheris AI Core Interactions
 * Level 3: Refined UI, Fixed Fading, and Robust Hue Shifts
 */

document.addEventListener('DOMContentLoaded', () => {
    const nebula = document.querySelector('.aetheris-nebula');
    const aiInput = document.querySelector('#aetheris-ai-input');
    const aiBar = document.querySelector('.ai-command-bar');
    const thoughtLog = document.querySelector('#aetheris-thought-log');
    const micBtn = document.querySelector('#aetheris-mic-btn');
    const cards = document.querySelectorAll('.card');

    // 1. Initial Reveal Animations (Fix: Removed opacity:0 to prevent fading issues)
    gsap.from('.card', { 
        duration: 1.2, 
        y: 30, 
        stagger: 0.1, 
        ease: 'power3.out',
        clearProps: "all" // Clears GSAP styles after animation
    });

    if (nebula) {
        gsap.to(nebula, { 
            duration: 40, 
            scale: 1.2, 
            rotate: 10, 
            repeat: -1, 
            yoyo: true, 
            ease: 'sine.inOut' 
        });
    }

    // 2. Thought Log Logic
    const addLog = (message) => {
        if (!thoughtLog) return;
        const logItem = document.createElement('div');
        logItem.innerText = `> ${message.toUpperCase()}`;
        logItem.style.opacity = "0.7";
        thoughtLog.prepend(logItem);
        
        // Remove old logs
        if (thoughtLog.children.length > 12) {
            thoughtLog.removeChild(thoughtLog.lastChild);
        }
    };

    // 3. Voice Command Interface
    if ('webkitSpeechRecognition' in window && micBtn) {
        const recognition = new webkitSpeechRecognition();
        recognition.continuous = false;
        recognition.interimResults = false;

        micBtn.addEventListener('click', () => {
            recognition.start();
            micBtn.classList.add('active');
            addLog('Voice module activated. Listening...');
            gsap.to(aiBar, { scale: 1.01, duration: 0.3 });
        });

        recognition.onresult = (event) => {
            const transcript = event.results[0][0].transcript;
            if (aiInput) aiInput.value = transcript;
            micBtn.classList.remove('active');
            gsap.to(aiBar, { scale: 1, duration: 0.3 });
            processQuery(transcript);
        };

        recognition.onerror = () => {
            micBtn.classList.remove('active');
            gsap.to(aiBar, { scale: 1, duration: 0.3 });
            addLog('Voice module error.');
        };
    }

    const getHueShift = (color) => {
        const c = color.toLowerCase();
        if (c.includes('ff4b2b')) return 160; // Red
        if (c.includes('32cd32')) return 100; // Green
        if (c.includes('9d50bb')) return 280; // Purple
        return 0; // Default Cyan
    };

    // 4. Query Processing
    const processQuery = async (query) => {
        if (!query || query.includes('...')) return;

        if (aiInput) aiInput.value = 'THINKING...';
        addLog(`Analyzing intent: "${query}"`);
        
        gsap.to(aiBar, { borderColor: '#9d50bb', boxShadow: '0 0 60px rgba(157, 80, 187, 0.4)', duration: 0.4 });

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
                    setTimeout(() => addLog(reason), index * 300);
                });
            }

            // Typing effect for answer
            if (aiInput) {
                aiInput.value = '';
                let i = 0;
                const typeText = () => {
                    if (i < data.answer.length) {
                        aiInput.value += data.answer.charAt(i);
                        i++;
                        setTimeout(typeText, 15);
                    }
                };
                setTimeout(typeText, data.reasoning ? data.reasoning.length * 300 : 0);
            }

            // VIVID VISUAL FEEDBACK
            if (data.color) {
                const hue = getHueShift(data.color);
                gsap.to(aiBar, { 
                    borderColor: data.color, 
                    boxShadow: `0 0 60px ${data.color}aa`, 
                    duration: 0.8 
                });
                if (nebula) {
                    gsap.to(nebula, { 
                        filter: `blur(100px) hue-rotate(${hue}deg) saturate(2)`, 
                        opacity: 1,
                        duration: 2.5 
                    });
                }
            }

            // Navigation
            if (data.action === 'scroll_to') {
                setTimeout(() => {
                    const target = document.querySelector(data.target);
                    if (target) {
                        gsap.to(window, { duration: 1.5, scrollTo: { y: target, offsetY: 130 }, ease: 'power3.inOut' });
                        gsap.fromTo(target, { outline: `0px solid ${data.color}00` }, { outline: `4px solid ${data.color}ff`, scale: 1.02, duration: 0.5, yoyo: true, repeat: 1 });
                    }
                }, 1000);
            }
        } catch (error) {
            if (aiInput) aiInput.value = 'ERROR: SYSTEM_DISCONNECT';
            addLog('Critical connection error.');
        }
    };

    if (aiInput) {
        aiInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') processQuery(aiInput.value);
        });
    }

    addLog('Aetheris Core initialized.');
    addLog('All systems nominal.');
});
