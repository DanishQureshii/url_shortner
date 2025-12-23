<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="icon" href="">

    <title>{{ config('app.name') }} - Super Admin-Login</title>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ env('APP_URL') }}/panel/assets/plugins/toastr/toastr.min.css">

    <link href="https://fonts.googleapis.com/css?family=Montserrat:500,700&display=swap&subset=latin-ext"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,400i,600&display=swap&subset=latin-ext"
        rel="stylesheet">
        <style>
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            font-weight: 400;
            font-family: Poppins;
            overflow-x: hidden;
        }

        * {
            box-sizing: border-box;
        }

        img {
            max-width: 100%
        }



        .dflex {
            display: flex;
            height: 100vh;
            align-items: center;
            flex-direction: row;
            justify-content: space-between;
        }

        .dLeft {
            padding: 2rem;
            background: #fff;
            width: 450px;
            margin: auto;
        }

        .dRight {
            background-color: #ccc;
            height: 100vh;
            width: 60%;
            float: right;
            display: flex;
            align-items: center;
            padding: 40px;
        }

        .loginForm {
            padding: 20px 0;
        }

        .loginForm .loginTitle {
            text-align: center;
            font-size: 15px;
            color: #000;
            font-weight: 500;
            margin-bottom: 50px;
        }

        .loginForm .field-group {
            margin-bottom: 15px;
        }

        input[type="text"],
        input[type="password"] {
            height: 46px;
            border-radius: 0;
            border: 0;
            border-bottom: 1px solid rgba(235, 237, 242, .8);
            padding: 1rem 0;
            color: #6c7293;
            width: 100%;
            margin-bottom: 5px;
            font-family: 'Poppins', sans-serif;
        }

        input:focus {
            outline: none;
        }

        .error {
            color: #F00;
            font-size: 12px;
        }

        .loginExtra {
            margin-top: 26px;
            display: flex;
            -webkit-box-pack: justify;
            -ms-flex-pack: justify;
            justify-content: space-between;
            font-size: 14px;
            font-weight: 500
        }

        a {
            color: #6c7293;
            text-decoration: none;
            transition: all ease-in-out 0.5s;
        }

        a:hover {
            color: #000;
        }

        .loginAction {
            margin-top: 35px;
            text-align: center;
        }

        .btn-default {
            font-family: 'Poppins', sans-serif;
            background-color: #FF2222;
            border: 1px solid #FF2222;
            color: #fff;
            height: 46px;
            padding-left: 25px;
            padding-right: 25px;
            font-weight: 500;
            border-radius: 30px;
            cursor: pointer;
            transition: all ease-in-out 0.5s;
        }

        .btn-default:hover {
            background-color: #000;
            border-color: #000
        }

        h3 {
            color: #fff;
            font-size: 42px;
            margin: 0 0 15px;
        }


        @media only screen and (max-width: 800px) {
            .dflex {
                flex-direction: column;
            }

            .dRight {
                width: 100%;
                text-align: center
            }
        }

        @media only screen and (max-width: 479px) {
            .dLeft {
                width: 100%;
                padding: 30px 15px;
            }

            h3 {
                font-size: 20px;
            }

            .dRight {
                padding: 40px 15px;
            }
        }

        .dLeft {
            background: black;
        }
    </style>

</head>

<body class="login" data-spy="scroll" data-target=".fixed-top" >

    <div class="dflex">
        <div class="dLeft" style="border-radius: 30px;">
            <div class="logo wow fadeInDown"></div>
            <div class="loginForm">
                @if ($errors->any())
				<div class="alert alert-danger">
					{{ $errors->first() }}
				</div>
				@endif

                <h2 style="color: white; text-align: center;">Sembark URL Shortner</h2>
            <br/>
                <form action="{{ URL('/admin/login') }}" method="post">
		    	 @csrf
                
                  <div class="field-group wow fadeInUp">
                      <input type="text" name="email" placeholder="Enter Email" id="identity" class="form-control" required="username" style="border-radius: 15px; padding-left: 15px; font-weight: bold;">
                  </div>
                  <style>
                      button:focus{
                          outline: 0px auto -webkit-focus-ring-color;
                      }
                  </style>
                  <button type="button" style="border: none; float: right; background: no-repeat; color: #fff;" id="pass" class="hide" onclick="passwordclick()">Show</button>
                  <div style="clear: both;"></div>
                  <div class="field-group wow fadeInUp">
                      <input type="password" name="password" id="password" placeholder="Enter Password" required="password" class="form-control"  style="border-radius: 15px; padding-left: 15px; font-weight: bold;">
                  </div>
                  <div class="loginAction wow flipInX">
                      <input type="submit" name="submit" value="Sign in" id="" class="btn-default btn-block">
                  </div>

                </form>

            </div>
            <center><a href="{{url('/')}}">Don't have an account yet? Sign Up</a> </center>

        </div>
    </div>


    <script src="https://code.jquery.com/jquery-2.2.4.min.js"
        integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js" type="text/javascript"></script>
    <script type="text/javascript">new WOW().init();</script>
    <script src="{{ env('APP_URL') }}/panel/assets/plugins/toastr/toastr.min.js"></script>


    <script>
function passwordclick(){
    
    var buttomclass = document.getElementById('pass'); 
    
    if($('#pass').hasClass('hide')){
        $('input[name="password"]').attr('type','text');
        $('#pass').removeClass('hide');
        $('#pass').addClass('show');
        $('#pass').text('Hide');
    }else{
        $('input[name="password"]').attr('type','password');
        $('#pass').removeClass('show');
        $('#pass').addClass('hide');
        $('#pass').text('Show');
    }
}
</script>

<script>
    $('form').submit(function(){
        $(this).find('button[type=submit]').prop('disabled', true);
    });
</script>



@if(Session::has('success'))
<script>
    toastr.success("{{ Session::get('success') }}");
</script>
@endif



</body>
</html>