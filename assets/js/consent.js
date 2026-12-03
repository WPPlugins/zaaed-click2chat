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
			.then(function (response) {
				if (!response || !response.ok) {
					return null;
				}
				return response.json().catch(function () {
					return null;
				});
			})
			.then(function (result) {
				// Only hide the banner when WordPress confirms the choice was
				// stored. A failed/blocked request or an invalid nonce must
				// leave the banner visible so consent is not silently lost.
				if (result && result.success === true) {
					banner.style.display = 'none';
				}
			})
			.catch(function () {
				// Keep the banner visible on network errors; the visitor can
				// retry instead of believing consent was recorded.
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
