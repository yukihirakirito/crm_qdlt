<!DOCTYPE html>
<html>
<head>
	<title>{{ config('app.name') }}</title>
	<link rel="stylesheet" type="text/css" href="{{asset('css/style_login.css')}}">
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">
</head>
<body>
<div class="container">
	<div class="form sign-in-container" id="form_CD" >
		<form action="#">
			<h1>Đăng nhập với Google</h1>
            <div class="form-input">
                <input type="user_login" placeholder="Tên đăng nhập">
                <div class="social-container" >
                    <a href="#"><i class="fab fa-google-plus-g google--icon"></i> Đăng nhập</a>
                </div>
            </div>
		</form>
	</div>
	<div class="overlay-container switch-container" id="overlay-container">
		<div class="overlay">
			<div class="overlay-panel overlay-right">
				<h1 id="campus">Đăng nhập với Google</h1>
				<p>Chuyển đổi phương thức đăng nhập.</p>
				<button class="signup_btn" onclick="switchContainer()">Chuyển đổi</button>
			</div>
		</div>
	</div>
	<div class="form sign-in-container overlay-container" id="form_PTCD">
		<form action="#">
			<h1>Đăng nhập</h1>
            <div class="form-input">
                <input type="email" placeholder="Email hoặc tên đăng nhập">
                <input type="password" placeholder="Mật khẩu">
                <div class="remember-forgot-container">
                    <div class="remember-me">
                        <input type="checkbox" id="remember">
                        <label for="remember">Ghi nhớ đăng nhập</label>
                    </div>
                    <div class="forgot-password">
                        <a href="#">Quên mật khẩu?</a>
                    </div>
                </div>
                <div class="social-container" >
                    <a href="#"><i class="fab fa-google-plus-g google--icon"></i> Đăng nhập</a>
                </div>
            </div>
		</form>
	</div>
</div>
<script>
let position = 0;
function switchContainer(){
	if(position === 0){
		document.querySelector('.switch-container').style.transform ="translate3d(0%,0,0)";
		document.getElementById("campus").innerHTML = "Đăng nhập với tài khoản Google";
		position = 1;
	}else{
		document.querySelector('.switch-container').style.transform ="translate3d(-100%,0,0)";
		document.getElementById("campus").innerHTML = "Đăng nhập với tài khoản và mật khẩu"
		position = 0;
	}
}
function selected(campus_code, campus_name){
	let selected = document.querySelectorAll('.selected');
	[].forEach.call(selected, function(el) {
            el.classList.remove("selected");
        });
	document.getElementById(campus_code).classList.add('selected');
	document.querySelector('.title').innerHTML = "Cơ sở: "+campus_name;
}
</script>
</body>
</html>