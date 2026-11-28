{{-- El traductor de Google solo se descarga cuando la persona eligió inglés. --}}
<script>
function googleTranslateElementInit() {
	new google.translate.TranslateElement({
		pageLanguage: 'es',
		includedLanguages: 'en',
		autoDisplay: false
	}, 'google_translate_element_desktop');
}
if (/googtrans=\/es\/en/.test(document.cookie)) {
	document.addEventListener('DOMContentLoaded', function () {
		var script = document.createElement('script');
		script.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
		script.async = true;
		document.body.appendChild(script);
	});
}
</script>
