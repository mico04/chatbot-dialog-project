<!DOCTYPE html>
<style>
    body {
        font-family: "Segoe UI";
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        display: block;
    }

    h1 {
        font-size: 38px;
    }

    h2 {
        font-size: 32px;
    }

    h3 {
        font-size: 28px;
    }

    h4 {
        font-size: 24px;
    }

    h5 {
        font-size: 20px;
    }

    h6 {
        font-size: 16px;
    }

    p {
        font-size: 12px;
    }

    a,
    a:visited {
        font-weight: bold;
        color: black;
    }

    a.approve {
        color: #0069D9;
    }

    a.reject {
        color: #C82333;
    }

    a.reset_password {
        color: #000000;
    }

    td.t-center {
        text-align: center;
        background: #117A65;
        color: white;
        font-size: 14px;
        border-color: #117A65;
    }

    td.t-center-primary {
        text-align: center;
        background: #1976D2;
        color: white;
        font-size: 14px;
        border-color: #1976D2;
    }

    td.t-center-orange {
        text-align: center;
        background: #F57C00;
        color: white;
        font-size: 14px;
        border-color: #F57C00;
    }

    .notice {
        font-size: 10px;
        color: #A93226;
        margin-bottom: 25px;
    }

    .disclaimer {
        color: #808080;
        font-size: 10px;
    }

    td {
        padding: 10px;
        font-size: 14px;
        border: 2px solid #EEEEEE;
        border-left-width: 1px;
        color: #333333;
    }

    .stripe {
        background-color: #EEEEEE;
    }

    .bold {
        font-weight: bold;
        border: 2px solid #EEEEEE;
        border-right-width: 1px;
    }

    tableheader {
        font-size: 14px;
    }

    .text-danger {
        color: #dc3545;
    }
</style>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>

<body bgcolor="white" lang="EN-US" link="black" vlink="#999999">
    <font size="5">Notice:</font><br>
    <font size="2" color="#A93226">Please be reminded that this is a system generated e-mail and all replies to this
        e-mail will go through an unmonitored mailbox.</font><br>
    <hr>
    </hr>
    <p>{{ $mail_data['mail_greet'] }}.</p>
    <table class='table' cellspacing='0' width='700'>
        <tbody>
            <tr>
                <td class='t-center' colspan='2'>
                    <b>Chatbot Email</b>
                </td>
            </tr>
            <tr width='100%' class='stripe'>
                <td leavemaker='30%' class='bold'>FAQ:</td>
                <td>{{ $mail_data['main_faq']['patterns'][0]}}</td>
            </tr>
            <tr width='100%'>
                <td width='30%' class='bold'>Response:</td>
                <td>{{ $mail_data['patterns'] }}</td>
            </tr>
            <tr width='100%' class='stripe'>
                <td width='30%' class='bold'>{{ $mail_data['required_input_label'] }}:</td>
                <td>{{ $mail_data['required_input_data'] }}</td>
            </tr>
            <tr width='100%'>
                <td width='30%' class='bold'>Robot:</td>
                <td>{{ $mail_data['responses'] }}</td>
            </tr>
            <tr width='100%' class='stripe'>
                <td width='30%' class='bold'>Date / Time</td>
                <td>{{ $mail_data['current_date'] }}</td>
            </tr>
        </tbody>
    </table>
    <br><br>
    <p>Thank you and God bless!</p>
    <br><br>
    <span style='text-align: left; color:red'>
        <p>
            <font size='-2'>This is a system-generated notice from Chatbot System. Please do not reply.</font>
        </p>
    </span>
</body>

</html>
