$(document).on('click', '#paginador a', function(event) {
    event.preventDefault();
    
    let pageUrl = $(this).data('url'); 
    var pageNumber = new URL(pageUrl).searchParams.get('page');

    let fullUrl = urlPaginador + '/' + pageNumber;
    window.location.href = fullUrl;
});
