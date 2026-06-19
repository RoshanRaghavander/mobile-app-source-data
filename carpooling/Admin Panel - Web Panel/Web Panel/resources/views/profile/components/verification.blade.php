<div class="profile-tab-content" id="verificationContent">
  <h2 class="section-title">{{ __('lang.identity_verification') }}</h2>

  <!-- Verification Status Section -->
  <div class="verification-status">
    <!-- Status will be populated dynamically -->
  </div>

  <div class="section-divider"></div>

  <!-- Document Upload Section -->
  <h2 class="section-title" id="documentUploadTitle">{{ __('lang.document_upload') }}</h2>
  <div class="document-upload">
    <form id="documentForm" class="profile-form">
      <div id="documentUploadSections">
        <!-- Document upload sections will be populated dynamically -->
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary" id="submitVerificationBtn">
          <span class="btn-text">{{ __('lang.submit_for_verification') }}</span>
          <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
        </button>
      </div>
    </form>
  </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
  // Document Verification Section
  const userVerificationCollection = firebase.firestore().collection('user_verification');
  const usersCollection = firebase.firestore().collection('users');
  const documentsCollection = firebase.firestore().collection('documents');
  
  // Initialize the verification section
  function initVerificationSection() {
    loadVerificationStatus();
    loadRequiredDocuments();
  }
  
  // Load the user's verification status
  function loadVerificationStatus() {
    userVerificationCollection.doc(firebaseUid).get()
      .then((doc) => {
        const $statusContainer = $('.verification-status');
        $statusContainer.empty();
        
        if (!doc.exists) {
          $statusContainer.append(`
            <div class="alert alert-info">
              <i class="fas fa-info-circle"></i> {{trans('lang.no_verification_documents_submitted_yet')}}
            </div>
          `);
          return;
        }
        
        const verificationData = doc.data();
        const documents = verificationData.documents || [];
        
        if (documents.length === 0) {
          $statusContainer.append(`
            <div class="alert alert-info">
              <i class="fas fa-info-circle"></i> {{trans('lang.no_verification_documents_submitted_yet')}}
            </div>
          `);
          return;
        }
        
        // Group documents by status
        const verifiedDocs = [];
        const pendingDocs = [];
        const rejectedDocs = [];
        
        documents.forEach((document) => {
          if (document.status === 'approved' && document.verified) {
            verifiedDocs.push(document);
          } else if (document.status === 'rejected') {
            rejectedDocs.push(document);
          } else {
            pendingDocs.push(document);
          }
        });
        
        // Show verified documents first
        if (verifiedDocs.length > 0) {
          $statusContainer.append('<h3 class="status-heading verified"><i class="fas fa-check-circle"></i> {{trans("lang.verified_document")}}</h3>');
          verifiedDocs.forEach(doc => {
            $statusContainer.append(createStatusCard(doc, 'verified'));
          });
        }
        
        // Show pending documents
        if (pendingDocs.length > 0) {
          $statusContainer.append('<h3 class="status-heading pending"><i class="fas fa-clock"></i> {{trans("lang.pending_verification")}}</h3>');
          pendingDocs.forEach(doc => {
            $statusContainer.append(createStatusCard(doc, 'pending'));
          });
        }
        
        // Show rejected documents
        if (rejectedDocs.length > 0) {
          $statusContainer.append('<h3 class="status-heading rejected"><i class="fas fa-exclamation-circle"></i> {{trans("lang.rejected_documents")}}</h3>');
          rejectedDocs.forEach(doc => {
            $statusContainer.append(createStatusCard(doc, 'rejected'));
          });
        }
      })
      .catch((error) => {
        console.error('Error loading verification status:', error);
        $('.verification-status').html(`  
          <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i> {{trans("lang.error_loading_verification_status_please_try_again")}}
          </div>
        `);
      });
  }
  
  // Create a status card for a document
  function createStatusCard(doc, status) {
    const statusConfig = {
      verified: {
        icon: 'fa-check-circle',
        text: '{{trans("lang.verified")}}',
        color: 'success'
      },
      pending: {
        icon: 'fa-clock',
        text: '{{trans("lang.pending_verification")}}',
        color: 'warning'
      },
      rejected: {
        icon: 'fa-exclamation-circle',
        text: '{{trans("lang.rejected")}}' + (doc.rejectionReason ? ` (${doc.rejectionReason})` : ''),
        color: 'danger'
      }
    };
    
    const config = statusConfig[status] || statusConfig.pending;
    const docTitle = doc.documentType || 'Document';
    
    return `
      <div class="status-card status-${status}" data-document-id="${doc.documentId}">
        <div class="status-icon bg-${config.color}">
          <i class="fas ${config.icon}"></i>
        </div>
        <div class="status-details">
          <div class="status-header">
            <h3 class="status-title">${docTitle}</h3>
            <div class="status-actions">
              <button class="btn btn-outline-primary btn-sm edit-btn">
                <i class="fas fa-edit"></i> {{trans('lang.edit')}}
              </button>
            </div>
          </div>
          <p class="status-description text-${config.color}">
            <strong>${config.text}</strong>
          </p>
          <div class="document-actions">
            ${doc.frontImage ? `<a href="${doc.frontImage}" target="_blank" class="btn btn-outline-secondary btn-sm"><i class="fas fa-eye"></i> {{trans('lang.view_front')}}</a>` : ''}
            ${doc.backImage ? `<a href="${doc.backImage}" target="_blank" class="btn btn-outline-secondary btn-sm"><i class="fas fa-eye"></i> {{trans('lang.view_back')}}</a>` : ''}
          </div>
        </div>
      </div>
    `;
  }
  
  
 // Load required documents that need to be uploaded
  function loadRequiredDocuments() {
    Promise.all([
      documentsCollection.where('enable', '==', true).get(),
      userVerificationCollection.doc(firebaseUid).get()
    ])
      .then(([documentsSnapshot, verificationDoc]) => {
        const $uploadContainer = $('#documentUploadSections');
        $uploadContainer.empty();
        
        if (documentsSnapshot.empty) {
          $uploadContainer.append(`
            <div class="alert alert-info">
              <i class="fas fa-info-circle"></i> {{trans('lang.no_documents_required_at_this_time')}}
            </div>
          `);
          return;
        }
        
        $uploadContainer.append(`
          <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> {{trans('lang.please_upload_clear_high_quality_images')}}
          </div>
        `);
        
        // Get existing documents if any
        const existingDocuments = verificationDoc.exists ? 
          (verificationDoc.data().documents || []) : [];
        
        documentsSnapshot.forEach((doc) => {
          const documentType = doc.data();
          documentType.id = doc.id;
          
          // Find existing document data for this document type
          const existingDoc = existingDocuments.find(d => d.documentId === documentType.id);
          
          $uploadContainer.append(createDocumentUploadSection(documentType, existingDoc));
        });
        
        // Initialize file upload handlers
        setupFileUploads();
      })
      .catch((error) => {
        console.error('Error loading required documents:', error);
        $('#documentUploadSections').html(`
          <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i> {{trans('lang.error_loading_required_documents_please_try_again')}}
          </div>
        `);
      });
  }
  
  // Create a document upload section
  function createDocumentUploadSection(documentType, existingDoc = null) {
    const requiresFront = documentType.frontSide !== false;
    const requiresBack = documentType.backSide !== false;
    
    // Get existing data if available
    const existingNumber = existingDoc ? existingDoc.documentNumber : '';
    const existingFrontImage = existingDoc ? existingDoc.frontImage : null;
    const existingBackImage = existingDoc ? existingDoc.backImage : null;
    
    let frontPreviewHTML = '';
    let backPreviewHTML = '';
    
    if (existingFrontImage) {
      frontPreviewHTML = `
        <div class="preview-item">
          <div class="preview-content">
            ${existingFrontImage.includes('.pdf') ? 
              `<div class="file-icon">
                <i class="fas fa-file-pdf"></i>
                <span>Existing File</span>
              </div>` : 
              `<img src="${existingFrontImage}" alt="Preview">`
            }
          </div>
          <button type="button" class="btn btn-icon remove-file">
            <i class="fas fa-times"></i>
          </button>
        </div>
      `;
    }
    
    if (existingBackImage) {
      backPreviewHTML = `
        <div class="preview-item">
          <div class="preview-content">
            ${existingBackImage.includes('.pdf') ? 
              `<div class="file-icon">
                <i class="fas fa-file-pdf"></i>
                <span>Existing File</span>
              </div>` : 
              `<img src="${existingBackImage}" alt="Preview">`
            }
          </div>
          <button type="button" class="btn btn-icon remove-file">
            <i class="fas fa-times"></i>
          </button>
        </div>
      `;
    }
    
    return `
      <div class="document-upload-section" data-document-id="${documentType.id}" data-existing-doc-id="${existingDoc ? existingDoc.documentId : ''}">
        <h3 class="document-title">
          <i class="fas fa-file-upload"></i> ${documentType.title || 'Document'}
          ${documentType.description ? `<small class="text-muted">${documentType.description}</small>` : ''}
         
        </h3>

         <div class="form-row">
          <div class="form-group full-width">
            <label for="documentNumber-${documentType.id}">${documentType.title || 'Document'} {{trans("lang.number")}} <span class="text-danger">*</span></label>
            <input type="text" id="documentNumber-${documentType.id}" 
                  class="form-control document-number" 
                  placeholder="{{trans('lang.enter_document_number')}}" 
                  value="${existingNumber || ''}"
                  required>
            <div class="invalid-feedback">{{trans('lang.please_enter_the_document_number')}}</div>
          </div>
        </div>
        
        ${requiresFront ? `
        <div class="form-row">
          <div class="form-group full-width">
            <label>{{trans('lang.front_side')}} <span class="text-danger">*</span></label>
            <div class="file-upload">
              <input type="file" class="file-input document-front" accept="image/*,.pdf" 
                    data-existing-url="${existingFrontImage || ''}"
                    ${existingFrontImage ? '' : 'required'}>
              <div class="upload-placeholder">
                <i class="fas fa-cloud-upload-alt"></i>
                <span>{{trans('lang.click_or_drag')}}</span>
                <span class="file-hint">{{trans('lang.image_hint')}}</span>
              </div>
            </div>
            <div class="invalid-feedback">{{trans('lang.please_upload_the_front_side_of_this_document')}}</div>
            <div class="file-preview front-preview">
              ${frontPreviewHTML}
            </div>
          </div>
        </div>
        ` : ''}
        
        ${requiresBack ? `
        <div class="form-row">
          <div class="form-group full-width">
            <label>{{trans('lang.back_side')}} ${documentType.backSide === 'optional' ? '' : '<span class="text-danger">*</span>'}</label>
            <div class="file-upload">
              <input type="file" class="file-input document-back" accept="image/*,.pdf" 
                    data-existing-url="${existingBackImage || ''}"
                    ${documentType.backSide === 'optional' || existingBackImage ? '' : 'required'}>
              <div class="upload-placeholder">
                <i class="fas fa-cloud-upload-alt"></i>
                <span>{{trans('lang.click_or_drag')}}</span>
                <span class="file-hint">{{trans('lang.image_hint')}}</span>
              </div>
            </div>
            ${documentType.backSide === 'optional' ? '' : '<div class="invalid-feedback">{{trans("lang.please_upload_the_back_side_of_this_document")}}</div>'}
            <div class="file-preview back-preview">
              ${backPreviewHTML}
            </div>
          </div>
        </div>
        ` : ''}
        
        
        <div class="section-divider-light"></div>
      </div>
    `;
  }
  
  // Setup file upload previews
  function setupFileUploads() {
    // Handle click on upload placeholder
    $('.upload-placeholder').on('click', function(e) {
      e.preventDefault();
      $(this).closest('.file-upload').find('.file-input').click();
    });

    // Handle file selection
    $('.document-front, .document-back').on('change', function() {
      const file = this.files[0];
      const $input = $(this);
      const $formGroup = $input.closest('.form-group');
      const $preview = $formGroup.find('.file-preview');
      const $feedback = $formGroup.find('.invalid-feedback');
      
      // Reset validation
      $input.removeClass('is-invalid');
      // $feedback.hide();
      $feedback.css('display', 'none');
      
      if (file) {
        // Validate file size (5MB max)
        if (file.size > 5 * 1024 * 1024) {
          $input.val('');
          $input.addClass('is-invalid');
          $feedback.text('{{trans("lang.file_size_exceeds_5MB_limit")}}').show();
          return;
        }
        
        // Validate file type
        const validTypes = ['image/jpeg', 'image/png', 'application/pdf'];
        if (!validTypes.includes(file.type)) {
          $input.val('');
          $input.addClass('is-invalid');
          $feedback.text('{{trans("lang.invalid_file_type_please_upload_valid_image")}}').show();
          return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
          $preview.empty().append(`
            <div class="preview-item">
              <div class="preview-content">
                ${file.type.includes('image') ? 
                  `<img src="${e.target.result}" alt="Preview">` : 
                  `<div class="file-icon">
                    <i class="fas fa-file-pdf"></i>
                    <span>${file.name}</span>
                  </div>`
                }
              </div>
              <button type="button" class="btn btn-icon remove-file">
                <i class="fas fa-times"></i>
              </button>
            </div>
          `);
          $input.removeClass('is-invalid');
          $formGroup.removeClass('is-invalid'); 
          $input.siblings('.invalid-feedback').css('display', 'none');
        };
        reader.readAsDataURL(file);        
      }
    });
    
    // Remove file preview    
    $('#documentUploadSections').on('click', '.remove-file', function() {
      const $formGroup = $(this).closest('.form-group');
      const $fileInput = $formGroup.find('.file-input');
      const $preview = $formGroup.find('.file-preview');
      
      $fileInput.val('');
      $fileInput.removeData('existing-url'); // Remove the existing URL data
      $fileInput.attr('data-existing-url', ''); // Clear the attribute
      
      // If the field was required, add it back
      if ($preview.hasClass('front-preview')) {
        $fileInput.attr('required', 'required');
      } else if ($preview.hasClass('back-preview') && !$fileInput.attr('data-optional')) {
        $fileInput.attr('required', 'required');
      }
      
      $(this).closest('.preview-item').remove();     
      $input.removeClass('is-invalid');
      $formGroup.removeClass('is-invalid');
      $input.siblings('.invalid-feedback').css('display', 'none');
    });
    
    // Handle drag and drop
    $('.file-upload').on('dragover', function(e) {
      e.preventDefault();
      $(this).addClass('dragover');
    }).on('dragleave', function(e) {
      e.preventDefault();
      $(this).removeClass('dragover');
    }).on('drop', function(e) {
      e.preventDefault();
      $(this).removeClass('dragover');
      const files = e.originalEvent.dataTransfer.files;
      if (files.length > 0) {
        $(this).find('.file-input')[0].files = files;
        $(this).find('.file-input').trigger('change');
      }
    });
  }
  
  
  function validateForm() {
    let isValid = true;
    let firstInvalidField = null;

    $('.document-upload-section').each(function () {
      const $section = $(this);

      // ── Document number ───────────────────────────────────────
      const $docNumber = $section.find('.document-number');
      if ($docNumber.length) {
        const val = $docNumber.val().trim();
        const $feedback = $docNumber.next('.invalid-feedback');
        
        if (!$docNumber.prop('required') || val) {
          $docNumber.removeClass('is-invalid');
          $docNumber.closest('.form-group').removeClass('is-invalid');
          $feedback.css('display', 'none');
        } else {
          $docNumber.addClass('is-invalid');
          $docNumber.closest('.form-group').addClass('is-invalid');
          $feedback.css('display', 'block');
          isValid = false;
          if (!firstInvalidField) firstInvalidField = $docNumber;
        }
      }

      // ── Front side ────────────────────────────────────────────
      const $frontInput = $section.find('.document-front');
      if ($frontInput.length) {
        const hasNew = $frontInput[0].files?.length > 0;
        const hasExisting = !!$frontInput.data('existing-url');
        const isRequired = $frontInput.prop('required') || $frontInput.attr('required') !== undefined;        
        
        const $feedback = $frontInput.siblings('.invalid-feedback');
        const $formGroup = $frontInput.closest('.form-group');

        if (isRequired && !hasNew && !hasExisting) {
          $formGroup.addClass('is-invalid');
          $frontInput.addClass('is-invalid');
          $feedback.css('display', 'block');
          isValid = false;
          if (!firstInvalidField) firstInvalidField = $frontInput;
        } else {
          $formGroup.removeClass('is-invalid');
          $frontInput.removeClass('is-invalid');
          $feedback.css('display', 'none');
        }
      }

      // ── Back side ─────────────────────────────────────────────
      const $backInput = $section.find('.document-back');
      if ($backInput.length) {
        const hasNew = $backInput[0].files?.length > 0;
        const hasExisting = !!$backInput.data('existing-url');
        const isRequired = $backInput.prop('required') || $backInput.attr('required') !== undefined;
        
        
        const $feedback = $backInput.siblings('.invalid-feedback');
        const $formGroup = $backInput.closest('.form-group');

        if (isRequired && !hasNew && !hasExisting) {
          $formGroup.addClass('is-invalid');
          $backInput.addClass('is-invalid');
          $feedback.css('display', 'block');
          isValid = false;
          if (!firstInvalidField) firstInvalidField = $backInput;
        } else {
          $formGroup.removeClass('is-invalid');
          $backInput.removeClass('is-invalid');
          $feedback.css('display', 'none');
        }
      }
    });

    if (!isValid && firstInvalidField) {
      $('html, body').animate({
        scrollTop: firstInvalidField.offset().top - 120
      }, 400);
    }

    return isValid;
  }
  
  // Upload file to Firebase Storage
  function uploadFile(file, path) {
    return new Promise((resolve, reject) => {
      const storageRef = firebase.storage().ref();
      const fileRef = storageRef.child(path);
      const uploadTask = fileRef.put(file);
      
      uploadTask.on('state_changed',
        (snapshot) => {
          // You could add progress tracking here if needed
        },
        (error) => reject(error),
        () => uploadTask.snapshot.ref.getDownloadURL().then(resolve)
      );
    });
  }
  
  // Form submission handler
  $('#submitVerificationBtn').on('click', async function(e) {
   
    e.preventDefault();    
   
    const isValid = validateForm();
    
    if (!isValid) {
      $('html, body').animate({
        scrollTop: $('.is-invalid').first().offset().top - 100
      }, 500);
      return;
    }   
        
   
    try {
      const $submitBtn = $('#submitVerificationBtn');
      $submitBtn.prop('disabled', true);
      $submitBtn.find('.btn-text').text('{{trans('lang.submitting')}}');
      $submitBtn.find('.spinner-border').removeClass('d-none');
      
      const uploadPromises = [];
      const documentsToSubmit = [];
      
      // Process each document section
      $('.document-upload-section').each(function() {
        const $section = $(this);
        const documentId = $section.data('document-id');
        const documentTitle = $section.find('.document-title').text().replace(/^.*?\s/, ''); // Remove icon text
        const documentNumber = $section.find('.document-number').val();
        
        const frontFile = $section.find('.document-front')[0]?.files[0];
        const backFile = $section.find('.document-back')[0]?.files[0];
        
        // Create document data for this document      
        const docData = {
          documentId: documentId,
          documentType: documentTitle,
          documentNumber: documentNumber || null,
          status: 'uploaded',
          verified: false,
          frontImage: $section.find('.document-front').data('existing-url') || '', // Keep existing if no new upload
          backImage: $section.find('.document-back').data('existing-url') || '' // Keep existing if no new upload
        };
        
        // Upload front image if exists
        if (frontFile) {
          const frontPath = `verification/${firebaseUid}/${documentId}/front_${Date.now()}_${frontFile.name}`;
          uploadPromises.push(
            uploadFile(frontFile, frontPath)
              .then(url => { docData.frontImage = url; })
              .catch(error => {
                console.error('Error uploading front image:', error);
                throw new Error(`Failed to upload front image for ${documentTitle}`);
              })
          );
        }
        
        // Upload back image if exists
        if (backFile) {
          const backPath = `verification/${firebaseUid}/${documentId}/back_${Date.now()}_${backFile.name}`;
          uploadPromises.push(
            uploadFile(backFile, backPath)
              .then(url => { docData.backImage = url; })
              .catch(error => {
                console.error('Error uploading back image:', error);
                throw new Error(`Failed to upload back image for ${documentTitle}`);
              })
          );
        }
        
        documentsToSubmit.push(docData);
      });
      
      // Wait for all uploads to complete
      await Promise.all(uploadPromises);
      
      // Get existing verification data or create new
      const userVerificationRef = userVerificationCollection.doc(firebaseUid);
      const verificationDoc = await userVerificationRef.get();
      
      if (verificationDoc.exists) {
        // Update existing verification with new documents
        const existingData = verificationDoc.data();
        const existingDocuments = existingData.documents || [];
        
        // Merge documents (replace if same documentId exists)
        const mergedDocuments = [...existingDocuments];
        
        documentsToSubmit.forEach(newDoc => {
          const existingIndex = mergedDocuments.findIndex(d => d.documentId === newDoc.documentId);
          if (existingIndex >= 0) {
            mergedDocuments[existingIndex] = newDoc;
          } else {
            mergedDocuments.push(newDoc);
          }
        });
        
        await userVerificationRef.update({
          documents: mergedDocuments,
          updatedAt: firebase.firestore.FieldValue.serverTimestamp()
        });
      } else {
        // Create new verification
        await userVerificationRef.set({
          id: firebaseUid,
          documents: documentsToSubmit,
          createdAt: firebase.firestore.FieldValue.serverTimestamp(),
          updatedAt: firebase.firestore.FieldValue.serverTimestamp()
        });
      }
      
      // Reset form and reload status
      $('#documentForm')[0].reset();
      $('.file-preview').empty();
      loadVerificationStatus();
      
      // Show success message
      showMessage('{{trans("lang.documents_submitted_successfully")}}','success');
      loadVerificationStatus();
      loadRequiredDocuments(); 
      
    } catch (error) {
      console.error('Error submitting documents:', error);
      showAlert('danger', error.message || '{{trans("lang.error_submitting_documents_please_try_again")}}');
    } finally {
      const $submitBtn = $('#submitVerificationBtn');
      $submitBtn.prop('disabled', false);
      $submitBtn.find('.btn-text').text('{{trans("lang.submit_for_verification")}}');
      $submitBtn.find('.spinner-border').addClass('d-none');
    }
  });
  
  // Show alert message
  function showAlert(type, message) {
    const alert = `
      <div class="alert alert-${type} alert-dismissible fade show" role="alert">
        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
        ${message}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    `;
    $('#documentForm').prepend(alert);
    
    // Auto-dismiss after 5 seconds
    setTimeout(() => {
      $('.alert').alert('close');
    }, 5000);
  }  
 
  // Handle edit button click
  $(document).on('click', '.edit-btn', async function() {
    const $statusCard = $(this).closest('.status-card');
    const documentId = $statusCard.data('document-id');
    
    try {
      // Get the specific document data
      const verificationDoc = await userVerificationCollection.doc(firebaseUid).get();
      
      if (verificationDoc.exists) {
        const verificationData = verificationDoc.data();
        const documents = verificationData.documents || [];
        const existingDoc = documents.find(d => d.documentId === documentId);
        
        if (existingDoc) {
          // Find the upload section
          const $uploadSection = $(`[data-document-id="${documentId}"]`);
          
          if ($uploadSection.length) {
            // Pre-populate the form fields
            const $docNumber = $uploadSection.find('.document-number');
            $docNumber.val(existingDoc.documentNumber || '');
            
            // Handle front image
            const $frontInput = $uploadSection.find('.document-front');
            if ($frontInput.length && existingDoc.frontImage) {
              $frontInput.data('existing-url', existingDoc.frontImage);
              $frontInput.removeAttr('required'); // Remove required since we already have an image
              
              // Show existing image preview
              const $frontPreview = $uploadSection.find('.front-preview');
              const isPdf = existingDoc.frontImage.includes('.pdf');
              $frontPreview.html(`
                <div class="preview-item">
                  <div class="preview-content">
                    ${isPdf ? 
                      `<div class="file-icon">
                        <i class="fas fa-file-pdf"></i>
                        <span>Existing File</span>
                      </div>` : 
                      `<img src="${existingDoc.frontImage}" alt="Preview">`
                    }
                  </div>
                  <button type="button" class="btn btn-icon remove-file">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              `);
            }
            
            // Handle back image
            const $backInput = $uploadSection.find('.document-back');
            if ($backInput.length && existingDoc.backImage) {
              $backInput.data('existing-url', existingDoc.backImage);
              if ($backInput.attr('required')) {
                $backInput.removeAttr('required'); // Remove required since we already have an image
              }
              
              // Show existing image preview
              const $backPreview = $uploadSection.find('.back-preview');
              const isPdf = existingDoc.backImage.includes('.pdf');
              $backPreview.html(`
                <div class="preview-item">
                  <div class="preview-content">
                    ${isPdf ? 
                      `<div class="file-icon">
                        <i class="fas fa-file-pdf"></i>
                        <span>{{trans('lang.existing_file')}}</span>
                      </div>` : 
                      `<img src="${existingDoc.backImage}" alt="Preview">`
                    }
                  </div>
                  <button type="button" class="btn btn-icon remove-file">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              `);
            }
          }          
          
          $('html, body').animate({
              scrollTop: $('#documentUploadTitle').offset().top - 20
          }, 100);
        }
      }
    } catch (error) {
      console.error('Error loading document for edit:', error);
      showAlert('danger', '{{trans("lang.error_loading_document_data")}}');
    }
  });
  
  // Initialize the verification section
  initVerificationSection();
});

// Function to load existing document data into form
function loadExistingDocumentToForm(documentId, existingDoc) {
  const $uploadSection = $(`[data-document-id="${documentId}"]`);
  
  if (!$uploadSection.length || !existingDoc) return;
  
  // Pre-populate document number
  $uploadSection.find('.document-number').val(existingDoc.documentNumber || '');
  
  // Handle front image
  const $frontInput = $uploadSection.find('.document-front');
  if ($frontInput.length && existingDoc.frontImage) {
    $frontInput.data('existing-url', existingDoc.frontImage);
    
    const $frontPreview = $uploadSection.find('.front-preview');
    const isPdf = existingDoc.frontImage.includes('.pdf');
    $frontPreview.html(`
      <div class="preview-item" data-existing="true">
        <div class="preview-content">
          ${isPdf ? 
            `<div class="file-icon">
              <i class="fas fa-file-pdf"></i>              
            </div>` : 
            `<img src="${existingDoc.frontImage}" alt="Existing document">`
          }
        </div>
        <button type="button" class="btn btn-icon remove-file">
          <i class="fas fa-times"></i>
        </button>
      </div>
    `);
  }
  
  // Handle back image
  const $backInput = $uploadSection.find('.document-back');
  if ($backInput.length && existingDoc.backImage) {
    $backInput.data('existing-url', existingDoc.backImage);
    
    const $backPreview = $uploadSection.find('.back-preview');
    const isPdf = existingDoc.backImage.includes('.pdf');
    $backPreview.html(`
      <div class="preview-item" data-existing="true">
        <div class="preview-content">
          ${isPdf ? 
            `<div class="file-icon">
              <i class="fas fa-file-pdf"></i>              
            </div>` : 
            `<img src="${existingDoc.backImage}" alt="Existing document">`
          }
        </div>
        <button type="button" class="btn btn-icon remove-file">
          <i class="fas fa-times"></i>
        </button>
      </div>
    `);
  }
}
</script>

<style>
  /* Base styles that work with dark/light mode */
  #verificationContent {
    font-family: inherit;
    color: var(--text-color);
  }

  .section-title {
    font-size: 1.4rem;
    margin: 1rem 0;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid var(--color-divider);
  }

  .section-divider {
    height: 1px;
    background: var(--border-color);
    margin: 1.5rem 0;
  }

  .status-card {
    display: flex;
    margin-bottom: 1rem;
    padding: 1rem;
    border-radius: 4px;
    background: var(--card-bg);
    border-left: 4px solid var(--border-color);
  }

  .status-card.status-verified {
    border-left-color: var(--success-color);
  }

  .status-card.status-pending {
    border-left-color: var(--warning-color);
  }

  .status-card.status-rejected {
    border-left-color: var(--danger-color);
  }

  .status-icon {
    margin-right: 1rem;
    color: white;
    padding: 0.5rem;
    border-radius: 50%;
  }

  .bg-success { background: var(--success-color); }
  .bg-warning { background: var(--warning-color); }
  .bg-danger { background: var(--danger-color); }

  .status-details {
    flex-grow: 1;
  }

  .status-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
  }

  .status-title {
    margin: 0;
    font-size: 1.1rem;
    color: var(--text-color);
  }

  .document-actions a {
    margin-right: 0.5rem;
    text-decoration: none;
  }

  .file-upload {
    border: 2px dashed var(--border-color);
    padding: 1rem;
    text-align: center;
    margin: 0.5rem 0;
    cursor: pointer;
    transition: border-color 0.3s;
  }

  .file-upload:hover, .file-upload.dragover {
    border-color: var(--primary-color);
  }

  .file-input {
    display: none;
  }

  .preview-item {
    display: flex;
    margin-top: 0.5rem;
    align-items: center;
  }

  .preview-content img {
    max-width: 100px;
    max-height: 100px;
    border-radius: 4px;
  }

  .remove-file {
    background: none;
    border: none;
    cursor: pointer;
    color: var(--danger-color);
    margin-left: 0.5rem;
  }

  .alert {
    padding: 0.75rem;
    margin-bottom: 1rem;
    border-radius: 4px;
    border: 1px solid transparent;
  }

  .alert-info { 
    background: var(--info-bg);
    color: var(--info-color);
    border-color: var(--info-border);
  }

  .alert-warning { 
    background: var(--warning-bg);
    color: var(--warning-color);
    border-color: var(--warning-border);
  }

  .alert-danger { 
    background: var(--danger-bg);
    color: var(--danger-color);
    border-color: var(--danger-border);
  }

  .alert-success { 
    background: var(--success-bg);
    color: var(--success-color);
    border-color: var(--success-border);
  } 

  .invalid-feedback {
    display: none;                          
    color: var(--danger-color);
    font-size: 0.875rem;
    margin-top: 0.375rem;
    margin-bottom: 0.5rem;
    line-height: 1.4;
  }

  /* When validation fails — force show */
  .form-group.is-invalid .invalid-feedback,
  .is-invalid ~ .invalid-feedback,
  .form-group:has(.is-invalid) .invalid-feedback,
  .is-invalid + .invalid-feedback {
    display: block !important;
  }

  /* Make it even more visible (helps debugging) */
  .form-group.is-invalid .invalid-feedback {
    background: rgba(220, 53, 69, 0.08);
    padding: 0.35rem 0.6rem;
    border-radius: 0.25rem;
    border-left: 4px solid var(--danger-color);
  }

  /* Make upload box clearly invalid */
  .form-group.is-invalid .file-upload {
    border-color: var(--danger-color) !important;
    background-color: rgba(220, 53, 69, 0.1) !important;
  }
  .form-actions {
    margin-top: 1.5rem;
    text-align: right;
  }

  .btn {
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s;
  }

  .btn-primary {
    background: var(--primary-color);
    color: white;
  }

  .btn-primary:hover {
    background: var(--primary-hover);
  }

  .btn-outline-primary {
    background: transparent;
    border: 1px solid var(--primary-color);
    color: var(--primary-color);
  }

  .btn-outline-primary:hover {
    background: var(--primary-color);
    color: white;
  }

  .btn-outline-secondary {
    background: transparent;
    border: 1px solid var(--secondary-color);
    color: var(--secondary-color);
  }

  .btn-outline-secondary:hover {
    background: var(--secondary-color);
    color: white;
  }

  .btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.8rem;
  }

  .document-actions{
    display: flex;
  }

  .text-danger { color: var(--danger-color); }
  .text-success { color: var(--success-color); }
  .text-warning { color: var(--warning-color); }
  .text-muted { color: var(--muted-color); }

  /* Dark mode variables */
  @media (prefers-color-scheme: dark) {
    :root {
      --text-color: #f0f0f0;
      --border-color: #444;
      --card-bg: #2d2d2d;
      --success-color: #4CAF50;
      --warning-color: #FFC107;
      --danger-color: #F44336;
      --primary-color: #2196F3;
      --primary-hover: #0d8aee;
      --secondary-color: #757575;
      --muted-color: #aaa;
      
      --info-bg: rgba(33, 150, 243, 0.1);
      --info-color: #2196F3;
      --info-border: rgba(33, 150, 243, 0.2);
      
      --warning-bg: rgba(255, 193, 7, 0.1);
      --warning-color: #FFC107;
      --warning-border: rgba(255, 193, 7, 0.2);
      
      --danger-bg: rgba(244, 67, 54, 0.1);
      --danger-color: #F44336;
      --danger-border: rgba(244, 67, 54, 0.2);
      
      --success-bg: rgba(76, 175, 80, 0.1);
      --success-color: #4CAF50;
      --success-border: rgba(76, 175, 80, 0.2);
    }
  }

  /* Light mode variables */
  @media (prefers-color-scheme: light) {
    :root {
      --text-color: #333;
      --border-color: #e0e0e0;
      --card-bg: #f9f9f9;
      --success-color: #4CAF50;
      --warning-color: #FFC107;
      --danger-color: #F44336;
      --primary-color: #2196F3;
      --primary-hover: #0d8aee;
      --secondary-color: #757575;
      --muted-color: #666;
      
      --info-bg: #E3F2FD;
      --info-color: #0D47A1;
      --info-border: #BBDEFB;
      
      --warning-bg: #FFF8E1;
      --warning-color: #FF6F00;
      --warning-border: #FFECB3;
      
      --danger-bg: #FFEBEE;
      --danger-color: #C62828;
      --danger-border: #FFCDD2;
      
      --success-bg: #E8F5E9;
      --success-color: #2E7D32;
      --success-border: #C8E6C9;
    }
  }
</style>