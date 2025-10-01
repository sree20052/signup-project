$("#registerBtn").click(function () {
  $.ajax({
    url: "../backend/register.php",
    type: "POST",
    contentType: "application/json",
    data: JSON.stringify({
      name: $("#name").val(),
      email: $("#email").val(),
      password: $("#password").val()
    }),
    success: function (res) {
      let r = JSON.parse(res);
      if (r.status === "success") {
        alert("✅ Registered successfully! Please login.");
        window.location.href = "login.html";
      } else {
        alert("❌ " + r.msg);
      }
    }
  });
});
