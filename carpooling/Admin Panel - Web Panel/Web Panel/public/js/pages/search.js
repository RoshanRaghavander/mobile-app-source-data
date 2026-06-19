$('.search-tab').on('click', function() {
  const tabName = $(this).data('tab');
  
  // Update active tab
  $('.search-tab').removeClass('active');
  $(this).addClass('active');
  
  // Hide all tab contents, then show the selected one
  $('.tab-content').removeClass('active').hide();
  $(`#${tabName}-tab`).addClass('active').show();

  $('#ride-results-container').toggle( $('#find-ride-tab').hasClass('active') );
});

// Initialize - hide all tab contents except the first one
$(document).ready(function() {
  $('.tab-content').hide();
  $('.tab-content.active').show();

  $('#ride-results-container').toggle( $('#find-ride-tab').hasClass('active') );
});   