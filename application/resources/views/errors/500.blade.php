<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>500 - Internal Server Error</title>

    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">

    <link rel="stylesheet" href="{{ asset('assets/common/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/common/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/common/css/line-awesome.min.css') }}">

    <style>
        body {
            background: #f7f7f7;
            font-family: Arial, sans-serif;
        }

        .error--page {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .error-wrap {
            background: #fff;
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .error--text {
            font-size: 100px;
            font-weight: 900;
            color: #ff3d3d;
            line-height: 1;
        }

        .title {
            font-size: 28px;
            font-weight: 700;
            margin-top: 10px;
        }

        .subtitle {
            font-size: 16px;
            color: #666;
            margin-top: 10px;
        }

        .btn-home {
            margin-top: 25px;
            padding: 12px 25px;
            font-size: 16px;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <section class="error--page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <div class="error-wrap">
                        <div class="error--text">500</div>
                        <h2 class="title">Internal Server Error</h2>
                        <p class="subtitle">
                            Something went wrong on the server. Please try again later.
                        </p>

                        <a href="{{ url('/') }}" class="btn btn-danger btn-home">
                            <i class="las la-home"></i> Go Back Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="{{ asset('assets/common/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/common/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
