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
        ease: 'power4.out'
    });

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

    const getHueShift = (color) => {
        if (color === '#ff4b2b') return 150; // Red
        if (color === '#32cd32') return 90;  // Green
        if (color === '#9d50bb') return 280; // Purple
        return 0;
    };

    const aiInput = document.querySelector('#aetheris-ai-input') || document.querySelector('.ai-command-bar input');
    const aiBar = document.querySelector('.ai-command-bar');
    
    if (aiInput && aiBar) {
        aiInput.addEventListener('keypress', async (e) => {
            if (e.key === 'Enter') {
                const query = aiInput.value;
                if (!query || query.includes('...')) return;

                const originalValue = query;
                aiInput.value = 'THINKING...';
                aiInput.style.opacity = 0.5;
                
                gsap.to(aiBar, { borderColor: '#9d50bb', boxShadow: '0 0 20px rgba(157, 80, 187, 0.4)', duration: 0.3 });

                try {
                    // Check if aetherisVars is defined (WP context)
                    if (typeof aetherisVars === 'undefined') {
                        console.error('WordPress variables (aetherisVars) missing.');
                        aiInput.value = 'WP_CONTEXT_ERROR';
                        return;
                    }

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

                    // Agentic Action
                    if (data.action === 'scroll_to') {
                        setTimeout(() => {
                            const target = document.querySelector(data.target);
                            if (target) {
                                // Use GSAP ScrollTo for best cross-browser compatibility
                                gsap.to(window, {
                                    duration: 1.5,
                                    scrollTo: { y: target, offsetY: 150 },
                                    ease: 'power2.inOut'
                                });
                                
                                gsap.fromTo(target, 
                                    { scale: 1 },
                                    { scale: 1.05, duration: 0.5, yoyo: true, repeat: 1, ease: 'power1.inOut' }
                                );
                            }
                        }, 500);
                    }
                } catch (error) {
                    aiInput.value = 'CONNECTION_ERROR: CORE_OFFLINE';
                    console.error('Fetch error:', error);
                }
            }
        });
    }
});
