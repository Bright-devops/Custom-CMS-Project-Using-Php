   document.addEventListener("DOMContentLoaded", function() {
            CKEDITOR.replace('editor', {
                height: 300, // Optional: set editor height
                removeButtons: 'About', // Optional: remove unused buttons
            });
        });


    $(document).ready(function () {
    $('#selectAllBoxes').click(function () {
        if (this.checked) {
            $('.checkBoxes').each(function () {
                this.checked = true;
            });
        } else {
            $('.checkBoxes').each(function () {
                this.checked = false;
            });
        }
    });
});


$(document).ready(function() {
  var div_box = "<div id='load-screen'><div id='loading'></div></div>";
  $("body").prepend(div_box);
  $('#load-screen').delay(700).fadeOut(600, function(){
    $(this).remove();
  });
});
