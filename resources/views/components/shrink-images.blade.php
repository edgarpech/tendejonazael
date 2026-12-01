{{--
	Reduce las imágenes en el navegador antes de subirlas y las convierte a WebP.
	Se activa en los campos de archivo con data-max-side="píxeles".
	El servidor vuelve a ajustar el tamaño; esto evita subir fotos pesadas.
--}}
<script>
(function () {
	function toBlob(canvas, type) {
		return new Promise(function (resolve) { canvas.toBlob(resolve, type, 0.85); });
	}

	async function shrinkImage(file, maxSide) {
		// Los GIF se dejan igual para no perder la animación.
		if (!/^image\/(jpeg|png|webp|bmp)$/.test(file.type)) return file;

		var bitmap = await createImageBitmap(file, { imageOrientation: 'from-image' });
		var scale = Math.min(1, maxSide / Math.max(bitmap.width, bitmap.height));
		if (scale === 1 && file.size <= 1024 * 1024) {
			bitmap.close();
			return file;
		}

		var canvas = document.createElement('canvas');
		canvas.width = Math.round(bitmap.width * scale);
		canvas.height = Math.round(bitmap.height * scale);
		var context = canvas.getContext('2d');
		context.imageSmoothingQuality = 'high';
		context.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
		bitmap.close();

		var blob = await toBlob(canvas, 'image/webp');
		// Si el navegador no genera WebP, usa PNG (conserva transparencia) o JPG.
		if (!blob || blob.type !== 'image/webp') {
			blob = await toBlob(canvas, file.type === 'image/png' ? 'image/png' : 'image/jpeg');
		}
		if (!blob || blob.size >= file.size) return file;

		var extension = blob.type.split('/')[1].replace('jpeg', 'jpg');
		var name = file.name.replace(/\.[^.]+$/, '') + '.' + extension;
		return new File([blob], name, { type: blob.type });
	}

	window.shrinkImage = shrinkImage;

	document.addEventListener('change', async function (event) {
		var input = event.target;
		if (!input.matches || !input.matches('input[type="file"][data-max-side]')) return;
		var file = input.files && input.files[0];
		if (!file) return;

		// Mientras se procesa no se puede guardar.
		var buttons = document.querySelectorAll('.btn-save, button[type="submit"]');
		buttons.forEach(function (button) { button.disabled = true; });

		try {
			var result = await shrinkImage(file, Number(input.dataset.maxSide));
			// Solo se sustituye si la persona no eligió otro archivo mientras tanto.
			if (result !== file && input.files[0] === file) {
				var transfer = new DataTransfer();
				transfer.items.add(result);
				input.files = transfer.files;
				if (window.showToast) {
					showToast('Imagen optimizada: ' + Math.round(file.size / 1024) + ' KB → ' + Math.round(result.size / 1024) + ' KB', 'success');
				}
			}
		} catch (error) {
			// Si el navegador no puede leerla, se envía la original y valida el servidor.
			console.warn('No se pudo optimizar la imagen', error);
		} finally {
			buttons.forEach(function (button) { button.disabled = false; });
		}
	});
})();
</script>
