<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<style type="text/css">
		body {
			background-color: #f8fafc;
			font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
		}
		
		#container {
			margin: auto;
			padding: 10px;
			width: 300px;
			background-color: #ffffff;
			color: #3d3d3d;
			border: 1px solid #eee;
			border-radius: .25rem;
		}

		#action {
			width: 100%;
			margin-top: 2rem;
			margin-bottom: 2rem;
			margin-left: auto;
			margin-right: auto;
			text-align: center;
		}

		#action-btn {
			background-color: #a032a3;
			padding: 0.75rem;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			width: fit-content;
			white-space: nowrap;
			font-size: 14px;
			font-weight: 600;
			color: #ffffff;
			text-decoration: none;
			border: 1px solid transparent;
			border-radius: .25rem;
		}

		@media (min-width: 640px) {
            #container {
				width: 500px;
			}
        }

        @media (min-width: 768px) {
            #container {
				width: 580px;
			}
        }
	</style>
    @yield('meta')
</head>
<body>
    
	<table id="container" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation">
		<tbody>
    <tr>
        <td>
            <table align="center" width="100%" role="presentation" cellspacing="0" cellpadding="0" border="0" style="max-width:37.5em">
                <tbody>
                <tr style="width:100%;">
                    <td style="width: 100%;">
                        <table align="center" width="100%" style="margin: auto; margin-bottom: 1.2rem; width: fit-content;" role="presentation" cellspacing="0" cellpadding="0" border="0">
                            <tbody style="width:100%">
                            <tr style="width:100%">
                                <td>
                                    <div style="margin-left: .5rem;">
                                        <h1 style="font-size: 32px; font-weight: 600;">{{ config('app.name') }}</h1>
                                    </div>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                        
						@yield('content')
					</td>
				</tr>
				</tbody>
			</table>
	</table>
</body>
</html>
