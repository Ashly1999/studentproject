<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Form</title>
    <style>
        /* Center the form on the page */
        body {
            display: flex;
            justify-content: center;
            /* horizontal center */
            align-items: center;
            /* vertical center */
            height: 100vh;
            /* full viewport height */
            font-family: Arial, sans-serif;
        }

        table {
            border-collapse: collapse;
            padding: 20px;
            border: 1px solid #ccc;
        }

        td {
            padding: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <form action="{{ route('course.store') }}" method="POST">
        @csrf

        <table>
            <tr>
                <td>Name:</td>
                <td><input type="text" name="name" required></td>
            </tr>
            <tr>
                <td>Year:</td>
                <td><input type="text" name="year" required></td>
            </tr>
            <tr>
                <td>Fees:</td>
                <td><input type="text" name="fees" required></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align:center;">
                    <input type="submit" value="Save">
                </td>
            </tr>
        </table>
    </form>

</body>

</html>