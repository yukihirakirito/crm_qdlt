<footer class="pt-4 my-md-5 pt-md-5">
    <div class="row">
        <div class="col-12 col-md-2 col-sm-12">
            <a class="navbar-brand" href="index.php">
                <span>
                    <img src="{{  asset(config('app.logo_path')) }}" alt="homepage" class="dark-logo" style="height:70px" />
                </span>
            </a>
        </div>
        <div class="col-12 col-md-10  col-sm-12" style="margin-top:10px">
            <h4>THÔNG TIN LIÊN HỆ</h4>
            <p>
                {{ config('app.address_info') }}
            </p>
        </div>
    </div>
</footer>
