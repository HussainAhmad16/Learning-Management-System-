<!-- ...existing HTML content... -->
<a class="btn text-center btn-outline go-back-button">
  <i class="bi bi-box-arrow-left me-1"></i>Go Back
</a>

<!-- ...more HTML content... -->
<script>
 document.addEventListener("DOMContentLoaded", function () {
  const backButton = document.querySelector(".go-back-button");

  if (backButton) {
    backButton.addEventListener("click", function () {
        window.history.back();
    });
  }
});
</script>
