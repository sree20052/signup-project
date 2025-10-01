$("#loginBtn").click(function () {
  $.ajax({
    url: "../backend/login.php",
    type: "POST",
    contentType: "application/json",
    data: JSON.stringify({
      email: $("#email").val(),
      password: $("#password").val()
    }),
    success: function (res) {
      let r = JSON.parse(res);
      if (r.status === "success") {
        // Save session token in localStorage
        localStorage.setItem("sessionToken", r.token);
        alert("✅ Login successful!");
        window.location.href = "profile.html";
      } else {
        alert("❌ " + r.msg);
      }
    }
  });
});
