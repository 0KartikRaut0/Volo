(function () {
	'use strict';

	function init() {
		var cfg = window.aetherisChatbot || {};
		var root = document.getElementById('aetheris-chatbot');
		if (!root || !cfg.restUrl) {
			return;
		}

		var panel = document.getElementById('aetheris-chatbot-panel');
		var launcher = document.getElementById('aetheris-chatbot-launcher');
		var closeBtn = document.getElementById('aetheris-chatbot-close');
		var messages = document.getElementById('aetheris-chatbot-messages');
		var form = document.getElementById('aetheris-chatbot-form');
		var input = document.getElementById('aetheris-chatbot-input');
		var quick = document.getElementById('aetheris-chatbot-quick');
		var greeted = false;
		var busy = false;

		function appendMessage(text, role) {
			if (!messages) {
				return;
			}
			var div = document.createElement('div');
			div.className = 'aetheris-chatbot-msg aetheris-chatbot-msg--' + role;
			div.textContent = text;
			messages.appendChild(div);
			messages.scrollTop = messages.scrollHeight;
		}

		function setOpen(open) {
			if (!panel || !launcher) {
				return;
			}
			panel.hidden = !open;
			launcher.setAttribute('aria-expanded', open ? 'true' : 'false');
			root.classList.toggle('is-open', open);
			if (open && !greeted && cfg.greeting) {
				greeted = true;
				appendMessage(cfg.greeting, 'bot');
			}
			if (open && input) {
				window.setTimeout(function () {
					input.focus();
				}, 120);
			}
		}

		function handleResponse(data) {
			var text = data && data.answer ? String(data.answer) : '';
			if (!text && data && data.message) {
				text = String(data.message);
			}
			if (text) {
				appendMessage(text, 'bot');
			} else {
				appendMessage('No answer came back. Try “pricing”, “services”, or “contact”.', 'bot');
			}
			if (data.action === 'navigate' && data.url) {
				window.setTimeout(function () {
					window.location.href = data.url;
				}, 1800);
			}
			if (data.action === 'scroll_to' && data.target) {
				window.setTimeout(function () {
					var el = document.querySelector(data.target);
					if (el) {
						el.scrollIntoView({ behavior: 'smooth', block: 'center' });
					}
				}, 800);
			}
		}

		function removeThinking() {
			if (!messages) {
				return;
			}
			var thinking = messages.querySelector('.aetheris-chatbot-msg--thinking');
			if (thinking) {
				thinking.remove();
			}
		}

		async function sendQuery(query) {
			if (!query || busy) {
				return;
			}
			busy = true;
			appendMessage(query, 'user');
			if (input) {
				input.value = '';
				input.disabled = true;
			}
			appendMessage('…', 'thinking');

			try {
				var res = await fetch(cfg.restUrl + '/query', {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'X-WP-Nonce': cfg.nonce,
					},
					body: JSON.stringify({ query: query }),
				});
				var data = await res.json();
				removeThinking();
				if (!res.ok || data.code) {
					appendMessage('Sorry — something went wrong. Try again or visit Contact.', 'bot');
				} else {
					handleResponse(data);
				}
			} catch (e) {
				removeThinking();
				appendMessage('Connection issue. Please try again later.', 'bot');
			}
			busy = false;
			if (input) {
				input.disabled = false;
				input.focus();
			}
		}

		root.addEventListener('click', function (e) {
			e.stopPropagation();
		});

		if (launcher) {
			launcher.addEventListener('click', function (e) {
				e.preventDefault();
				e.stopPropagation();
				setOpen(panel.hidden);
			});
		}
		if (closeBtn) {
			closeBtn.addEventListener('click', function (e) {
				e.preventDefault();
				setOpen(false);
			});
		}
		if (form) {
			form.addEventListener('submit', function (e) {
				e.preventDefault();
				sendQuery(input ? input.value.trim() : '');
			});
		}
		if (quick) {
			quick.addEventListener('click', function (e) {
				var btn = e.target.closest('button[data-query]');
				if (!btn) {
					return;
				}
				e.preventDefault();
				sendQuery(btn.getAttribute('data-query'));
			});
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();