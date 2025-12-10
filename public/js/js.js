$(document).ready(function(){

  $('form[action^="/analyze/"] button[type="submit"]').on('click', function(e){
    e.preventDefault();

    const $btn = $(this);
    const $form = $btn.closest('form');
    const $section = $form.closest('section');
    const $scan = $section.find('.scan-line');

    if ($scan.is(':visible')) return;

    $scan.fadeIn(200);

    $btn.prop('disabled', true).addClass('opacity-75');
    
    setTimeout(function(){
      $form.off('submit').trigger('submit');
    }, 3000);
  });

});
