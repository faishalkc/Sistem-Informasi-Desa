<script src="/admin-assets/tinymce/js/tinymce/tinymce.min.js"></script>
<script>
  tinymce.init({
    selector: 'textarea',
    plugins: 'autoresize advlist autolink lists link image charmap print preview anchor table',
    toolbar: 'undo redo | formatselect | bold italic backcolor | table | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image',
    menubar: true,
    height: 300,
    autoresize_bottom_margin: 16,
    image_dimensions: false,
    image_class_list: [
      { title: 'Responsive', value: 'img-responsive' }
    ],
    image_advtab: true,
    content_style: 'img { max-width: 100%; height: auto; }',
    images_upload_url: '{{ route('admin.tinymce.upload') }}',
    images_upload_base_path: '/',
    images_upload_handler: function (blobInfo) {
      return new Promise(function (resolve, reject) {
        var formData = new FormData();
        formData.append('file', blobInfo.blob(), blobInfo.filename());

        var tokenMeta = document.querySelector('meta[name="csrf-token"]');
        var csrfToken = tokenMeta ? tokenMeta.getAttribute('content') : '';

        fetch('{{ route('admin.tinymce.upload') }}', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
          },
          body: formData
        })
          .then(function (response) {
            if (!response.ok) {
              return response.json().then(function (err) {
                throw new Error(err.message || 'Gagal mengupload gambar.');
              });
            }
            return response.json();
          })
          .then(function (result) {
            if (result && result.location) {
              resolve(result.location);
            } else {
              reject('Respons upload tidak valid.');
            }
          })
          .catch(function (error) {
            reject(error.message || 'Terjadi kesalahan saat upload.');
          });
      });
    }
  });
</script>

<style>
  .form-control img {
    max-width: 100%;
    height: auto;
  }
  .tox .tox-menubar, .tox-promotion, .tox .tox-statusbar__right-container {
    display: none;
  }
  .tox-tinymce {
    min-height: 400px;
  }
</style>
