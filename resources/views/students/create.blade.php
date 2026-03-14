<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <a href="{{ route('students.index') }}" class="btn btn-secondary m-4">Back to Student List</a>
    <div class="container mt-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-primary text-white rounded-top-4">
                <h4 class="mb-0">Add New Student</h4>
            </div>

            <div class="card-body p-4">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student Number</label>
                            <input type="text" name="student_number" class="form-control"
                                placeholder="Enter Student Number">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Birthdate</label>
                            <input type="date" name="birthdate" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name" class="form-control" placeholder="Enter First Name">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-control" placeholder="Enter Last Name">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="2"
                                placeholder="Enter Address"></textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Parent Name</label>
                            <input type="text" name="parent_name" class="form-control" placeholder="Enter Parent Name">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Parent Email</label>
                            <input type="email" name="parent_email" class="form-control"
                                placeholder="Enter Parent Email">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Parent Password</label>
                            <input type="password" name="parent_password" class="form-control"
                                placeholder="Enter Password">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student Photo</label>
                            <input type="file" name="photo" class="form-control">
                        </div>

                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4 rounded-pill">
                            Save Student
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</body>

</html>