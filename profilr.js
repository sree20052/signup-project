let token = localStorage.getItem("sessionToken");
if(!token){ 
    alert("❌ Please login first");
    window.location.href = "login.html"; 
}

// Fetch profile data
$.ajax({
  url: "../backend/profile.php",
  type: "POST",
  contentType: "application/json",
  data: JSON.stringify({token: token}),
  success: function(res){
    let r = JSON.parse(res);
    if(r.status === "success"){
      $("#name").val(r.data.name);
      $("#email").val(r.data.email);
      $("#age").val(r.data.age);
      $("#dob").val(r.data.dob);
      $("#contact").val(r.data.contact);
    } else {
      alert(r.msg);
      window.location.href = "login.html";
    }
  }
});

// Update profile
$("#updateBtn").click(function(){
  $.ajax({
    url: "../backend/profile.php",
    type: "PUT",
    contentType: "application/json",
    data: JSON.stringify({
      token: token,
      name: $("#name").val(),
      email: $("#email").val(),
      age: $("#age").val(),
      dob: $("#dob").val(),
      contact: $("#contact").val()
    }),
    success: function(res){
      let r = JSON.parse(res);
      if(r.status==="success"){ 
        alert("✅ Profile updated!"); 
      } else { 
        alert("❌ "+r.msg); 
      }
    }
  });
});

// Logout
$("#logoutBtn").click(function(){
  localStorage.removeItem("sessionToken");
  window.location.href = "login.html";
});
