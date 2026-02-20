$(document).ready(function() {
    console.log("HRIS Application initialized.");

    // Simple interaction to test jQuery
    $('#test-btn').on('click', function() {
        const message = "jQuery is fully operational!";
        $('#response-area').html(`
            <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                <strong>Success!</strong> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `);
    });

    // Add some dynamic effects
    $('.card').hover(
        function() {
            $(this).addClass('shadow-lg');
        }, function() {
            $(this).removeClass('shadow-lg');
        }
    );
});
