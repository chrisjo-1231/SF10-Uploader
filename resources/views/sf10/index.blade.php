<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>SF10 Uploads</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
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
</style>

<body>
    <div class="container mt-5">
        <h2>Uploaded SF10 Files</h2>
        <a href="{{ route('students.create')}}" class="btn">Add Student</a>
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>File Name</th>
                    <th>Uploaded At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($uploads as $upload)
                    <tr>
                        <td>{{ $upload->id }}</td>
                        <td>{{ $upload->student->first_name }} {{ $upload->student->last_name }}</td>
                        <td>{{ $upload->file_path }}</td>
                        <td>{{ $upload->created_at }}</td>
                        <td>

                            <a href="{{ route('sf10.download', $upload->id) }}" class="btn btn-primary btn-sm">Download</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>