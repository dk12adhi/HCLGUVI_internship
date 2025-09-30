$("#profileForm").on("submit", function(e) {
    e.preventDefault();

    let user = JSON.parse(localStorage.getItem("loggedInUser") || "{}");
    let age = $("#age").val();
    let dob = $("#dob").val();
    let contact = $("#contact").val();

    $.ajax({
        url: "profile.php",
        type: "POST",
        data: {
            email: user.email,
            age: age,
            dob: dob,
            contact: contact
        },
        success: function(response) {
            $("#profileMessage").text(response);
        },
        error: function() {
            $("#profileMessage").text("Error saving profile. Check backend.");
        }
    });
});
