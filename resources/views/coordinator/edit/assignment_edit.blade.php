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
    <form action="{{ route('assignments.update', $assignment->assignment_id) }}"method="POST">
        @csrf
        @method('PUT')
      <h2>Edit Project</h2>
      <div class="form-group fullname">
        <label for="assignment_name">Assignment Name</label>
        <input type="text" id="assignment_name" name="assignment_name" value="{{ $assignment->assignment_name }}">
      </div>

      <div class="form-group description">
        <label for="description">Description</label>
        <textarea id="description" name="description">{{ $assignment->description }}</textarea>
    </div>
      </div>

      <div class="form-group date">
        <label for="due_date">Due Date</label>
        <input type="date" id="due_date" name="due_date" value="{{ $assignment->due_date }}">
      </div>

      <div class="form-group submit-btn">
        <input class="btn-edit" type="submit" value="Update Assignment">
        <button class="btn-cancel" type="button" onclick="window.location.href='{{ url()->previous() }}'">Cancel</button>
      </div>
    </form>

    <script src="script.js"></script>
  </body>
</html>
