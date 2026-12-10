/**
 * Penalis Theme — Contact Form interactive handler (vanilla JS, zero jQuery).
 *
 * Manages multi-file attachment staging/removal, drag-and-drop, client-side
 * size/type validation, and async Fetch submission to `penalis_contact_submit`.
 */
(function () {
	'use strict';

	var form = document.getElementById('pn-contact-form');
	if (!form) {
		return;
	}

	var cfg = window.penalisContactConfig || {};
	var ajaxUrl = cfg.ajaxUrl || '/wp-admin/admin-ajax.php';
	var maxFiles = Number(cfg.maxFiles) || 3;
	var maxFileSize = Number(cfg.maxFileSize) || 5 * 1024 * 1024;
	var maxTotalSize = Number(cfg.maxTotalSize) || 10 * 1024 * 1024;
	var allowedExts = Array.isArray(cfg.allowedExts)
		? cfg.allowedExts
		: ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'webp', 'txt', 'zip'];

	var fileInput = document.getElementById('pn-contact-files');
	var dropzone = document.getElementById('pn-contact-dropzone');
	var fileListEl = document.getElementById('pn-contact-file-list');
	var statusEl = document.getElementById('pn-contact-status');
	var submitBtn = document.getElementById('pn-contact-submit');
	var submitLabel = submitBtn ? submitBtn.querySelector('.pn-contact-submit__label') : null;
	var defaultBtnText = submitLabel ? submitLabel.textContent : 'Kirim Email';

	var selectedFiles = [];
	var isSubmitting = false;

	function showStatus(type, message) {
		if (!statusEl) {
			return;
		}
		statusEl.hidden = false;
		statusEl.className = 'pn-contact-status ' + (type === 'success' ? 'is-success' : 'is-error');
		statusEl.textContent = message;
	}

	function clearStatus() {
		if (!statusEl) {
			return;
		}
		statusEl.hidden = true;
		statusEl.textContent = '';
		statusEl.className = 'pn-contact-status';
	}

	function formatSize(bytes) {
		if (bytes < 1024) {
			return bytes + ' B';
		}
		if (bytes < 1024 * 1024) {
			return (bytes / 1024).toFixed(1).replace(/\.0$/, '') + ' KB';
		}
		return (bytes / (1024 * 1024)).toFixed(2).replace(/\.?0+$/, '') + ' MB';
	}

	function fileExt(name) {
		var parts = String(name || '').toLowerCase().split('.');
		return parts.length > 1 ? parts.pop() : '';
	}

	function totalBytes(list) {
		var sum = 0;
		for (var i = 0; i < list.length; i++) {
			sum += list[i].size || 0;
		}
		return sum;
	}

	function renderFileList() {
		if (!fileListEl) {
			return;
		}
		fileListEl.innerHTML = '';
		if (!selectedFiles.length) {
			fileListEl.hidden = true;
			return;
		}

		fileListEl.hidden = false;
		selectedFiles.forEach(function (file, index) {
			var li = document.createElement('li');
			li.className = 'pn-file-item';

			var meta = document.createElement('span');
			meta.className = 'pn-file-item__meta';

			var nameEl = document.createElement('span');
			nameEl.className = 'pn-file-item__name';
			nameEl.textContent = file.name;

			var sizeEl = document.createElement('span');
			sizeEl.className = 'pn-file-item__size';
			sizeEl.textContent = formatSize(file.size);

			meta.appendChild(nameEl);
			meta.appendChild(sizeEl);

			var removeBtn = document.createElement('button');
			removeBtn.type = 'button';
			removeBtn.className = 'pn-file-item__remove';
			removeBtn.setAttribute('aria-label', 'Hapus ' + file.name);
			removeBtn.textContent = '×';
			removeBtn.addEventListener('click', function () {
				selectedFiles.splice(index, 1);
				renderFileList();
			});

			li.appendChild(meta);
			li.appendChild(removeBtn);
			fileListEl.appendChild(li);
		});
	}

	function addFiles(incoming) {
		if (!incoming || !incoming.length) {
			return;
		}

		var errorMsg = '';
		for (var i = 0; i < incoming.length; i++) {
			var f = incoming[i];

			if (selectedFiles.length >= maxFiles) {
				errorMsg = 'Maksimal ' + maxFiles + ' file lampiran dalam sekali kirim.';
				break;
			}

			var ext = fileExt(f.name);
			if (allowedExts.indexOf(ext) === -1) {
				errorMsg = 'Format file "' + f.name + '" tidak didukung. Gunakan PDF, DOC/DOCX, JPG, PNG, WEBP, TXT, atau ZIP.';
				continue;
			}

			if (f.size <= 0) {
				errorMsg = 'File "' + f.name + '" kosong dan tidak dapat dilampirkan.';
				continue;
			}

			if (f.size > maxFileSize) {
				errorMsg = 'Ukuran file "' + f.name + '" melebihi batas maksimal 5 MB per file.';
				continue;
			}

			if (totalBytes(selectedFiles) + f.size > maxTotalSize) {
				errorMsg = 'Total ukuran semua lampiran melebihi batas maksimal 10 MB.';
				break;
			}

			var duplicate = selectedFiles.some(function (existing) {
				return existing.name === f.name && existing.size === f.size;
			});
			if (!duplicate) {
				selectedFiles.push(f);
			}
		}

		if (fileInput) {
			fileInput.value = '';
		}
		renderFileList();

		if (errorMsg) {
			showStatus('error', errorMsg);
		} else {
			clearStatus();
		}
	}

	if (fileInput) {
		fileInput.addEventListener('change', function () {
			addFiles(fileInput.files);
		});
	}

	if (dropzone) {
		['dragenter', 'dragover'].forEach(function (evName) {
			dropzone.addEventListener(evName, function (e) {
				e.preventDefault();
				e.stopPropagation();
				dropzone.classList.add('is-dragover');
			});
		});

		['dragleave', 'drop'].forEach(function (evName) {
			dropzone.addEventListener(evName, function (e) {
				e.preventDefault();
				e.stopPropagation();
				dropzone.classList.remove('is-dragover');
			});
		});

		dropzone.addEventListener('drop', function (e) {
			if (e.dataTransfer && e.dataTransfer.files) {
				addFiles(e.dataTransfer.files);
			}
		});
	}

	form.addEventListener('submit', function (e) {
		e.preventDefault();
		if (isSubmitting) {
			return;
		}
		clearStatus();

		var nama = (form.elements.nama ? form.elements.nama.value : '').trim();
		var email = (form.elements.email ? form.elements.email.value : '').trim();
		var subject = (form.elements.subject ? form.elements.subject.value : '').trim();
		var pesan = (form.elements.pesan ? form.elements.pesan.value : '').trim();

		if (nama.length < 2) {
			showStatus('error', 'Mohon isi nama lengkap kamu terlebih dahulu.');
			if (form.elements.nama) form.elements.nama.focus();
			return;
		}
		if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
			showStatus('error', 'Mohon masukkan alamat email yang valid.');
			if (form.elements.email) form.elements.email.focus();
			return;
		}
		if (subject.length < 3) {
			showStatus('error', 'Mohon isi subject pesan (minimal 3 karakter).');
			if (form.elements.subject) form.elements.subject.focus();
			return;
		}
		if (pesan.length < 10) {
			showStatus('error', 'Mohon tulis pesan minimal 10 karakter.');
			if (form.elements.pesan) form.elements.pesan.focus();
			return;
		}

		var fd = new FormData();
		fd.append('action', 'penalis_contact_submit');
		fd.append('nonce', form.elements.nonce ? form.elements.nonce.value : '');
		fd.append('ts_token', form.elements.ts_token ? form.elements.ts_token.value : '');
		fd.append('website_url', form.elements.website_url ? form.elements.website_url.value : '');
		fd.append('nama', nama);
		fd.append('email', email);
		fd.append('subject', subject);
		fd.append('pesan', pesan);

		['cf-turnstile-response', 'cfturnstile_failsafe', 'g-recaptcha-response'].forEach(function (name) {
			var field = form.elements.namedItem(name);
			if (field) {
				fd.append(name, field.value);
			}
		});

		var turnstileWidget = form.querySelector('#cf-turnstile-penalis-contact');
		var recaptchaWidget = form.querySelector('.g-recaptcha');
		if ((turnstileWidget && !fd.get('cf-turnstile-response')) ||
			(recaptchaWidget && !fd.get('g-recaptcha-response'))) {
			showStatus('error', 'Selesaikan verifikasi keamanan sebelum mengirim email.');
			return;
		}

		selectedFiles.forEach(function (file) {
			fd.append('attachments[]', file, file.name);
		});

		isSubmitting = true;
		if (submitBtn) {
			submitBtn.disabled = true;
		}
		if (submitLabel) {
			submitLabel.textContent = 'Mengirim...';
		}

		fetch(ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: fd
		})
			.then(function (res) {
				return res.json().catch(function () {
					return { success: false, data: { message: 'Respons server tidak dapat dibaca. Coba lagi.' } };
				});
			})
			.then(function (payload) {
				var msg = payload && payload.data && payload.data.message
					? payload.data.message
					: (payload && payload.success
						? 'Pesan kamu berhasil dikirim.'
						: 'Gagal mengirim pesan. Silakan coba lagi.');

				if (payload && payload.success) {
					showStatus('success', msg);
					form.reset();
					selectedFiles = [];
					renderFileList();
					if (payload.data && payload.data.ts_token && form.elements.ts_token) {
						form.elements.ts_token.value = payload.data.ts_token;
					}
				} else {
					showStatus('error', msg);
				}
			})
			.catch(function () {
				showStatus('error', 'Gagal terhubung ke server. Periksa koneksi internet kamu lalu coba lagi.');
			})
			.finally(function () {
				isSubmitting = false;
				if (submitBtn) {
					submitBtn.disabled = false;
				}
				if (submitLabel) {
					submitLabel.textContent = defaultBtnText;
				}
				if (turnstileWidget && window.turnstile) {
					window.turnstile.reset(turnstileWidget);
				}
				if (recaptchaWidget && window.grecaptcha) {
					window.grecaptcha.reset();
				}
			});
	});
})();
