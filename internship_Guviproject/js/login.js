$(document).ready(function () {
  $("#loginForm").on("submit", function (e) {
    e.preventDefault();
    $("#loginMessage").text("Checking...");

    let email = $("#email").val().trim();
    let password = $("#password").val();

    $.ajax({
      url: "login.php",
      type: "POST",
      data: { email: email, password: password },
      success: function (response) {
        if(response.startsWith("Success")) {
            let name = response.split("|")[1];

            // Store in localStorage
            localStorage.setItem("loggedInUser", JSON.stringify({ email: email, name: name }));

            // Redirect to profile page
            window.location.href = "profile.html";
        } else {
            $("#loginMessage").text(response);
        }
      },
      error: function () {
        $("#loginMessage").text("Error during login. Check console/network.");
      }
    });
  });
});
