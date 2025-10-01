</div>
<!-- /#wrapper -->
<script src="https://cdn.ckeditor.com/ckeditor5/46.1.1/ckeditor5.umd.js" crossorigin></script>
<script src="https://cdn.ckbox.io/ckbox/2.6.1/ckbox.js" crossorigin></script>
<!-- jQuery -->
<script src="js/jquery.js"></script>


<!-- Bootstrap Core JavaScript -->
<script src="js/bootstrap.min.js"></script>

<script src="js/script.js"></script>












<!-- Bootstrap Modal -->
<div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-<?php echo $modalType; ?> text-white">
                <h5 class="modal-title" id="feedbackModalLabel"><?php echo $modalTitle; ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="fs-5"><?php echo $modalMessage; ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-<?php echo $modalType; ?>"
                    data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Script to auto-show the modal -->
<script>
var feedbackModal = new bootstrap.Modal(document.getElementById('feedbackModal'), {
    keyboard: false
});
feedbackModal.show();
</script>

<!-- ✅ Place CKEditor script at the very bottom -->
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    CKEDITOR.replace('editor', {
        height: 300, // Optional: set editor height
        removeButtons: 'About', // Optional: remove unused buttons
    });
});
</script>
</body>

</html>