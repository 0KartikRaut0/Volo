/**
 * Aetheris AI Core Interactions
 */

document.addEventListener('DOMContentLoaded', () => {
    // Initial Reveal Animations
    gsap.from('.wp-block-group, .card', {
        duration: 1.2,
        y: 40,
        opacity: 0,
        stagger: 0.1,
        ease: 'power3.out'
    });

    const nebula = document.querySelector('.aetheris-nebula');
    if (nebula) {
        gsap.to(nebula, {
            duration: 40,
            scale: 1.3,
            rotate: 15,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });
    }

    const getHueShift = (color) => {
        const c = color.toLowerCase();
        if (c === '#ff4b2b') return 160; // Higher rotation for red
        if (c === '#32cd32') return 100; // Shift to green
        if (c === '#9d50bb') return 290; // Shift to purple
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
                
                // Intense thinking pulse
                gsap.to(aiBar, { 
                    borderColor: '#9d50bb', 
                    boxShadow: '0 0 40px rgba(157, 80, 187, 0.8)', 
                    duration: 0.4 
                });

                try {
                    if (typeof aetherisVars === 'undefined') {
                        throw new Error('WP API data missing');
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
                    
                    // Typing effect
                    aiInput.value = '';
                    aiInput.style.opacity = 1;
                    let i = 0;
                    const typeText = () => {
                        if (i < data.answer.length) {
                            aiInput.value += data.answer.charAt(i);
                            i++;
                            setTimeout(typeText, 15);
                        }
                    };
                    typeText();

                    // VIVID VISUAL FEEDBACK
                    if (data.color) {
                        const hue = getHueShift(data.color);
                        
                        // Change Bar Color & Glow
                        gsap.to(aiBar, { 
                            borderColor: data.color, 
                            boxShadow: `0 0 50px ${data.color}aa`, 
                            duration: 0.8 
                        });

                        // Change Background Nebula Color (Stronger Effect)
                        if (nebula) {
                            gsap.to(nebula, { 
                                filter: `blur(80px) hue-rotate(${hue}deg) saturate(2)`, 
                                opacity: 1,
                                duration: 2.5,
                                ease: 'power2.out'
                            });
                        }
                    }

                    // Agentic Action
                    if (data.action === 'scroll_to') {
                        setTimeout(() => {
                            const target = document.querySelector(data.target);
                            if (target) {
                                gsap.to(window, {
                                    duration: 1.5,
                                    scrollTo: { y: target, offsetY: 130 },
                                    ease: 'power3.inOut'
                                });
                                
                                // Flash/Pop the target
                                gsap.fromTo(target, 
                                    { outline: `0px solid ${data.color}00` },
                                    { outline: `4px solid ${data.color}ff`, scale: 1.04, duration: 0.5, yoyo: true, repeat: 1 }
                                );
                            }
                        }, 700);
                    }
                } catch (error) {
                    aiInput.value = 'ERROR: RELOAD PAGE';
                    console.error('Fetch error:', error);
                    gsap.to(aiBar, { borderColor: '#ff0000', duration: 0.5 });
                }
            }
        });
    }
});
