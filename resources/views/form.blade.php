@extends('layouts.admin')

@section('content')
	<div class="app-content">
		<div class="side-app">

			<div class="page-header" style="padding-top:40px;">
				<h4 class="page-title">Form Builder</h4>
			</div>

			<div class="card">
				<div class="card-body">

					<!-- Form Header -->
					<div class="row mb-4">
						<div class="col-md-8">
							<label><strong>Form Title</strong></label>
							<input type="text" id="formTitle" class="form-control" maxlength="200"
								placeholder="Enter Form Title">

							<small class="text-muted d-block mt-1">
								<span id="charCount">0</span> / 200 Characters
							</small>

							<small class="text-primary">
								Submission URL: {{ url('/') }}/submit-form
							</small>
						</div>
					</div>

					<!-- Main Tabs -->
					<ul class="nav nav-tabs mb-4">
						<li class="nav-item">
							<a href="javascript:void(0)" class="nav-link active" id="editorTab">
								Form Editor
							</a>
						</li>

						<li class="nav-item">
							<a href="javascript:void(0)" class="nav-link" id="settingsTab">
								Field Options
							</a>
						</li>
					</ul>

					<div class="row">

						<!-- Left Panel -->
						<div class="col-lg-8">

							<div class="card border">
								<div id="dropZone" class="card-body" style="min-height:400px; border:2px dashed #d6d6d6;">

									<div id="emptyState" class="text-center pt-5">
										<h5 class="text-muted">
											Drag elements from the right panel to build your form →
										</h5>

										<p class="mb-0 text-muted">
											No fields added yet
										</p>
									</div>

									<div id="canvasFields"></div>

								</div>
							</div>

						</div>

						<!-- Right Panel -->
						<!-- Right Panel -->
						<div class="col-lg-4">

							<div id="fieldOptionsPanel" style="display:none;">

								<div class="card mb-3">
									<div class="card-body">

										<h5 class="mb-3">Field Options</h5>

										<div class="mb-3">
											<label>Label</label>
											<input type="text" id="fieldLabelInput" class="form-control">
										</div>

										<div class="mb-3">
											<label>Required</label>

											<div class="form-check">
												<input class="form-check-input" type="checkbox" id="fieldRequired">

												<label class="form-check-label">
													Mark as required
												</label>
											</div>
										</div>
										<div class="mb-3" id="placeholderSection">
											<label>Placeholder</label>
											<input type="text" id="fieldPlaceholder" class="form-control">
										</div>

										<div class="mb-3" id="optionsSection">

											<label>Options (one per line)</label>

											<textarea id="fieldOptionsInput" class="form-control" rows="5"
												placeholder="India&#10;USA&#10;Canada"></textarea>

										</div>

										<button class="btn btn-primary btn-sm" id="saveFieldOptions">
											Save
										</button>

									</div>
								</div>

							</div>

							<div id="fieldPalette">

								<div class="row">

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true" data-type="text">
											Text Input
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true"
											data-type="textarea">
											Text Area
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true" data-type="number">
											Number Input
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true" data-type="email">
											Email Input
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true" data-type="phone">
											Phone Input
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true"
											data-type="dropdown">
											Dropdown
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true" data-type="radio">
											Radio Buttons
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true"
											data-type="checkbox">
											Checkboxes
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true" data-type="date">
											Date Picker
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true" data-type="file">
											File Upload
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true" data-type="title">
											Title
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true"
											data-type="description">
											Description
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true" data-type="newline">
											New Line
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true"
											data-type="pagebreak">
											Page Break
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true" data-type="hidden">
											Hidden Field
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true" data-type="state">
											State
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true" data-type="city">
											City
										</button>
									</div>

									<div class="col-6 mb-2">
										<button class="btn btn-light w-100 field-item" draggable="true"
											data-type="state_city">
											State & City
										</button>
									</div>

								</div>

							</div>

						</div>

						<!-- Footer Buttons -->
						<div class="d-flex justify-content-between mt-4">
							<button class="btn btn-outline-secondary">
								Cancel
							</button>

							<button class="btn btn-primary" id="nextBtn">
								Next
							</button>
						</div>

					</div>
				</div>

			</div>
		</div>

		<script>
			document.getElementById('formTitle').addEventListener('keyup', function () {
				document.getElementById('charCount').innerText = this.value.length;
			});
		</script>
		<script>
			let draggedField = null;
			let selectedField = null;

			document.querySelectorAll('.field-item').forEach(item => {

				item.addEventListener('dragstart', function () {
					draggedField = {
						type: this.dataset.type,
						label: this.innerText.trim()
					};
				});

			});

			const dropZone = document.getElementById('dropZone');

			dropZone.addEventListener('dragover', function (e) {
				e.preventDefault();
			});
			function getFieldPreview(type, label) {

				switch (type) {

					case 'textarea':
						return `<textarea class="form-control" rows="3" placeholder="${label}"></textarea>`;

					case 'number':
						return `<input type="number" class="form-control" placeholder="${label}">`;

					case 'email':
						return `<input type="email" class="form-control" placeholder="${label}">`;

					case 'phone':
						return `<input type="tel" class="form-control" placeholder="${label}">`;

					case 'date':
						return `<input type="date" class="form-control">`;

					case 'file':
						return `<input type="file" class="form-control">`;

					case 'radio':
						return `
																								<div class="radio-options">
																									<div class="form-check">
																										<input class="form-check-input" type="radio" name="preview_radio">
																										<label class="form-check-label">
																											Option 1
																										</label>
																									</div>
																								</div>
																							`;

					case 'checkbox':
						return `
																				<div class="checkbox-options">
																					<div class="form-check">
																						<input class="form-check-input" type="checkbox">
																						<label class="form-check-label">
																							Option 1
																						</label>
																					</div>
																				</div>
																			`;

					case 'dropdown':
						return `
																																			<select class="form-control">
																																				<option>Select Option</option>
																																			</select>
																																		`;

					default:
						return `<input type="text" class="form-control" placeholder="${label}">`;
				}

			}

			function attachEvents(field) {

				field.querySelector('.delete-field').addEventListener('click', function () {

					field.remove();

					if (document.getElementById('canvasFields').children.length === 0) {
						document.getElementById('emptyState').style.display = 'block';
					}

				});
				field.querySelector('.edit-field').addEventListener('click', function () {

					selectedField = field;

					document.getElementById('fieldPalette').style.display = 'none';
					document.getElementById('fieldOptionsPanel').style.display = 'block';

					document.getElementById('fieldLabelInput').value =
						field.querySelector('strong').innerText;
					document.getElementById('fieldRequired').checked =
						field.getAttribute('data-required') === 'true';
					document.getElementById('fieldPlaceholder').value =
						field.getAttribute('data-placeholder') || '';
					const select = field.querySelector('select');
					const radioOptions = field.querySelectorAll('.radio-options label');
					const checkboxOptions = field.querySelectorAll('.checkbox-options label');

					let optionsText = '';

					if (select) {

						optionsText = [...select.options]
							.map(option => option.text)
							.join('\n');

					}
					else if (radioOptions.length) {

						optionsText = [...radioOptions]
							.map(label => label.innerText.trim())
							.join('\n');

					}
					else if (checkboxOptions.length) {

						optionsText = [...checkboxOptions]
							.map(label => label.innerText.trim())
							.join('\n');

					}

					document.getElementById('fieldOptionsInput').value = optionsText;

					const hasDropdown = field.querySelector('select');
					const hasRadio = field.querySelector('.radio-options');
					const hasCheckbox = field.querySelector('.checkbox-options');

					if (hasDropdown || hasRadio || hasCheckbox) {
						document.getElementById('optionsSection').style.display = 'block';
					} else {
						document.getElementById('optionsSection').style.display = 'none';
					}

				});
				field.querySelector('.duplicate-field').addEventListener('click', function () {

					const clone = field.cloneNode(true);

					document.getElementById('canvasFields')
						.insertBefore(clone, field.nextSibling);

					attachEvents(clone);

				});
				field.addEventListener('dragstart', function (e) {
					draggedCard = field;
					e.stopPropagation();
				});

			}
			let draggedCard = null;
			dropZone.addEventListener('drop', function (e) {
				e.preventDefault();

				if (draggedCard) {

					const canvas = document.getElementById('canvasFields');

					const cards = [...canvas.querySelectorAll('.card.border-primary')];

					const afterElement = cards.find(card => {
						const rect = card.getBoundingClientRect();
						return e.clientY < rect.top + rect.height / 2;
					});

					if (afterElement) {
						canvas.insertBefore(draggedCard, afterElement);
					} else {
						canvas.appendChild(draggedCard);
					}

					draggedCard = null;
					return;
				}

				document.getElementById('emptyState').style.display = 'none';

				const field = document.createElement('div');

				field.className = 'card mb-2 border-primary';

				field.innerHTML = `
																																								<div class="card-body">

																																									<div class="d-flex justify-content-between align-items-center mb-3">

																																										<strong>${draggedField.label}</strong>

																																										<div>

																																											<button class="btn btn-sm btn-outline-primary edit-field">
																																												Edit
																																											</button>

																																											<button class="btn btn-sm btn-outline-secondary duplicate-field">
																																												Copy
																																											</button>

																																											<button class="btn btn-sm btn-outline-danger delete-field">
																																												Delete
																																											</button>

																																										</div>

																																									</div>

																																									<div class="field-preview">
																																							${getFieldPreview(draggedField.type, draggedField.label)}
																																						</div>

																																								</div>
																																		`;

				document.getElementById('canvasFields').appendChild(field);
				attachEvents(field);
				field.setAttribute('draggable', true);


			});
			document.getElementById('saveFieldOptions').addEventListener('click', function () {

				if (!selectedField) {
					return;
				}

				const newLabel = document.getElementById('fieldLabelInput').value;
				const options = document.getElementById('fieldOptionsInput').value;
				const isRequired = document.getElementById('fieldRequired').checked;
				const placeholder =
					document.getElementById('fieldPlaceholder').value;

				selectedField.querySelector('strong').innerText = newLabel;
				const previewInput = selectedField.querySelector(
					'input[type="text"], input[type="email"], input[type="number"], input[type="tel"], textarea'
				);

				if (previewInput) {
					previewInput.placeholder = placeholder;
				}
				if (isRequired) {
					selectedField.setAttribute('data-required', 'true');
				} else {
					selectedField.setAttribute('data-required', 'false');
				}
				selectedField.setAttribute(
					'data-placeholder',
					placeholder
				);

				const select = selectedField.querySelector('select');

				if (select && options.trim() !== '') {

					select.innerHTML = '';

					options.split('\n').forEach(option => {

						select.innerHTML += `
																																		<option>${option.trim()}</option>
																																	`;

					});

				}

				const radioContainer = selectedField.querySelector('.radio-options');

				if (radioContainer && options.trim() !== '') {

					radioContainer.innerHTML = '';

					options.split('\n').forEach(option => {

						radioContainer.innerHTML = '';

						options.split('\n').forEach(option => {

							radioContainer.innerHTML += `
																							<div class="form-check">
																								<input class="form-check-input" type="radio" name="preview_radio">
																								<label class="form-check-label">
																									${option.trim()}
																								</label>
																							</div>
																						`;

						});

					});

				}

				const checkboxContainer = selectedField.querySelector('.checkbox-options');

				if (checkboxContainer && options.trim() !== '') {

					checkboxContainer.innerHTML = '';

					options.split('\n').forEach(option => {

						checkboxContainer.innerHTML += `
																						<div class="form-check">
																							<input class="form-check-input" type="checkbox">
																							<label class="form-check-label">
																								${option.trim()}
																							</label>
																						</div>
																					`;

					});

				}

				document.getElementById('fieldPalette').style.display = 'block';
				document.getElementById('fieldOptionsPanel').style.display = 'none';

			});
			function generateFormJson() {

				const fields = [];

				document.querySelectorAll('#canvasFields .card.border-primary').forEach(field => {

					let type = 'text';

					if (field.querySelector('select')) {
						type = 'dropdown';
					}
					else if (field.querySelector('.radio-options')) {
						type = 'radio';
					}
					else if (field.querySelector('.checkbox-options')) {
						type = 'checkbox';
					}
					else if (field.querySelector('input[type="email"]')) {
						type = 'email';
					}
					else if (field.querySelector('input[type="number"]')) {
						type = 'number';
					}

					let fieldData = {
						type: type,
						label: field.querySelector('strong').innerText,
						required: field.getAttribute('data-required') === 'true',
						placeholder: field.getAttribute('data-placeholder') || ''
					};

					if (type === 'dropdown') {

						fieldData.options = [...field.querySelectorAll('select option')]
							.map(option => option.text);

					}

					if (type === 'radio') {

						fieldData.options = [...field.querySelectorAll('.radio-options label')]
							.map(label => label.innerText.trim());

					}

					if (type === 'checkbox') {

						fieldData.options = [...field.querySelectorAll('.checkbox-options label')]
							.map(label => label.innerText.trim());

					}

					fields.push(fieldData);

				});

				return fields;
			}

			document.getElementById('nextBtn').addEventListener('click', function () {

				alert(JSON.stringify(generateFormJson(), null, 2));

			});
		</script>
@endsection