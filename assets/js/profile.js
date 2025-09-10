$(function(){

  // Update profile name & age
  $('#updateProfile').click(function(){
    $.post('api/profile_update.php', {
      csrf_token: $('input[name=csrf_token]').val(),
      name: $('#name').val(),
      age: $('#age').val()
    }, function(res){
      alert(res.message);
    }, 'json');
  });

  // Change profile picture
  $('#profilePicForm').submit(function(e){
    e.preventDefault();
    var formData = new FormData(this);
    formData.append('csrf_token', $('input[name=csrf_token]').val());
    $.ajax({
      url: 'api/upload_profile.php',
      method: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function(res){
        if(res.success){
          $('#profilePic').attr('src', res.image);
        } else {
          alert(res.message);
        }
      }
    });
  });

  // Add post
  $('#postForm').submit(function(e){
    e.preventDefault();
    var formData = new FormData(this);
    formData.append('csrf_token', $('input[name=csrf_token]').val());
    $.ajax({
      url: 'api/post_add.php',
      method: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function(res){
        if(res.success){
          location.reload();
        } else {
          alert(res.message);
        }
      }
    });
  });

  // Delete post
  $('.delete-btn').click(function(){
    let postId = $(this).closest('.post').data('id');
    $.post('api/post_delete.php', {
      csrf_token: $('input[name=csrf_token]').val(),
      post_id: postId
    }, function(res){
      if(res.success){
        location.reload();
      } else {
        alert(res.message);
      }
    }, 'json');
  });

  // React to post
  $('.like-btn, .dislike-btn').click(function(){
    let postId = $(this).closest('.post').data('id');
    let reaction = $(this).hasClass('like-btn') ? 1 : -1;
    $.post('api/post_react.php', {
      csrf_token: $('input[name=csrf_token]').val(),
      post_id: postId,
      reaction: reaction
    }, function(res){
      if(!res.success) alert(res.message);
    }, 'json');
  });

});
