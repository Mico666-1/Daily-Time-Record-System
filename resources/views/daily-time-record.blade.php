<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
            body
            {
                font-family: Arial, Helvetica, sans-serif;
            }
            table
            {
                border-collapse: collapse;
                width: 100%;
            }
            th, td
            {
                border: 1px solid black;
                padding: 8px 8px;
            }
            button
            {
                border: 1px solid black;
                border-radius: 4px;
            }
            button:hover
            {
                background-color: gray;
            }
            button:active
            {
                background-color: black;
                color: white;
            }
            .red-button
            {
                background-color: red;
                color: white;
            }
            .red-button:hover
            {
                background-color: darkred;
            }
            .red-button:active
            {
                background-color: black;
                color: white;
            }
        </style>
        <title>Daily Time Record</title>
    </head>
    <body>
        <main>
            <div style="text-align: center">
                <h1>Daily Time Record</h1>
            </div>
            @auth
                <div style="display: flex; flex-direction: column; gap: 4px">
                    <div>
                        <table>
                            <thead>
                                <tr>
                                    <th rowspan="2">Date</th>
                                    <th colspan="2">Morning</th>
                                    <th colspan="2">Afternoon</th>
                                </tr>
                                <tr>
                                    <th>Time In</th>
                                    <th>Time Out</th>
                                    <th>Time In</th>
                                    <th>Time Out</th>
                            </thead>
                            <tbody>
                                @forelse ($records as $record)
                                    <tr>
                                        <td style="text-align: center">{{\Illuminate\Support\Carbon::parse($record->date)->format('m/d/Y')}}</td>
                                        <td style="text-align: center">
                                            {{$record->time_in_am !== null ? \Illuminate\Support\Carbon::parse($record->time_in_am)->format('g:i A') : '-'}}
                                        </td>
                                        <td style="text-align: center">
                                            {{$record->time_out_am !== null ? \Illuminate\Support\Carbon::parse($record->time_out_am)->format('g:i A') : '-'}}
                                        </td>
                                        <td style="text-align: center">
                                            {{$record->time_in_pm !== null ? \Illuminate\Support\Carbon::parse($record->time_in_pm)->format('g:i A') : '-'}}
                                        </td>
                                        <td style="text-align: center">
                                            {{$record->time_out_pm !== null ? \Illuminate\Support\Carbon::parse($record->time_out_pm)->format('g:i A') : '-'}}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align: center">Empty</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div>
                        <div style="display: flex; gap: 4px; justify-content: center">
                            <button style="padding: 8px; width: 40%" type="submit" form="timeIn">Time in</button>
                            <button style="padding: 8px; width: 20%" class="red-button" type="submit" form="logOut">Log out</button>
                            <button style="padding: 8px; width: 40%" type="submit" form="timeOut">Time out</button>
                        </div>
                    </div>
                </div>
                <form action="/time-in" method="POST" id="timeIn" style="display: none">@csrf</form>
                <form action="/log-out" method="POST" id="logOut" style="display: none">@csrf</form>
                <form action="/time-out" method="POST" id="timeOut" style="display: none">@csrf</form>
            @else
                <div style="text-align: center">
                    <img src="{{asset('images/oggy.jpg')}}" style="width: 480px; height: 480px;">
                </div>
                <div id="logInOrSignUpButtons" style="display: flex; gap: 4px; justify-content: center">
                    <button onclick="showLogInForm()" style="width: 10%; padding: 8px 8px">Log In</button>
                    <button onclick="showSignUpForm()" style="width: 10%; padding: 8px 8px">Sign Up</button>
                    <button onclick="showAbout()" style="width: 10%; padding: 8px 8px">About</button>
                </div>
                <form action="/log-in" method="POST" id="logInForm" style="display: none">
                    @csrf
                    <div style="display: flex; flex-direction: column; gap: 16px; align-items: center">
                        <div><label>Email</label><br><input name="email"></div>
                        <div><label>Password</label><br><input name="password" type="password"></div>
                        <div style="display: flex; gap: 4px">
                            <button>Log In</button>
                            <button type="button" onclick="hideForm()">Cancel</button>
                        </div>
                    </div>
                </form>
                <form action="/sign-up" method="POST" id="signUpForm" style="display: none">
                    @csrf
                    <div style="display: flex; flex-direction: column; gap: 16px; align-items: center">
                        <div><label>Name</label><br><input name="name"></div>
                        <div><label>Email</label><br><input name="email" type="email"></div>
                        <div><label>Password</label><br><input name="password" type="password"></div>
                        <div style="display: flex; gap: 4px">
                            <button>Sign Up</button>
                            <button type="button" onclick="hideForm()">Cancel</button>
                        </div>
                    </div>
                </form>
                <div id="about" style="display: none">
                    <div style="display: flex; flex-direction: column; gap: 4px; align-items: center; text-align: center">
                        <h2>About us</h2>
                        <strong>Prepared by:</strong>
                        <span>Michael Angelo M. De Vergara</span>
                        <span>Thotie S. Samson</span>
                        <span>Mark John C. Sta. Ines</span>
                    </div><br>
                    <button onclick="hideForm()" style="display: block; margin: 0 auto">Close</button>
                </div>
            @endauth
        </main>
        <script>
            function showLogInForm()
            {
                logInOrSignUpButtons.style.display = 'none'
                logInForm.style.display = 'block'
            }
            function showSignUpForm()
            {
                logInOrSignUpButtons.style.display = 'none'
                signUpForm.style.display = 'block'
            }
            function showAbout()
            {
                logInOrSignUpButtons.style.display = 'none'
                about.style.display = 'block'
            }
            function hideForm()
            {
                logInOrSignUpButtons.style.display = 'flex'
                logInForm.style.display = 'none'
                signUpForm.style.display = 'none'
                about.style.display = 'none'
            }
        </script>
    </body>
</html>