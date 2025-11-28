
function hideMessageAfterDelay(selector, delay) {
    setTimeout(function() {
        const element = $(selector);
        if (element.length) {
            element.fadeOut(600);
        }
    }, delay);
}
hideMessageAfterDelay('.alert-success', 5000);
hideMessageAfterDelay('.alert-danger', 5000);
