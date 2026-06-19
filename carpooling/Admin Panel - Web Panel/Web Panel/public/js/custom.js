  // Global message function (can be used across all pages)
  function showMessage(message, type = 'success') {
    const container = document.getElementById('global-message-container');
    const messageId = 'msg-' + Date.now();
    const icon = type === 'success' ? '✓' : '⚠️';
    
    const messageElement = document.createElement('div');
    messageElement.id = messageId;
    messageElement.className = `alert alert-${type} alert-dismissible fade show`;
    messageElement.role = 'alert';
    messageElement.style.maxWidth = '400px';
    messageElement.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
    messageElement.innerHTML = `
      <div class="d-flex align-items-center">
        <span class="me-2">${icon}</span>
        <span class="me-4">${message}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    `;
    
    container.appendChild(messageElement);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
      const element = document.getElementById(messageId);
      if (element) {
        element.classList.add('fade');
        setTimeout(() => element.remove(), 150);
      }
    }, 5000);
    
    // Handle Bootstrap dismiss
    const closeBtn = messageElement.querySelector('.btn-close');
    closeBtn.addEventListener('click', () => {
      messageElement.classList.add('fade');
      setTimeout(() => messageElement.remove(), 150);
    });
  }
  function openGlobalModal({ title = '', html = '', onClose = null }) {
    const overlay = $('#globalModalOverlay');
    const content = $('#globalModalContent');
    const closeBtn = $('#globalModalClose');

    content.html(`
      <h2 class="text-xl font-bold mb-2">${title}</h2>
      ${html}
    `);
    overlay.removeClass('hidden').addClass('flex');

    closeBtn.off('click').on('click', () => {
      overlay.addClass('hidden').removeClass('flex');
      if (onClose) onClose();
    });

    // Close modal when clicking outside content
    overlay.off('click').on('click', (e) => {
      if (e.target.id === 'globalModalOverlay') {
        overlay.addClass('hidden').removeClass('flex');
        if (onClose) onClose();
      }
    });
  }

  function closeGlobalModal() {
    $('#globalModalOverlay').addClass('hidden').removeClass('flex');
  }

      // Toast notification
     function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;

    // Add icon based on type
    const icon = document.createElement('i');
    icon.className = type === 'success' ? 'fas fa-check-circle me-2' : 'fas fa-exclamation-circle me-2';

    // Add message span
    const text = document.createElement('span');
    text.textContent = message;

    toast.appendChild(icon);
    toast.appendChild(text);
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('show');  
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => {
                document.body.removeChild(toast);
            }, 300);
        }, 3000);
    }, 100);
}

    $('.modal-close, .modal-close-btn').on('click', function() {
      $('.modal').removeClass('active');
      $('body').css('overflow', '');
    });
    $(document).on('click', '.open-modal', function () {
              const target = $(this).data('target');
              if (target) {
                  openModal($(target));
              }
          });

    function openModal($modal) {
        $modal.addClass('active');
        $('body').css('overflow', 'hidden');
    }


 
