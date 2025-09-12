$(function () {

  // Inline edit for Name & Age
  $(".edit-btn").click(function () {
    let field = $(this).data("field");
    let span = $("#" + field + "Field span");
    let currentVal = span.text();
    let input = $('<input type="text">').val(currentVal);

    span.replaceWith(input);
    input.focus();

    input.blur(function () {
      let newVal = input.val();
      span = $("<span>").text(newVal);
      input.replaceWith(span);
      submitProfileUpdate();
    });
  });

  // Profile picture upload
  $("#profileImageInput").change(function () {
    submitProfileUpdate();
  });

  // ✅ Combined profile update (name, age, photo)
  function submitProfileUpdate() {
    let formData = new FormData();
    formData.append("csrf_token", $("input[name=csrf_token]").val());

    // Name
    let name = $("#nameField span").text();
    if (name) formData.append("name", name);

    // Age
    let age = $("#ageField span").text();
    if (age) formData.append("age", age);

    // Profile Pic
    let fileInput = $("#profileImageInput")[0];
    if (fileInput.files.length > 0) {
      formData.append("profile_image", fileInput.files[0]);
    }

    $.ajax({
      url: "api/profile_update.php",
      method: "POST",
      data: formData,
      processData: false,
      contentType: false,
      dataType: "json",
      success: function (res) {
        if (res.success) {
          if (res.profile_image) {
            $("#profilePic").attr(
              "src",
              res.profile_image + "?t=" + new Date().getTime()
            );
          }
          console.log("✅ Profile updated:", res.message);
        } else {
          alert("❌ " + res.message);
        }
      },
      error: function () {
        alert("❌ Failed to update profile");
      },
    });
  }

  // Add post
  $("#postForm").submit(function (e) {
    e.preventDefault();
    let formData = new FormData(this);
    formData.append("csrf_token", $("input[name=csrf_token]").val());
    $.ajax({
      url: "create_post.php",
      method: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (res) {
        location.reload();
      },
    });
  });

  // Delete post
  $(".delete-btn").click(function () {
    let postId = $(this).closest(".post").data("id");
    $.post(
      "api/post_delete.php",
      {
        csrf_token: $("input[name=csrf_token]").val(),
        post_id: postId,
      },
      function (res) {
        if (res.success) location.reload();
        else alert(res.message);
      },
      "json"
    );
  });

  // Like/Dislike with live count
  $(document).on("click", ".like-btn, .dislike-btn", function () {
    let postId = $(this).closest(".post").data("id");
    let reaction = $(this).hasClass("like-btn") ? 1 : -1;
    let btn = $(this);

    $.post(
      "api/react.php",
      {
        csrf_token: $("input[name=csrf_token]").val(),
        post_id: postId,
        reaction: reaction,
      },
      function (data) {
        if (data.likes !== undefined) {
          btn.closest(".actions")
            .find(".like-btn")
            .text("👍 Like (" + data.likes + ")");
          btn.closest(".actions")
            .find(".dislike-btn")
            .text("👎 Dislike (" + data.dislikes + ")");
        }
      },
      "json"
    );
  });
});
