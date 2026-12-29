/**
 * Aetheris AI Core Interactions
 */

document.addEventListener('DOMContentLoaded', () => {
    // Initial Reveal Animations
    gsap.from('.wp-block-group', {
        duration: 1.2,
        y: 50,
        opacity: 0,
        stagger: 0.2,
        ease: 'power4.out',
        backdropFilter: 'blur(0px)'
    });

    // Mesh Gradient Pulse Animation (simulated via JS if CSS isn't enough)
    const nebula = document.querySelector('.aetheris-nebula');
    if (nebula) {
        gsap.to(nebula, {
            duration: 20,
            scale: 1.1,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });
    }

    // AI Command Bar Logic
    const aiInput = document.querySelector('.ai-command-bar input');
    const aiBar = document.querySelector('.ai-command-bar');
    
    if (aiInput) {
        aiInput.addEventListener('keypress', async (e) => {
            if (e.key === 'Enter') {
                const query = aiInput.value;
                if (!query) return;

                aiInput.value = 'THINKING...';
                aiBar.style.borderColor = '#9d50bb'; // Purple pulse while thinking

                try {
                    const response = await fetch(aetherisVars.restUrl + '/query', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-WP-Nonce': aetherisVars.nonce
                        },
                        body: JSON.stringify({ query })
                    });

                    const data = await response.json();
                    
                    aiInput.value = data.answer;
                    aiBar.style.borderColor = '#00d2ff'; // Back to blue

                    if (data.action === 'scroll_to') {
                        const target = document.querySelector(data.target);
                        if (target) {
                            gsap.to(window, {
                                duration: 1,
                                scrollTo: { y: target, offsetY: 100 },
                                ease: 'power2.inOut'
                            });
                            gsap.to(target, {
                                scale: 1.05,
                                duration: 0.3,
                                yoyo: true,
                                repeat: 1
                            });
                        }
                    }
                } catch (error) {
                    aiInput.value = 'ERROR CONNECTING TO CORE.';
                    console.error(error);
                }
            }
        });
    }
});
