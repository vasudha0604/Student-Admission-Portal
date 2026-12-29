
$(document).ready(function () {

    // Fade-in animation
    $(".form-container").hide().fadeIn(800);

    // Form validation
    $("form").on("submit", function (event) {

        let phone = $("input[name='phone']").val();
        let percentage = $("input[name='percentage']").val();
        let document = $("input[name='document']")[0].files[0];

        // Phone validation
        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Please enter a valid 10-digit phone number.");
            event.preventDefault();
            return;
        }

        // Percentage validation
        if (percentage < 0 || percentage > 100) {
            alert("Percentage must be between 0 and 100.");
            event.preventDefault();
            return;
        }

        // PDF validation
        if (!document) {
            alert("Please upload your academic document.");
            event.preventDefault();
            return;
        }

        if (document.type !== "application/pdf") {
            alert("Only PDF files are allowed.");
            event.preventDefault();
            return;
        }

        if (document.size > 2 * 1024 * 1024) {
            alert("File size must be below 2 MB.");
            event.preventDefault();
            return;
        }

    });

    // Button hover effect
    $(".btn").hover(
        function () {
            $(this).css("opacity", "0.85");
        },
        function () {
            $(this).css("opacity", "1");
        }
    );

});
