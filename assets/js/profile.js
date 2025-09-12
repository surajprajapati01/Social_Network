$(function(){

  // Inline edit for Name & Age
  $('.edit-btn').click(function(){
    let field = $(this).data('field');
    let span = $('#' + field + 'Field span');
    let currentVal = span.text();
    let input = $('<input type="text">').val(currentVal);

    span.replaceWith(input);
    input.focus();

    input.blur(function(){
      let newVal = input.val();
      $.post('api/profile_update.php', {
        csrf_token: $('input[name=csrf_token]').val(),
        field: field,
        value: newVal
      }, function(res){
        if(res.success){
          input.replaceWith('<span>'+ newVal +'</span>');
        } else {
          alert(res.message);
        }
      }, 'json');
    });
  });

  // Profile picture upload
  $('#profileImageInput').change(function(){
    let formData = new FormData($('#profilePicForm')[0]);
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
    let formData = new FormData(this);
    formData.append('csrf_token', $('input[name=csrf_token]').val());
    $.ajax({
      url: 'api/post_add.php',
      method: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function(res){
        if(res.success) location.reload();
        else alert(res.message);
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
      if(res.success) location.reload();
      else alert(res.message);
    }, 'json');
  });

  // Like / Dislike
  $('.like-btn, .dislike-btn').click(function(){
    let postId = $(this).closest('.post').data('id');
    let reaction = $(this).hasClass('like-btn') ? 1 : -1;
    $.post('api/post_react.php', {
      csrf_token: $('input[name=csrf_token]').val(),
      post_id: postId,
      reaction: reaction
    }, function(res){
      if(res.success) location.reload();
      else alert(res.message);
    }, 'json');
  });

});
