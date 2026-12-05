$(document).ready(function () {

    if ($('#countdown').length > 0) {
        var startDate = new Date($('#countdown').data('date')).getTime();

        function updateCountdown() {
            var now = new Date().getTime();
            var diff = startDate - now;

            if (diff <= 0) {
                $('#countdown').html('<p class="fs-3 fw-bold">The conference has started!</p>');
                return;
            }

            var days = Math.floor(diff / (1000 * 60 * 60 * 24));
            var hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((diff % (1000 * 60)) / 1000);

            $('#days').text(days);
            $('#hours').text(hours);
            $('#minutes').text(minutes);
            $('#seconds').text(seconds);
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);
    }

});