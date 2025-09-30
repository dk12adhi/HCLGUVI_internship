$(document).ready(function () {
  $("#signupForm").on("submit", function (e) {
    e.preventDefault();

    $("#message").text("Processing...");

    let name = $("#name").val().trim();
    let email = $("#email").val().trim();
    let password = $("#password").val();

    $.ajax({
      url: "signup.php",
      type: "POST",
      data: { name: name, email: email, password: password },
      success: function (response) {
        $("#message").text(response);
        // Optionally clear form on success:
        // $("#signupForm")[0].reset();
      },
      error: function () {
        $("#message").text("Error while registering. Check console/network.");
      }
    });
  });
});
