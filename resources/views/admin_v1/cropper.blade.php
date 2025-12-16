<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cắt ảnh</title>
    <link rel="stylesheet" href="{{ asset('/assets/cropper/cropper.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/bootstrap/css/bootstrap.min.css') }}">
    <script src="{{ asset('/assets/jquery/jquery-3.4.1.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('/assets/bootstrap/js/bootstrap.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('/assets/cropper/cropper.min.js') }}" type="text/javascript"></script>
    <link rel="shortcut icon" href="{}" />
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-lg-6 offset-lg-3">


        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="img-preview preview-lg"></div>
        </div>
        <div class="col-lg-3" style="padding-left:20px; text-align: center">
            <h6>1. Chọn ảnh</h6>
            <input type="file" id="select_image" name="image" class="form-control" accept="image/x-png,image/gif,image/jpeg">
            <h6>2. Xử lý ảnh</h6>
            <div class="btn-group btn-block" role="group" aria-label="Basic example">
                <button type="button" id="get_img" class="btn btn-primary">Cắt ảnh</button>
                <a href="" id="download-image" class="btn btn-success" download="img.jpg">Tải xuống</a>
            </div>
            <h6>Xem trước</h6>
            <img src="" id="img-preview" alt="" style="margin: auto; display: block;border:1px solid #cccccc;width:120px;height:160px">

        </div>
    </div>

</div>
<script>
    var image = document.getElementsByTagName('img').item(0);
    console.log(image);
    var options = {
        aspectRatio: 3 / 4,
        movable: false,
        zoomable: false,
        rotatable: false,
        scalable: false,
        autoCrop: true,
        autoCropArea: 1,
        minCropBoxWidth: 120,
        minCropBoxHeight: 160,
        viewMode: 3,
    };
    var cropper = new Cropper(image, options);
    $('#select_image').change(function () {
        // console.log(this.files[0]);
        let input = this;
        let item = $('#display_image');
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function (e) {
                // item.removeClass('m--hide');
                // console.log(e);
                item.attr('src', e.target.result);
                cropper.destroy();
                cropper = new Cropper(image, options);
            }
            reader.readAsDataURL(input.files[0]);
        }
    });
    $('#get_img').click(function () {
        let img = cropper.getCroppedCanvas({ width: 120, height: 160 }).toDataURL('image/jpeg');
        $('#img-preview').attr('src', img);
        $('#download-image').attr('href', img).attr('download',Date.now() + '.jpg');
    })
    $('#download-image').click(function () {

    });
</script>
</body>
</html>
