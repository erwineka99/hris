$(document).ready(function () {
    $('#login-form').on('submit', function (e) {
        e.preventDefault();

        // Ambil data form
        const formData = $(this).serialize();
        const btn = $('#btn-login');
        const alertBox = $('#login-alert');

        // UI Feedback: Loading state
        btn.prop('disabled', true);
        $('#btn-text').text('Authenticating...');
        alertBox.addClass('d-none');

        $.ajax({
            url: '/auth/login', // Sesuai dengan route yang kita buat
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success') {
                    // Redirect ke dashboard jika sukses
                    window.location.href = '/admin/dashboard';
                }
            },
            error: function (xhr) {
                // Tampilkan pesan error dari controller
                const errorMsg = xhr.responseJSON ? xhr.responseJSON.message : 'Login failed. Please try again.';
                alertBox.text(errorMsg).removeClass('d-none');

                // Reset button
                btn.prop('disabled', false);
                $('#btn-text').text('Sign In');
            }
        });
    });
});