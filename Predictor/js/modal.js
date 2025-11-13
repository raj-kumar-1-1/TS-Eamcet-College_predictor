$(document).ready(function() {
    $('.close').click(function() {
        $('#modal').hide();
    });

    $('#signupForm').submit(function(event) {
        event.preventDefault();
        $.post('signup_process.php', $(this).serialize(), function(response) {
            alert(response.message);
            if (response.success) {
                location.reload();
            }
        }, 'json');
    });

    $('#loginForm').submit(function(event) {
        event.preventDefault();
        $.post('login_process.php', $(this).serialize(), function(response) {
            alert(response.message);
            if (response.success) {
                location.reload();
            }
        }, 'json');
    });

    $('#toggleLogin').click(function() {
        $('#signupForm').toggle();
        $('#loginForm').toggle();
    });
});
