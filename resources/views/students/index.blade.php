<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            margin-bottom: 15px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background-color: #007bff;
            color: white;
        }

        table th,
        table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        img {
            border-radius: 50%;
            object-fit: cover;
        }

        .action-buttons a,
        .action-buttons button {
            display: inline-block;
            margin-right: 5px;
            padding: 5px 10px;
            font-size: 13px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        .action-buttons a {
            background-color: #28a745;
            color: #fff;
            text-decoration: none;
        }

        .action-buttons a:hover {
            background-color: #1e7e34;
        }

        .action-buttons button {
            background-color: #dc3545;
            color: #fff;
        }

        .action-buttons button:hover {
            background-color: #b02a37;
        }

        @media (max-width: 600px) {

            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
            }

            th {
                display: none;
            }

            td {
                padding: 10px;
                text-align: right;
                position: relative;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                font-weight: bold;
                text-transform: uppercase;
                color: #555;
            }

            .action-buttons {
                text-align: right;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Student List</h2>

        <a href="{{ route('students.create') }}" class="btn">Add Student</a>

        <table>
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                    <tr>
                        <td data-label="Photo">
                            @if($student->photo)
                                <img src="{{ asset('storage/' . $student->photo) }}" width="60" height="60" alt="Photo">
                            @else
                                <img src="https://via.placeholder.com/60" width="60" height="60" alt="No Photo">
                            @endif
                        </td>
                        <td data-label="Name">{{ $student->first_name }} {{ $student->last_name }}</td>
                        <td data-label="Action" class="action-buttons">
                            <a href="{{ route('students.edit', $student->id) }}">Edit</a>

                            <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>

                            <!-- Upload SF10 for this student -->
                            <a href="{{ route('sf10.upload', $student->id) }}">Upload SF10</a>


                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>

</html>