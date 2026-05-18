$(document).on( 'click', 'td.to-link', function (e) {
    e.preventDefault();
    e.stopPropagation();
    window.open($(this).find('a').attr('href'), '_blank');
    return false;
});
