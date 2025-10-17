<!DOCTYPE html>
<!-- Website - www.codingnepalweb.com -->
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internship System</title>
    <link rel="stylesheet" href="<?php echo asset('css/admin/adminEdit.css')?>">
    <!-- Fontawesome CDN Link For Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" />
  </head>
  <body>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')
      <h2>Form Validation</h2>
      <div class="form-group fullname">
        <label for="fullname">Full Name</label>
        <input type="text" name="name" id="fullname" placeholder="Enter your full name" value="{{ $user->name }}">
      </div>
      <div class="form-group email">
        <label for="email">Email Address</label>
        <input type="text" name="email" id="email" placeholder="Enter your email address" value="{{ $user->email }}">
      </div>

      <div class="form-group gender">
        <label for="gender">Role</label>
        <select id="gender" name="role">
            <option value="" disabled>Select Role</option>
            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="coordinator" {{ $user->role == 'coordinator' ? 'selected' : '' }}>Coordinator</option>
            <option value="trainee" {{ $user->role == 'trainee' ? 'selected' : '' }}>Trainee</option>
        </select>
      </div>
      <div class="form-group submit-btn">
        <button type="submit" class="btn-edit">Update</button>
        <button type="button" class="btn-cancel"onclick="window.location.href='{{ url()->previous() }}'">Cancel</button>
      </div>
    </form>

    <script src="script.js"></script>
  </body>
</html>
