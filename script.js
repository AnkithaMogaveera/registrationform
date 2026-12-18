$(document).ready(function() {
    $("#registerForm").submit(function(event) {
        let name = $("#name").val().trim();
        let email = $("#email").val().trim();
        let phone = $("#phone").val().trim();

        if (name === "") {
            alert("Please enter your name");
            event.preventDefault();
            return;
        }

        if (email === "") {
            alert("Please enter your email");
            event.preventDefault();
            return;
        }

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Please enter a valid 10-digit phone number");
            event.preventDefault();
            return;
        }

        alert("Form submitted successfully!");
    });
});
