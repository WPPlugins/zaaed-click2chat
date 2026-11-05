(function () {
	'use strict';

	var config = window.zaaeclConsent;
	if (!config) {
		return;
	}

	var banner = document.getElementById('zaaecl-consent-banner');
	if (!banner) {
		return;
	}

	function setConsent(value) {
		var body = new FormData();
		body.append('action', 'rt_wa_consent');
		body.append('nonce', config.nonce);
		body.append('consent', value);

		fetch(config.ajaxUrl, {
			method: 'POST',
			body: body,
			credentials: 'same-origin'
		})
			.catch(function () {})
			.then(function () {
				banner.style.display = 'none';
			});
	}

	var accept = document.getElementById('zaaecl-consent-accept');
	var decline = document.getElementById('zaaecl-consent-decline');

	if (accept) {
		accept.addEventListener('click', function () {
			setConsent('accepted');
		});
	}

	if (decline) {
		decline.addEventListener('click', function () {
			setConsent('declined');
		});
	}
})();
