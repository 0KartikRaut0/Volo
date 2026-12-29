/**
 * Aetheris AI Core Interactions
 */

document.addEventListener('DOMContentLoaded', () => {
    // Initial Reveal Animations
    gsap.from('.wp-block-group', {
        duration: 1.2,
        y: 50,
        opacity: 0,
        stagger: 0.1,
        ease: 'power4.out',
        backdropFilter: 'blur(0px)'
    });

    // Nebula Drift Animation
    const nebula = document.querySelector('.aetheris-nebula');
    if (nebula) {
        gsap.to(nebula, {
            duration: 30,
            scale: 1.2,
            rotate: 10,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });
    }

    // Helper: Simple Hue Shift Approximation for Neon Colors
    const getHueShift = (color) => {
        if (color === '#ff4b2b') return 150; // Red shift
        if (color === '#32cd32') return 90;  // Green shift
        if (color === '#9d50bb') return 280; // Purple shift
        return 0; // Default Blue
    };

    // AI Command Bar Logic
    const aiInput = document.querySelector('.ai-command-bar input');
    const aiBar = document.querySelector('.ai-command-bar');
    
    if (aiInput) {
        aiInput.addEventListener('keypress', async (e) => {
            if (e.key === 'Enter') {
                const query = aiInput.value;
                if (!query || query.includes('...')) return;

                const originalValue = query;
                aiInput.value = 'THINKING...';
                aiInput.style.opacity = 0.5;
                
                // Visual Pulse
                gsap.to(aiBar, { borderColor: '#9d50bb', boxShadow: '0 0 20px rgba(157, 80, 187, 0.4)', duration: 0.3 });

                try {
                    const response = await fetch(aetherisVars.restUrl + '/query', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-WP-Nonce': aetherisVars.nonce
                        },
                        body: JSON.stringify({ query: originalValue })
                    });

                    const data = await response.json();
                    
                    // Typing Effect
                    aiInput.value = '';
                    aiInput.style.opacity = 1;
                    let i = 0;
                    const typeText = () => {
                        if (i < data.answer.length) {
                            aiInput.value += data.answer.charAt(i);
                            i++;
                            setTimeout(typeText, 20);
                        }
                    };
                    typeText();

                    // Visual Feedback
                    if (data.color) {
                        gsap.to(aiBar, { borderColor: data.color, boxShadow: `0 0 20px ${data.color}66`, duration: 0.5 });
                        if (nebula) {
                            gsap.to(nebula, { 
                                filter: `blur(100px) hue-rotate(${getHueShift(data.color)}deg)`, 
                                duration: 3 
                            });
                        }
                    }

                    // Agentic Action: Scroll & Highlight
                    if (data.action === 'scroll_to') {
                        setTimeout(() => {
                            const target = document.querySelector(data.target);
                            if (target) {
                                window.scrollTo({
                                    top: target.offsetTop - 100,
                                    behavior: 'smooth'
                                });
                                // Pop the target
                                gsap.fromTo(target, 
                                    { scale: 1, boxShadow: '0 0 0px transparent' },
                                    { scale: 1.02, boxShadow: `0 0 30px ${data.color || '#00d2ff'}33`, duration: 0.5, yoyo: true, repeat: 1 }
                                );
                            }
                        }, 500);
                    }
                } catch (error) {
                    aiInput.value = 'CONNECTION_ERROR: CORE_OFFLINE';
                    console.error(error);
                }
            }
        });
    }
});
