$(document).ready(function () {
    $(window).on('load scroll', function () {
        var scrolled = $(this).scrollTop() - 10;
        $('#title_1').css({
            'transform': 'translate3d(0, ' + -(scrolled ) + 'px, 0)', // parallax (20% scroll rate)
            'opacity': 1 - scrolled / 600 // fade out at 400px from top
        });
        $('#hero-vid').css('transform', 'translate3d(0, ' + -(scrolled * 0.35) + 'px, 0)'); // parallax (25% scroll rate)
		//$('#hero-vid').css('transform', 'translatey( ' + -(scrolled * 0.35) + 'px)'); // parallax (25% scroll rate)
        $('#title_1').css('transform','traslate3d(0,' + -(scrolled * 1.4) +'px, 0)' );
    });
    
    // video controls
    $('#state').on('click', function () {
        var video = $('#hero-vid').get(0);
        var icons = $('#state > span');
        $('#overlay').toggleClass('fade');
        if (video.paused) {
            video.play();
            icons.removeClass('fa-play').addClass('fa-pause');
        } else {
            video.pause();
            icons.removeClass('fa-pause').addClass('fa-play');
        }
    });
});
